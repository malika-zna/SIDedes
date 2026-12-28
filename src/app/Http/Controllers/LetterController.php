<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Backup;
use App\Support\LetterIssuer;
use App\Support\LetterTemplate;
use App\Support\Officials;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LetterController
{
  // =========================================================================
  // 1. DASBOR & DAFTAR SURAT (BERDASARKAN ROLE)
  // =========================================================================

  public function dashboard(Request $request)
  {
    if ($request->user()->role === 'ADMIN') {
      return app(AdminController::class)->dashboard($request);
    }
    $stats = $this->statsFor($request);
    if ($request->user()->role !== 'MAHASISWA') {
      // Yang menunggu dan perlu revisi tetap dihitung semua, supaya sisa bulan lalu tidak terlewat.
      $month = $this->thisMonth($request)->select('letters.status', DB::raw('COUNT(*) as total'))->groupBy('letters.status')->pluck('total', 'status');
      $stats = ['total' => (int) $month->sum(), 'issued' => (int) ($month['Terbit'] ?? 0)] + $stats;
    }
    $data = [
      'stats' => $stats,
      'pendingCount' => $this->bellCount($request, $stats),
      'recentLetters' => $this->baseListQuery($request)->limit(4)->get()->map(fn($row) => $this->formatLetter($row)),
      'categoryTotals' => $this->thisMonth($request)
        ->select('letters.category', DB::raw('COUNT(*) as total'))
        ->groupBy('letters.category')
        ->orderByDesc('total')
        ->pluck('total', 'category')
        ->mapWithKeys(fn($count, $code) => [LetterTemplate::title($code) => (int) $count])
        ->all(),
    ];

    return view(strtolower($request->user()->role) . '.dashboard', $data);
  }

  public function index(Request $request)
  {
    if ($request->user()->role === 'ADMIN') {
      return redirect()->route('activity.index', ['jenis' => 'surat']);
    }
    $role = strtolower($request->user()->role); // 'mahasiswa', 'baak', 'hrd', 'admin'
    $status = $request->query('status');
    $query = $this->baseListQuery($request);

    // Mahasiswa memfilter di halaman, jadi seluruh surat tetap dikirim.
    if (in_array($role, ['baak', 'hrd'], true) && is_string($status) && $status !== '') {
      $query->where('letters.status', match ($status) {
        'Menunggu' => 'Menunggu Verifikasi',
        'Diverifikasi' => 'Diproses',
        default => $status,
      });
    }

    $stats = $this->statsFor($request);

    return view("{$role}.letters.index", [
      'stats' => $stats,
      'pendingCount' => $this->bellCount($request, $stats),
      'letters' => $query->get()->map(fn($row) => $this->formatLetter($row)),
    ]);
  }

  // =========================================================================
  // 2. PENGAJUAN & PERBAIKAN (MAHASISWA, ATAU HRD YANG MENCATAT PERMOHONAN PEGAWAI)
  // =========================================================================

  public function createForm(Request $request)
  {
    $user = $request->user();
    abort_unless(in_array($user->role, ['MAHASISWA', 'HRD'], true), 403);

    // "Ajukan lagi dengan data ini" dari Arsip surat mengirim ?dari={id surat}.
    $source = is_string($request->query('dari')) && Str::isUuid($request->query('dari'))
      ? $this->baseListQuery($request)->where('letters.id', $request->query('dari'))->first()
      : null;

    return $this->page($request, strtolower($user->role) . '.letters.create', $this->officials($user->prodi) + [
      'source' => $source ? $this->formatLetter($source) : null,
      'employees' => $user->role === 'HRD' ? $this->employees() : null,
    ]);
  }

  public function create(Request $request)
  {
    $data = $this->input($request);
    $id = (string) Str::uuid();

    DB::transaction(function () use ($request, $data, $id) {
      if ($data['status'] !== 'Draft') {
        $data['ref'] = LetterIssuer::reference($data['category']);
      }
      DB::table('letters')->insert($data + [
        'id' => $id,
        'owner_id' => $request->user()->id,
        'created_at' => now(),
        'updated_at' => now(),
      ]);
      $this->audit($request, $id, $data['status'] === 'Draft' ? 'Menyimpan draf surat' : 'Mengajukan surat');
      $this->rememberEmployee($data);
    }, 3);

    if ($data['status'] === 'Draft') {
      return redirect()->route('letters.index')->with('notice', 'Draf surat disimpan');
    }

    return $request->user()->role === 'HRD'
      ? redirect()->route('hrd.letters.review', $id)->with('notice', 'Permohonan pegawai sudah dicatat')
      : redirect()->route('letters.confirmation', $id);
  }

  public function confirmation(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'MAHASISWA', 403);

    return $this->letterPage($request, $id, 'mahasiswa.letters.confirmation');
  }

  public function show(Request $request, string $id)
  {
    return match ($request->user()->role) {
      'BAAK' => redirect()->route('baak.letters.verify', $id),
      'HRD' => redirect()->route('hrd.letters.review', $id),
      'ADMIN' => $this->letterPage($request, $id, 'admin.letters.show', withTimeline: true),
      default => $this->letterPage($request, $id, 'mahasiswa.letters.show', withTimeline: true),
    };
  }

  public function edit(Request $request, string $id)
  {
    $letter = $this->findLetterOrFail($request, $id);
    abort_unless((int) $letter->owner_id === (int) $request->user()->id, 403);
    abort_unless(in_array($letter->status, ['Draft', 'Perlu revisi'], true), 409, 'Surat ini tidak dalam status revisi.');

    return $this->page($request, strtolower($request->user()->role) . '.letters.edit', $this->officials($request->user()->prodi) + [
      'letter' => $letter,
      'employees' => $request->user()->role === 'HRD' ? $this->employees() : null,
    ]);
  }

  public function update(Request $request, string $id)
  {
    $current = $this->findLetterOrFail($request, $id);
    abort_unless((int) $current->owner_id === (int) $request->user()->id, 403);
    $request->merge(['category' => $current->category]); // jenis surat tidak boleh berubah saat perbaikan
    $data = $this->input($request);
    $wasRevision = false;

    DB::transaction(function () use ($request, $id, $data, &$wasRevision) {
      $letter = DB::table('letters')->where('id', $id)->lockForUpdate()->first();
      abort_unless(in_array($letter->status, ['Draft', 'Perlu revisi'], true), 409, 'Pengajuan tidak dapat diubah pada tahap ini.');
      $wasRevision = $letter->status === 'Perlu revisi';

      $changes = ['status' => 'Menunggu Verifikasi', 'updated_at' => now()] + $data;
      $changes['ref'] = $letter->ref ?? LetterIssuer::reference($letter->category);
      if ($wasRevision) {
        $changes += [
          'previous_detail' => $letter->detail,
          'previous_recipient' => $letter->recipient,
          'is_resubmitted' => true,
          'resubmitted_at' => now(),
        ];
      }
      DB::table('letters')->where('id', $id)->update($changes);
      $this->audit($request, $id, $wasRevision ? 'Mengirim ulang perbaikan surat' : 'Mengajukan surat');
      $this->rememberEmployee($data);
    }, 3);

    if ($request->user()->role === 'HRD') {
      return redirect()->route('hrd.letters.review', $id)->with('notice', 'Perbaikan permohonan sudah disimpan');
    }

    return redirect()->route($wasRevision ? 'letters.resubmit-confirmation' : 'letters.confirmation', $id);
  }

  public function resubmitConfirmation(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'MAHASISWA', 403);

    return $this->letterPage($request, $id, 'mahasiswa.letters.resubmit-confirmation', withTimeline: true);
  }

  public function previewPdf(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'MAHASISWA', 403);

    return $this->letterPage($request, $id, 'mahasiswa.letters.preview');
  }

  // =========================================================================
  // 3. VERIFIKASI, REVISI & PENERBITAN (BAAK DAN HRD MEMAKAI ALUR YANG SAMA)
  // =========================================================================

  public function verifyDetail(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'BAAK', 'baak.letters.verify');
  }

  public function hrdReviewDetail(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'HRD', 'hrd.letters.review', with: fn($letter) => [
      'employee' => filled($letter->details_data['employee_id'] ?? null)
        ? DB::table('employees')->where('employee_id', $letter->details_data['employee_id'])->first()
        : null,
    ]);
  }

  /** Menandai data sudah diperiksa, lalu membuka pratinjau surat. */
  public function approve(Request $request, string $id)
  {
    $role = $this->staffRole($request);

    DB::transaction(function () use ($request, $id) {
      $letter = $this->lockLetter($request, $id);
      if ($letter->status === 'Diproses') {
        return;
      }
      abort_unless($letter->status === 'Menunggu Verifikasi', 409, 'Status surat sudah berubah.');
      abort_if(LetterTemplate::needsRecipient($letter->category) && blank($letter->recipient), 409, 'Penerima surat belum diisi. Minta revisi terlebih dahulu.');
      DB::table('letters')->where('id', $id)->update([
        'status' => 'Diproses',
        'reviewed_by' => $request->user()->id,
        'checked_at' => now(),
        'updated_at' => now(),
      ]);
      $this->audit($request, $id, 'Menyetujui verifikasi');
      $this->rememberEmployee((array) $letter, verified: true);
    }, 3);

    return redirect()->route($role === 'HRD' ? 'hrd.letters.template-preview' : 'baak.letters.template-preview', $id);
  }

  public function revisionForm(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'BAAK', 'baak.letters.revision');
  }

  public function hrdRevisionForm(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'HRD', 'hrd.letters.revision');
  }

  public function storeRevision(Request $request, string $id)
  {
    $role = $this->staffRole($request);
    $data = $request->validate(
      ['note' => 'required|string|max:900', 'part' => ['nullable', Rule::in(['Ditujukan kepada', 'Keperluan', 'Keterangan tambahan', 'Data pegawai'])]],
      ['note.required' => 'Tulis catatan revisi terlebih dahulu.', 'note.max' => 'Catatan terlalu panjang.', 'part.in' => 'Pilihan tidak tersedia.'],
    );
    $data['note'] = filled($data['part'] ?? null) ? "{$data['part']}: {$data['note']}" : $data['note'];

    DB::transaction(function () use ($request, $id, $data) {
      $letter = $this->lockLetter($request, $id);
      abort_unless(in_array($letter->status, ['Menunggu Verifikasi', 'Diproses'], true), 409, 'Status surat sudah berubah.');
      DB::table('letters')->where('id', $id)->update([
        'status' => 'Perlu revisi',
        'note' => $data['note'],
        'is_resubmitted' => false,
        'reviewed_by' => $request->user()->id,
        'checked_at' => now(),
        'updated_at' => now(),
      ]);
      $this->audit($request, $id, 'Meminta revisi surat');
    }, 3);

    return redirect()->route('letters.index', ['status' => 'Perlu revisi'])
      ->with('notice', $role === 'HRD' ? 'Permohonan ditandai perlu revisi' : 'Permintaan revisi sudah dikirim ke mahasiswa');
  }

  public function templatePreview(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'BAAK', 'baak.letters.template-preview');
  }

  public function hrdTemplatePreview(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'HRD', 'hrd.letters.template-preview');
  }

  public function publishConfirm(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'BAAK', 'baak.letters.publish-confirm', mustBeVerified: true);
  }

  public function hrdPublishConfirm(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'HRD', 'hrd.letters.publish-confirm', mustBeVerified: true);
  }

  public function publish(Request $request, string $id)
  {
    $role = $this->staffRole($request);
    $data = $request->validate(['signature' => 'required|in:Elektronik,Basah']);

    DB::transaction(function () use ($request, $id, $data, $role) {
      $letter = $this->lockLetter($request, $id);
      abort_unless($letter->status !== 'Terbit', 409, 'Surat ini sudah diterbitkan.');
      abort_unless($letter->status === 'Diproses', 409, 'Verifikasi data surat terlebih dahulu.');
      if (!in_array($data['signature'], LetterTemplate::signatures($letter->category), true)) {
        throw ValidationException::withMessages(['signature' => 'Jenis tanda tangan ini tidak dipakai untuk ' . LetterTemplate::title($letter->category) . '.']);
      }
      DB::table('letters')->where('id', $id)->update(LetterIssuer::issue($letter, $request->user()->id, $data['signature']));
      $this->audit($request, $id, $role === 'HRD' ? 'Menerbitkan surat kepegawaian' : 'Menerbitkan surat akademik');
    }, 3);

    return redirect()->route($role === 'HRD' ? 'hrd.letters.published' : 'baak.letters.published', $id);
  }

  public function publishedSummary(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'BAAK', 'baak.letters.published', mustBeIssued: true);
  }

  public function hrdPublishedSummary(Request $request, string $id)
  {
    return $this->staffPage($request, $id, 'HRD', 'hrd.letters.published', mustBeIssued: true);
  }

  /** Mencatat tanggal pengambilan surat bertanda tangan basah, pengganti kolom KET di buku agenda. */
  public function pickup(Request $request, string $id)
  {
    $this->staffRole($request);

    DB::transaction(function () use ($request, $id) {
      $letter = $this->lockLetter($request, $id);
      abort_unless($letter->status === 'Terbit' && $letter->signature === 'Basah', 409, 'Surat ini tidak perlu diambil di loket.');
      if ($letter->picked_up_at) {
        return;
      }
      DB::table('letters')->where('id', $id)->update(['picked_up_at' => now(), 'updated_at' => now()]);
      $this->audit($request, $id, 'Mencatat pengambilan surat');
    }, 3);

    return back()->with('notice', 'Tanggal pengambilan surat sudah dicatat');
  }

  // =========================================================================
  // 4. TEMPLATE, ARSIP & PUSAT BANTUAN
  // =========================================================================

  public function archive(Request $request)
  {
    abort_unless(in_array($request->user()->role, ['MAHASISWA', 'BAAK', 'HRD'], true), 404);

    return $this->page($request, strtolower($request->user()->role) . '.archive', [
      'letters' => $this->issuedLetters($request),
      'backup' => Backup::latest(),
    ]);
  }

  /** Rekap surat keluar dengan kolom yang sama seperti buku agenda. */
  public function exportArchive(Request $request)
  {
    $this->staffRole($request);
    $letters = $this->issuedLetters($request);
    $safe = fn($value) => preg_match('/^[=+\-@\t\r]/', (string) $value) ? "'" . $value : (string) $value;

    return response()->streamDownload(function () use ($letters, $safe) {
      $out = fopen('php://output', 'w');
      fwrite($out, "\xEF\xBB\xBF"); // supaya Excel membaca huruf dengan benar
      fputcsv($out, ['Tanggal terbit', 'Tujuan', 'Nomor surat', 'Perihal', 'Pemohon', 'Tanda tangan', 'Keterangan'], ';', '"', '');
      foreach ($letters as $letter) {
        $issued = Carbon::parse($letter->issued_at, 'UTC')->timezone('Asia/Jakarta')->format('d/m/Y');
        $picked = $letter->picked_up_at ? 'Diambil ' . Carbon::parse($letter->picked_up_at, 'UTC')->timezone('Asia/Jakarta')->format('d/m/Y') : '';
        fputcsv($out, array_map($safe, [
          $issued, $letter->recipient ?? $letter->details_data['parent_institution'] ?? '', $letter->number, $letter->title, $letter->applicant_name, $letter->signature ?? '', $picked,
        ]), ';', '"', '');
      }
      fclose($out);
    }, 'rekap-surat-' . now('Asia/Jakarta')->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
  }

  public function help(Request $request)
  {
    abort_unless(in_array($request->user()->role, ['MAHASISWA', 'BAAK', 'HRD', 'ADMIN'], true), 404);

    return $this->page($request, strtolower($request->user()->role) . '.help');
  }

  // =========================================================================
  // 5. VALIDASI QR PUBLIK, UNDUH PDF & LOG AKTIVITAS
  // =========================================================================

  public function validatePage(Request $request)
  {
    $token = is_string($request->query('token')) ? trim($request->query('token')) : '';
    $result = null;
    $error = null;
    if ($token !== '') {
      if (!preg_match('/^[A-Za-z0-9]{48}$/', $token)) {
        $error = 'Kode validasi terdiri dari 48 huruf dan angka. Periksa kembali kode pada surat.';
      } else {
        $result = $this->findVerifiedLetter($token);
        $error = $result ? null : 'Kode tidak ditemukan. Surat ini tidak terdaftar di SIDedes.';
      }
    }

    return response()->view('sidedes.validate', compact('token', 'result', 'error'))->header('Cache-Control', 'no-store');
  }

  public function validateToken(string $token)
  {
    $result = $this->findVerifiedLetter($token);

    return response()->view('sidedes.validate', [
      'token' => $token,
      'result' => $result,
      'error' => $result ? null : 'Kode tidak ditemukan. Surat ini tidak terdaftar di SIDedes.',
    ], $result ? 200 : 404)->header('Cache-Control', 'no-store');
  }

  public function pdf(Request $request, string $id)
  {
    $letter = $this->visible($request)
      ->where('letters.id', $id)
      ->where('letters.status', 'Terbit')
      ->first(['letters.pdf_base64', 'letters.number']);
    abort_unless($letter, 404, 'Surat terbit tidak ditemukan.');
    $file = base64_decode((string) $letter->pdf_base64, true);
    abort_unless($file !== false && str_starts_with($file, '%PDF-'), 500, 'File PDF tidak tersedia.');
    $inline = $request->boolean('lihat');
    $this->audit($request, $id, $inline ? 'Melihat PDF' : 'Mengunduh PDF');

    return response($file, 200, [
      'Content-Type' => 'application/pdf',
      // Garis miring pada nomor surat tidak boleh ada di nama berkas.
      'Content-Disposition' => ($inline ? 'inline' : 'attachment') . '; filename="Surat-' . str_replace(['/', '\\'], '-', $letter->number ?? $id) . '.pdf"',
      'X-Content-Type-Options' => 'nosniff',
    ]);
  }

  // =========================================================================
  // 6. HELPER INTERNAL
  // =========================================================================

  private function page(Request $request, string $view, array $data = [])
  {
    $stats = $this->statsFor($request);

    return view($view, $data + ['stats' => $stats, 'pendingCount' => $this->bellCount($request, $stats)]);
  }

  private function letterPage(Request $request, string $id, string $view, bool $withTimeline = false)
  {
    $letter = $this->findLetterOrFail($request, $id);

    return $this->page($request, $view, [
      'letter' => $letter,
      'activity' => $withTimeline
        ? DB::table('letter_activity')->where('letter_id', $id)->orderBy('id')->get(['action', 'actor', 'created_at'])
        : collect(),
    ]);
  }

  private function staffPage(Request $request, string $id, string $role, string $view, bool $mustBeVerified = false, bool $mustBeIssued = false, ?\Closure $with = null)
  {
    abort_unless($request->user()->role === $role, 403);
    $letter = $this->findLetterOrFail($request, $id);

    if ($mustBeIssued && $letter->status !== 'Terbit' || $mustBeVerified && $letter->status !== 'Diproses') {
      $detail = $role === 'HRD' ? 'hrd.letters.review' : 'baak.letters.verify';
      $issued = $role === 'HRD' ? 'hrd.letters.published' : 'baak.letters.published';

      return $letter->status === 'Terbit'
        ? redirect()->route($issued, $id)
        : redirect()->route($detail, $id)->with('notice', 'Verifikasi data surat terlebih dahulu sebelum menerbitkan');
    }

    return $this->page($request, $view, ['letter' => $letter] + ($with ? $with($letter) : []));
  }

  private function staffRole(Request $request): string
  {
    abort_unless(in_array($request->user()->role, ['BAAK', 'HRD'], true), 403);

    return $request->user()->role;
  }

  private function lockLetter(Request $request, string $id): object
  {
    $letter = $this->visible($request)->where('letters.id', $id)->lockForUpdate()->first();
    abort_unless($letter, 404, 'Surat tidak ditemukan.');

    return $letter;
  }

  private function issuedLetters(Request $request)
  {
    return $this->baseListQuery($request)->where('letters.status', 'Terbit')
      ->reorder('letters.issued_at', 'desc')
      ->get()->map(fn($row) => $this->formatLetter($row));
  }

  private function findLetterOrFail(Request $request, string $id): object
  {
    $letter = $this->baseListQuery($request)->addSelect('letters.document')->where('letters.id', $id)->first();
    abort_unless($letter, 404, 'Surat tidak ditemukan.');

    return $this->formatLetter($letter);
  }

  private function formatLetter(object $row): object
  {
    $row->title = LetterTemplate::title($row->category);
    $row->applicant_name = $row->subject ?? $row->owner_name ?? 'Mahasiswa';
    if (!empty($row->created_at) && is_string($row->created_at)) {
      $row->created_at = Carbon::parse($row->created_at, 'UTC')->timezone('Asia/Jakarta');
    }
    $row->details_data = json_decode((string) ($row->details ?? ''), true) ?: [];
    if (($row->status ?? '') === 'Terbit') {
      $row->valid_for = LetterTemplate::validity($row->category, Carbon::parse($row->issued_at, 'UTC')->timezone('Asia/Jakarta'));
      $row->delivery = match (true) {
        ($row->signature ?? null) !== 'Basah' => 'Siap diunduh',
        empty($row->picked_up_at) => 'Menunggu diambil',
        default => 'Diambil ' . Carbon::parse($row->picked_up_at, 'UTC')->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M'),
      };
    }

    return $row;
  }

  private function baseListQuery(Request $request): Builder
  {
    return $this->visible($request)
      ->join('users as owner', 'owner.id', '=', 'letters.owner_id')
      ->leftJoin('users as issuer', 'issuer.id', '=', 'letters.issued_by')
      ->orderByDesc('letters.created_at')
      ->orderByDesc('letters.id')
      ->select([
        'letters.id', 'letters.ref', 'letters.owner_id', 'letters.category', 'letters.status', 'letters.purpose', 'letters.recipient',
        'letters.previous_recipient', 'letters.subject', 'letters.detail', 'letters.previous_detail', 'letters.details', 'letters.number',
        'letters.note', 'letters.is_resubmitted', 'letters.resubmitted_at', 'letters.checked_at', 'letters.created_at', 'letters.issued_at',
        'letters.signature', 'letters.picked_up_at', 'owner.name as owner_name', 'issuer.name as issuer',
      ]);
  }

  private function statsFor(Request $request): array
  {
    $rows = $this->visible($request)
      ->select('letters.status', DB::raw('COUNT(*) as total'))
      ->groupBy('letters.status')
      ->pluck('total', 'status');

    return [
      'total' => (int) $rows->sum(),
      'pending' => (int) ($rows['Menunggu Verifikasi'] ?? 0),
      'revision' => (int) ($rows['Perlu revisi'] ?? 0),
      'processing' => (int) ($rows['Diproses'] ?? 0),
      'issued' => (int) ($rows['Terbit'] ?? 0),
    ];
  }

  /** Surat yang diajukan bulan ini (waktu Jakarta). */
  private function thisMonth(Request $request): Builder
  {
    return $this->visible($request)->where('letters.created_at', '>=', now('Asia/Jakarta')->startOfMonth()->utc());
  }

  /** Angka pada tombol lonceng: mahasiswa melihat yang perlu diperbaiki, petugas melihat yang menunggu. */
  private function bellCount(Request $request, array $stats): int
  {
    return $request->user()->role === 'MAHASISWA' ? $stats['revision'] : $stats['pending'];
  }

  private function findVerifiedLetter(string $token): ?object
  {
    $letter = DB::table('letters')
      ->where('status', 'Terbit')
      ->where('token_hash', hash('sha256', $token))
      ->first(['category', 'number', 'issued_at']);
    if ($letter) {
      $letter->title = LetterTemplate::title($letter->category);
    }

    return $letter;
  }

  private function visible(Request $request): Builder
  {
    $user = $request->user();
    $query = DB::table('letters');

    return match ($user->role) {
      'MAHASISWA' => $query->where('letters.owner_id', $user->id),
      'BAAK' => $query->whereIn('letters.category', LetterTemplate::codes('AKD'))->where('letters.status', '<>', 'Draft'),
      'HRD' => $query->whereIn('letters.category', LetterTemplate::codes('HRD'))->where(function ($q) use ($user) {
          $q->where('letters.status', '<>', 'Draft')->orWhere('letters.owner_id', $user->id);
        }),
      'ADMIN' => $query->where('letters.status', '<>', 'Draft'),
      default => abort(403),
    };
  }

  /** Data profil mahasiswa yang sudah terisi. Kolom kosong tidak disertakan agar bisa diisi di formulir. */
  private function profile(User $user): array
  {
    $birth = $user->birth_date ? Carbon::parse($user->birth_date)->locale('id')->translatedFormat('j F Y') : null;

    return array_filter([
      'student_name' => $user->name,
      'student_nim' => $user->nim,
      'prodi' => $user->prodi,
      'department' => $user->department,
      'class_name' => $user->class_name,
      'semester' => $user->semester === null ? null : (string) $user->semester,
      'gender' => $user->gender,
      'ttl' => $user->birth_place && $birth ? "{$user->birth_place}, {$birth}" : null,
      'nik' => $user->nik,
      'address' => $user->address,
      'active_date' => $user->active_date ? Carbon::parse($user->active_date)->toDateString() : null,
    ], 'filled');
  }

  /** Pejabat penanda tangan dan tahun akademik yang sedang aktif. */
  private function officials(?string $prodi): array
  {
    $pick = fn(string $key) => DB::table('officials')->where('is_active', true)->where('role_key', $key)->orderByDesc('id');

    return [
      'waket3' => $pick('WAKET_3')->first(),
      'kaprodi' => $pick('KAPRODI')->where('prodi', $prodi)->first(),
      'activeAcademicYear' => DB::table('academic_years')->where('is_active', true)->orderByDesc('id')->first(),
    ];
  }

  /** Data pejabat dan tahun akademik selalu diambil dari server, bukan dari isian formulir. */
  private function officialDetails(string $category, ?string $prodi): array
  {
    $role = LetterTemplate::find($category)->signer;
    $official = Officials::find($role, $prodi);
    if ($role !== 'KETUA' && blank($official?->name)) {
      throw ValidationException::withMessages(['official' => 'Data ' . Officials::LABELS[$role][1] . ' belum diatur. Hubungi BAAK.']);
    }
    $year = $category === 'SKA' ? [] : ['academic_year' => DB::table('academic_years')->where('is_active', true)->orderByDesc('id')->value('label')];

    return $year + match ($role) {
      'KAPRODI' => ['kaprodi_name' => $official->name, 'kaprodi_nim' => $official->nidn_nip],
      'WAKET_3' => ['waket3_name' => $official->name, 'waket3_nidn' => $official->nidn_nip],
      default => [],
    };
  }

  private function input(Request $request): array
  {
    $user = $request->user();
    abort_unless(in_array($user->role, ['MAHASISWA', 'HRD'], true), 403, 'Peran Anda tidak dapat mengajukan surat.');
    $isStudent = $user->role === 'MAHASISWA';
    $category = (string) $request->input('category', '');
    // Saat perbaikan, jenis surat lama tetap diterima walau templatenya sudah dijadikan draf.
    $codes = LetterTemplate::codes($isStudent ? 'AKD' : 'HRD', activeOnly: !$request->route('id'));

    if ($isStudent && in_array($category, $codes, true)) {
      $typed = is_array($request->input('details')) ? $request->input('details') : [];
      $request->merge([
        'purpose' => $request->input('purpose_category'),
        'recipient' => $typed['recipient'] ?? null,
        'detail' => $request->input('notes'),
        'details' => $this->officialDetails($category, $user->prodi) + $this->profile($user) + $typed,
      ]);
    }

    $text = fn(int $max = 150) => ['required', 'string', "max:{$max}"];
    if ($isStudent) {
      // Kolom yang wajib diisi mengikuti isian yang dipakai template surat.
      $limits = [
        'student_nim' => 50, 'class_name' => 100, 'semester' => 30, 'academic_year' => 50, 'nik' => 30, 'address' => 500,
        'recipient' => 240, 'execution_month' => 100, 'parent_nip' => 50, 'parent_rank' => 100,
      ];
      $keys = array_unique(['student_name', 'student_nim', 'prodi', ...LetterTemplate::detailKeys($category)]);
      $fields = collect($keys)->mapWithKeys(fn($key) => [$key => match ($key) {
        'active_date' => ['required', 'date'],
        'gender' => ['required', 'in:Laki-laki,Perempuan'],
        default => $text($limits[$key] ?? 150),
      }])->all() + collect(['waket3_name', 'waket3_nidn', 'kaprodi_name', 'kaprodi_nim', 'academic_year', 'semester'])
        ->mapWithKeys(fn($key) => [$key => 'nullable|string|max:150'])->all() + ['copies' => 'nullable|string|max:200'];
    } else {
      $fields = ['employee_id' => ['nullable', 'string', 'max:50'], 'unit' => $text(), 'position' => $text()];
    }

    $rules = [
      'category' => ['required', Rule::in($codes)],
      'purpose' => 'required|string|max:240',
      'recipient' => 'nullable|string|max:240',
      'detail' => 'nullable|string|max:2000',
      'subject' => $isStudent ? 'prohibited' : 'required|string|max:180',
      'status' => 'nullable|in:Draft,Menunggu Verifikasi',
      'details' => 'required|array',
    ];
    foreach ($fields as $key => $rule) {
      $rules["details.{$key}"] = $rule;
    }

    $data = $request->validate($rules, [
      'required' => 'Kolom :attribute wajib diisi.',
      'max' => 'Isian :attribute terlalu panjang.',
      'in' => 'Pilihan :attribute tidak tersedia.',
      'date' => 'Tanggal pada kolom :attribute tidak sesuai.',
    ], [
      'category' => 'jenis surat', 'purpose' => 'keperluan', 'recipient' => 'ditujukan kepada', 'detail' => 'keterangan tambahan',
      'subject' => 'nama pegawai', 'details.student_nim' => 'NIM', 'details.prodi' => 'program studi', 'details.ttl' => 'tempat, tanggal lahir',
      'details.department' => 'jurusan', 'details.active_date' => 'tanggal aktif kuliah', 'details.class_name' => 'kelas',
      'details.semester' => 'semester', 'details.academic_year' => 'tahun akademik', 'details.parent_name' => 'nama orang tua',
      'details.parent_nip' => 'NIP orang tua', 'details.parent_rank' => 'golongan atau pangkat', 'details.parent_institution' => 'instansi orang tua',
      'details.execution_month' => 'bulan pelaksanaan', 'details.copies' => 'tembusan', 'details.gender' => 'jenis kelamin',
      'details.nik' => 'nomor KTP', 'details.address' => 'alamat', 'details.unit' => 'unit kerja', 'details.position' => 'jabatan',
      'details.employee_id' => 'ID pegawai',
    ]);

    return [
      'category' => $data['category'],
      'purpose' => $data['purpose'],
      'recipient' => $data['recipient'] ?? null,
      'detail' => filled($data['detail'] ?? null) ? $data['detail'] : '-',
      'subject' => $data['subject'] ?? null,
      'status' => $data['status'] ?? 'Menunggu Verifikasi',
      'details' => json_encode($data['details'], JSON_UNESCAPED_UNICODE),
    ];
  }

  /**
   * Menyimpan data pegawai agar formulir berikutnya terisi otomatis.
   * Data yang sudah ada baru diganti setelah permohonan diverifikasi HRD.
   */
  private function rememberEmployee(array $letter, bool $verified = false): void
  {
    if (blank($letter['subject'])) {
      return;
    }
    $details = json_decode($letter['details'], true);
    $number = $details['employee_id'] ?? null;
    $who = filled($number) ? ['employee_id' => $number] : ['employee_id' => null, 'name' => $letter['subject']];
    if ($verified || !DB::table('employees')->where($who)->exists()) {
      DB::table('employees')->updateOrInsert($who, [
        'name' => $letter['subject'], 'unit' => $details['unit'], 'position' => $details['position'], 'updated_at' => now(),
      ]);
    }
  }

  private function employees()
  {
    return DB::table('employees')->orderBy('name')->get(['employee_id', 'name', 'unit', 'position']);
  }

  private function audit(Request $request, string $id, string $action): void
  {
    DB::table('letter_activity')->insert([
      'actor_id' => $request->user()->id,
      'actor' => $request->user()->name,
      'letter_id' => $id,
      'action' => $action,
      'created_at' => now(),
    ]);
  }
}
