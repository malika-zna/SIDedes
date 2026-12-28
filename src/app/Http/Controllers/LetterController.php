<?php

namespace App\Http\Controllers;

use App\Support\BaakSampleData;
use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LetterController
{
  private const ACADEMIC = ['SKA', 'PP', 'AKT', 'AK'];
  private const PERSONNEL = ['SK', 'ST', 'SKK'];
  private const TYPES = [
    'SKA' => ['Surat Keterangan Alumni', 'Data alumni dan pejabat', 'Dengan ini menerangkan bahwa yang bersangkutan telah menyelesaikan studi / tercatat sebagai alumni.'],
    'PP' => ['Surat Pengantar Ijin Penelitian', 'Lokasi, waktu, dan Kaprodi', 'Dengan ini kami mengantar mahasiswa tersebut untuk melaksanakan kegiatan penelitian sesuai rincian di bawah.'],
    'AKT' => ['Surat Aktif Kuliah (Tunjangan)', 'Data mahasiswa, Waket III, dan orang tua', 'Dengan ini menerangkan bahwa mahasiswa tersebut aktif kuliah untuk keperluan tunjangan keluarga.'],
    'AK' => ['Surat Aktif Kuliah', 'Status aktif dan jurusan', 'Dengan ini menerangkan bahwa mahasiswa tersebut tercatat aktif mengikuti perkuliahan.'],
    'SK' => ['Surat Keputusan', 'Pokok keputusan', 'STIKES Malang menetapkan keputusan kepegawaian sebagaimana tercantum di bawah.'],
    'ST' => ['Surat Tugas', 'Tugas, lokasi, dan periode', 'STIKES Malang memberikan tugas kepada pegawai terkait sebagaimana tercantum di bawah.'],
    'SKK' => ['Surat Keterangan Kerja', 'Jabatan dan unit kerja', 'STIKES Malang menerangkan status kerja pegawai terkait sebagaimana tercantum di bawah.'],
  ];

  // =========================================================================
  // 1. DASBOR & DAFTAR SURAT (BERDASARKAN ROLE)
  // =========================================================================

  public function dashboard(Request $request)
  {
    $letters = $this->baseListQuery($request)->limit(4)->get()->map(fn($row) => $this->formatLetter($row));
    $stats = $this->statsFor($request);

    if ($request->user()->role === 'BAAK') {
      return view('baak.dashboard', [
        'stats' => $stats,
        'pendingCount' => $stats['pending'],
        'recentLetters' => $letters,
        'categoryTotals' => $this->visible($request)
          ->select('letters.category', DB::raw('COUNT(*) as total'))
          ->groupBy('letters.category')
          ->orderByDesc('total')
          ->pluck('total', 'category')
          ->mapWithKeys(fn($count, $code) => [self::TYPES[$code][0] ?? $code => (int) $count])
          ->all(),
      ]);
    }

    if ($request->user()->role === 'MAHASISWA') {
      return view('mahasiswa.dashboard', ['stats' => $stats, 'recentLetters' => $letters]);
    }

    return view('shared.dashboard', [
      'types' => self::TYPES,
      'categories' => $this->categoriesMap(),
      'stats' => $stats,
      'pendingCount' => $stats['pending'],
      'recentLetters' => $letters,
    ]);
  }

  public function index(Request $request)
  {
    $role = strtolower($request->user()->role); // 'mahasiswa', 'baak', 'hrd', 'admin'
    $status = $request->query('status');
    $query = $this->baseListQuery($request);

    if (is_string($status) && $status !== '' && $status !== 'Semua status') {
      if ($status === 'Menunggu') {
        $query->whereIn('letters.status', ['Menunggu', 'Menunggu Verifikasi']);
      } elseif ($status === 'Diverifikasi') {
        $query->whereIn('letters.status', ['Diverifikasi', 'Diproses']);
      } else {
        $query->where('letters.status', $status);
      }
    }

    $letters = $query->get()->map(fn($row) => $this->formatLetter($row));
    $stats = $this->statsFor($request);
    $view = view()->exists("{$role}.letters.index") ? "{$role}.letters.index" : 'sidedes.letters';

    return view($view, [
      'types' => self::TYPES,
      'categories' => $this->categoriesMap(),
      'stats' => $stats,
      'pendingCount' => $stats['pending'],
      'letters' => $letters,
    ]);
  }

  // =========================================================================
  // 2. ALUR PENGAJUAN & REVISI MAHASISWA
  // =========================================================================

  public function createForm(Request $request)
  {
    abort_unless(in_array($request->user()->role, ['MAHASISWA', 'HRD'], true), 403);
    $stats = $this->statsFor($request);
    $role = strtolower($request->user()->role);

    // "Ajukan lagi dengan data ini" dari Arsip surat mengirim ?dari={id surat}.
    $source = $request->query('dari');
    $source = is_string($source) && Str::isUuid($source) ? $this->findLetterOrFail($request, $source) : null;

    return view("{$role}.letters.create", $this->formData($request) + [
      'types' => self::TYPES,
      'stats' => $stats,
      'pendingCount' => $stats['pending'],
      'source' => $source,
    ]);
  }

  /** Pejabat dan tahun akademik yang terisi otomatis pada formulir. */
  private function formData(Request $request): array
  {
    $studentProdi = (string) ($request->user()->prodi ?? 'S1 Keperawatan');

    $officials = Schema::hasTable('officials')
      ? DB::table('officials')->where('is_active', true)->orderByDesc('id')->get()
      : collect();

    $waket3 = $this->pickOfficial($officials, 'WAKET_3');
    $kaprodi = $this->pickOfficial($officials, 'KAPRODI', $studentProdi);

    $activeAcademicYear = Schema::hasTable('academic_years')
      ? DB::table('academic_years')->orderByDesc('is_active')->orderByDesc('id')->first()
      : null;

    return [
      'officials' => $officials,
      'waket3' => $waket3,
      'kaprodi' => $kaprodi,
      'activeAcademicYear' => $activeAcademicYear,
    ];
  }

  private function pickOfficial($officials, string $roleKey, ?string $prodi = null): ?object
  {
    $collection = collect($officials);

    if ($prodi !== null) {
      $byProdi = $collection->first(
        fn($item) => (bool) data_get($item, 'is_active', true)
          && data_get($item, 'role_key') === $roleKey
          && data_get($item, 'prodi') === $prodi
      );
      if ($byProdi) {
        return is_array($byProdi) ? (object) $byProdi : $byProdi;
      }
    }

    $fallback = $collection->first(
      fn($item) => (bool) data_get($item, 'is_active', true)
        && data_get($item, 'role_key') === $roleKey
    );

    return $fallback ? (is_array($fallback) ? (object) $fallback : $fallback) : null;
  }

  public function create(Request $request)
  {
    $data = $this->input($request);
    $id = (string) Str::uuid();

    DB::transaction(function () use ($request, $data, $id) {
      DB::table('letters')->insert($data + [
        'id' => $id,
        'owner_id' => $request->user()->id,
        'created_at' => now(),
        'updated_at' => now(),
      ]);
      $this->audit($request, $id, 'Membuat surat');
      if ($data['status'] !== 'Draft') {
        $this->audit($request, $id, 'Mengajukan surat');
      }
    });

    if ($data['status'] === 'Draft') {
      return redirect()->route('letters.index')->with('notice', 'Draf surat disimpan.');
    }

    return redirect()->route('letters.confirmation', $id)->with('notice', 'Pengajuan berhasil dikirim.');
  }

  public function confirmation(Request $request, string $id)
  {
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('mahasiswa.letters.confirmation', [
      'letter' => $letter,
      'stats' => $stats,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function show(Request $request, string $id)
  {
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);
    $actor = $request->user();

    if ($actor->role === 'BAAK') {
      return redirect()->route('baak.letters.verify', $id);
    }

    if ($actor->role === 'HRD') {
      return redirect()->route('hrd.letters.review', $id);
    }

    $view = $actor->role === 'MAHASISWA' ? 'mahasiswa.letters.show' : 'sidedes.show';

    return view($view, [
      'types' => self::TYPES,
      'stats' => $stats,
      'pendingCount' => $stats['pending'],
      'letter' => $letter,
      'activity' => $this->history($id),
    ]);
  }

  public function edit(Request $request, string $id)
  {
    $letter = $this->findLetterOrFail($request, $id);
    abort_unless((int) $letter->owner_id === (int) $request->user()->id, 403);
    abort_unless(in_array($letter->status, ['Draft', 'Perlu revisi'], true), 409, 'Surat ini tidak dalam status revisi.');

    $stats = $this->statsFor($request);

    return view('mahasiswa.letters.edit', $this->formData($request) + [
      'letter' => $letter,
      'stats' => $stats,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function update(Request $request, string $id)
  {
    $data = $this->input($request);
    $wasRevision = false;

    DB::transaction(function () use ($request, $id, $data, &$wasRevision) {
      $letter = DB::table('letters')
        ->where('owner_id', $request->user()->id)
        ->where('id', $id)
        ->lockForUpdate()
        ->first();

      abort_unless($letter, 404, 'Surat tidak ditemukan.');
      abort_unless(in_array($letter->status, ['Draft', 'Perlu revisi'], true), 409, 'Pengajuan tidak dapat diubah pada tahap ini.');

      $wasRevision = $letter->status === 'Perlu revisi';

      $updatePayload = [
        'purpose' => $data['purpose'],
        'detail' => $data['detail'],
        'status' => 'Menunggu Verifikasi',
        'updated_at' => now(),
      ];

      if (Schema::hasColumn('letters', 'details') && isset($data['details'])) {
        $updatePayload['details'] = $data['details'];
      }
      if (Schema::hasColumn('letters', 'recipient') && isset($data['recipient'])) {
        $updatePayload['recipient'] = $data['recipient'];
      }
      if (Schema::hasColumn('letters', 'previous_detail') && $wasRevision) {
        $updatePayload['previous_detail'] = $letter->detail;
      }
      if (Schema::hasColumn('letters', 'is_resubmitted') && $wasRevision) {
        $updatePayload['is_resubmitted'] = true;
      }

      DB::table('letters')->where('id', $id)->update($updatePayload);

      $this->audit($request, $id, $wasRevision ? 'Mengirim ulang perbaikan surat' : 'Mengajukan surat');
    }, 3);

    if ($wasRevision) {
      return redirect()->route('letters.resubmit-confirmation', $id);
    }

    return redirect()->route('letters.show', $id)->with('notice', 'Perubahan surat disimpan.');
  }

  public function resubmitConfirmation(Request $request, string $id)
  {
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('mahasiswa.letters.resubmit-confirmation', [
      'letter' => $letter,
      'stats' => $stats,
      'activity' => $this->history($id),
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function previewPdf(Request $request, string $id)
  {
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('mahasiswa.letters.preview', [
      'letter' => $letter,
      'stats' => $stats,
      'pendingCount' => $stats['pending'],
    ]);
  }

  // =========================================================================
  // 3. ALUR VERIFIKASI, REVISI & PENERBITAN BAAK
  // =========================================================================

  public function verifyDetail(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'BAAK', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('baak.letters.verify', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function revisionForm(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'BAAK', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('baak.letters.revision', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function storeRevision(Request $request, string $id)
  {
    $actor = $request->user();
    abort_unless($actor->role === 'BAAK', 403);

    $data = $request->validate([
      'note' => 'required|string|max:1000',
    ]);

    DB::transaction(function () use ($request, $id, $actor, $data) {
      $letter = $this->visible($request)->where('letters.id', $id)->lockForUpdate()->first();
      abort_unless($letter, 404, 'Surat tidak ditemukan.');

      DB::table('letters')->where('id', $id)->update([
        'status' => 'Perlu revisi',
        'note' => $data['note'],
        'reviewed_by' => $actor->id,
        'updated_at' => now(),
      ]);

      $this->audit($request, $id, 'Meminta revisi surat');
    }, 3);

    return redirect()->route('letters.index', ['status' => 'Perlu revisi'])
      ->with('notice', 'Permintaan revisi telah dikirim ke mahasiswa.');
  }

  public function templatePreview(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'BAAK', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);
    return view('baak.letters.template-preview', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function publishConfirm(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'BAAK', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);
    return view('baak.letters.publish-confirm', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function publish(Request $request, string $id)
  {
    $actor = $request->user();
    abort_unless($actor->role === 'BAAK', 403);
    DB::transaction(function () use ($request, $id, $actor) {
      $letter = $this->visible($request)
        ->where('letters.id', $id)
        ->lockForUpdate()
        ->first();
      abort_unless($letter, 404, 'Surat tidak ditemukan.');
      abort_unless($letter->status !== 'Terbit', 409, 'Surat ini sudah diterbitkan.');
      $changes = $this->issue($letter, $actor->id) + ['updated_at' => now()];
      DB::table('letters')->where('id', $id)->update($changes);
      $this->audit($request, $id, 'Menerbitkan surat akademik');
    }, 3);
    return redirect()->route('baak.letters.published', $id)
      ->with('notice', 'Surat berhasil diterbitkan.');
  }

  public function publishedSummary(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'BAAK', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);
    return view('baak.letters.published', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function baakTemplates(Request $request)
  {
    abort_unless($request->user()->role === 'BAAK', 404);
    // Tabel template belum tersedia, jadi halaman ini masih memakai data contoh.
    return view('baak.templates', [
      'templates' => BaakSampleData::templates(),
      'stats' => $this->statsFor($request),
    ]);
  }

  // Arsip dan bantuan dipakai BAAK dan mahasiswa, tampilannya mengikuti peran.
  public function baakArchive(Request $request)
  {
    abort_unless(in_array($request->user()->role, ['BAAK', 'MAHASISWA'], true), 404);
    return view(strtolower($request->user()->role) . '.archive', [
      'letters' => $this->baseListQuery($request)->where('letters.status', 'Terbit')->get()
        ->map(fn($row) => $this->formatLetter($row)),
      'stats' => $this->statsFor($request),
    ]);
  }

  public function baakHelp(Request $request)
  {
    abort_unless(in_array($request->user()->role, ['BAAK', 'MAHASISWA'], true), 404);
    return view(strtolower($request->user()->role) . '.help', ['stats' => $this->statsFor($request)]);
  }

  // =========================================================================
  // 4. REVIEW HRD/ADMIN, VALIDASI QR PUBLIK, UNDUH PDF & LOG AKTIVITAS
  // =========================================================================

  public function review(Request $request, string $id)
  {
    $actor = $request->user();
    abort_unless(in_array($actor->role, ['BAAK', 'HRD', 'ADMIN'], true), 403, 'Anda tidak dapat meninjau surat.');
    $data = $request->validate([
      'decision' => 'required|in:advance,reject',
      'note' => 'nullable|required_if:decision,reject|string|max:500',
    ]);
    DB::transaction(function () use ($request, $id, $actor, $data) {
      $letter = $this->visible($request)
        ->where('letters.id', $id)
        ->lockForUpdate()
        ->first();
      abort_unless($letter, 404, 'Surat tidak ditemukan.');
      abort_unless(in_array($letter->status, ['Menunggu Verifikasi', 'Diproses'], true), 409, 'Status surat sudah berubah.');
      $academic = in_array($letter->category, self::ACADEMIC, true);
      $initial = $letter->status === 'Menunggu Verifikasi';
      $allowed = $academic
        ? $actor->role === 'BAAK'
        : ($initial
          ? $actor->role === 'HRD' && (int) $actor->id !== (int) $letter->owner_id
          : $actor->role === 'ADMIN' && (int) $actor->id !== (int) $letter->reviewed_by);
      abort_unless($allowed, 403, 'Tahap ini memerlukan pejabat lain yang berwenang.');
      $changes = ['updated_at' => now(), 'note' => $data['note'] ?? null];
      if ($data['decision'] === 'reject') {
        $changes['status'] = 'Ditolak';
        $action = 'Menolak surat';
      } elseif ($initial) {
        $changes['status'] = 'Diproses';
        $changes['reviewed_by'] = $actor->id;
        $action = 'Menyetujui verifikasi';
      } else {
        $changes += $this->issue($letter, $actor->id);
        $action = 'Menyetujui penerbitan';
      }
      DB::table('letters')->where('id', $id)->update($changes);
      $this->audit($request, $id, $action);
    }, 3);
    return redirect()->route('letters.show', $id)->with('notice', 'Status surat diperbarui.');
  }

  public function validatePage(Request $request)
  {
    $token = trim((string) $request->query('token', ''));
    $result = null;
    $error = null;
    if ($token !== '') {
      if (!preg_match('/^[A-Za-z0-9]{48}$/', $token)) {
        $error = 'Format kode validasi tidak sesuai.';
      } else {
        $result = $this->findVerifiedLetter($token);
        if (!$result) {
          $error = 'Kode validasi tidak ditemukan atau surat belum terbit.';
        }
      }
    }
    return view('sidedes.validate', [
      'types' => self::TYPES,
      'token' => $token,
      'result' => $result,
      'error' => $error,
    ]);
  }

  public function validateToken(string $token)
  {
    $result = $this->findVerifiedLetter($token);
    abort_unless($result, 404, 'Kode validasi tidak ditemukan.');
    return response()
      ->view('sidedes.validate', [
        'types' => self::TYPES,
        'token' => $token,
        'result' => $result,
        'error' => null,
      ])
      ->header('Cache-Control', 'no-store');
  }

  public function pdf(Request $request, string $id)
  {
    $letter = $this->visible($request)
      ->where('letters.id', $id)
      ->where('letters.status', 'Terbit')
      ->first(['letters.pdf_base64', 'letters.number']);
    abort_unless($letter, 404, 'Surat terbit tidak ditemukan.');
    $file = base64_decode($letter->pdf_base64, true);
    abort_unless($file !== false && str_starts_with($file, '%PDF-'), 500, 'File PDF tidak tersedia.');
    $this->audit($request, $id, 'Mengunduh PDF');
    return response($file, 200, [
      'Content-Type' => 'application/pdf',
      'Content-Disposition' => 'attachment; filename="Surat-' . ($letter->number ?? $id) . '.pdf"',
      'X-Content-Type-Options' => 'nosniff',
    ]);
  }

  public function activity(Request $request)
  {
    abort_unless($request->user()->role === 'ADMIN', 403, 'Log hanya tersedia untuk ADMIN.');
    $logs = DB::table('letter_activity')
      ->orderByDesc('id')
      ->limit(200)
      ->get(['id', 'actor', 'actor_id', 'letter_id', 'action', 'created_at'])
      ->map(function ($row) {
        $row->created_at = Carbon::parse($row->created_at, 'UTC')->timezone('Asia/Jakarta');
        return $row;
      });
    $stats = $this->statsFor($request);
    return view('sidedes.activity', [
      'logs' => $logs,
      'pendingCount' => $stats['pending'],
    ]);
  }

  // =========================================================================
  // 5. HELPER INTERNAL
  // =========================================================================

  private function findLetterOrFail(Request $request, string $id): object
  {
    $letter = $this->baseListQuery($request)->where('letters.id', $id)->first();
    abort_unless($letter, 404, 'Surat tidak ditemukan.');
    return $this->formatLetter($letter);
  }

  private function formatLetter(object $row): object
  {
    $row->title = self::TYPES[$row->category][0] ?? 'Surat Akademik';
    $row->applicant_name = $row->owner_name ?? 'Mahasiswa';
    if (!empty($row->created_at) && is_string($row->created_at)) {
      $row->created_at = Carbon::parse($row->created_at, 'UTC')->timezone('Asia/Jakarta');
    }

    $detailsData = [];
    if (isset($row->details)) {
      if (is_array($row->details)) {
        $detailsData = $row->details;
      } elseif (is_string($row->details) && $row->details !== '') {
        $decoded = json_decode($row->details, true);
        if (is_array($decoded)) {
          $detailsData = $decoded;
        }
      }
    }
    $row->details_data = $detailsData;

    return $row;
  }

  private function categoriesMap(): array
  {
    $map = [];
    foreach (self::TYPES as $code => [$name]) {
      $map[$code] = ['name' => $name];
    }
    return $map;
  }

  private function baseListQuery(Request $request): Builder
  {
    $columns = [
      'letters.id',
      'letters.owner_id',
      'letters.category',
      'letters.status',
      'letters.purpose',
      'letters.detail',
      'letters.subject',
      'letters.number',
      'letters.note',
      'letters.created_at',
      'letters.reviewed_by',
      'owner.name as owner_name',
    ];
    foreach (['details', 'recipient', 'previous_detail', 'is_resubmitted', 'issued_at'] as $optionalCol) {
      if (Schema::hasColumn('letters', $optionalCol)) {
        $columns[] = "letters.{$optionalCol}";
      }
    }
    return $this->visible($request)
      ->join('users as owner', 'owner.id', '=', 'letters.owner_id')
      ->orderByDesc('letters.created_at')
      ->orderByDesc('letters.id')
      ->select($columns);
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

  private function findVerifiedLetter(string $token): ?object
  {
    return DB::table('letters')
      ->where('status', 'Terbit')
      ->where('token_hash', hash('sha256', $token))
      ->first(['category', 'number', 'issued_at']);
  }

  private function visible(Request $request): Builder
  {
    $user = $request->user();
    $query = DB::table('letters');
    return match ($user->role) {
      'MAHASISWA' => $query->where('letters.owner_id', $user->id),
      'BAAK' => $query->whereIn('letters.category', self::ACADEMIC)->where('letters.status', '<>', 'Draft'),
      'HRD' => $query->whereIn('letters.category', self::PERSONNEL)->where(function ($q) use ($user) {
          $q->where('letters.status', '<>', 'Draft')->orWhere('letters.owner_id', $user->id);
        }),
      'ADMIN' => $query,
      default => abort(403),
    };
  }

  private function input(Request $request): array
  {
    $role = $request->user()->role;
    abort_unless(in_array($role, ['MAHASISWA', 'HRD'], true), 403, 'Peran Anda tidak dapat mengajukan surat.');

    if ($request->filled('purpose_category') && !$request->filled('purpose')) {
      $request->merge(['purpose' => $request->input('purpose_category')]);
    }
    if ($request->filled('notes') && !$request->filled('detail')) {
      $request->merge(['detail' => $request->input('notes')]);
    }

    $category = (string) $request->input('category', '');

    $rules = [
      'category' => ['required', Rule::in($role === 'MAHASISWA' ? self::ACADEMIC : self::PERSONNEL)],
      'purpose' => 'required|string|max:240',
      'recipient' => 'nullable|string|max:240',
      'detail' => 'nullable|string|max:2000',
      'subject' => $role === 'HRD' ? 'required|string|max:180' : 'prohibited',
      'status' => 'nullable|in:Draft,Menunggu Verifikasi',
      'details' => $role === 'MAHASISWA' ? 'required|array' : 'nullable|array',
    ];

    $detailRules = match ($category) {
      'SKA' => [
        'details.waket3_name' => ['required', 'string', 'max:150'],
        'details.waket3_nidn' => ['required', 'string', 'max:50'],
        'details.student_name' => ['required', 'string', 'max:150'],
        'details.student_nim' => ['required', 'string', 'max:50'],
        'details.gender' => ['required', 'in:Laki-laki,Perempuan'],
        'details.ttl' => ['required', 'string', 'max:150'],
        'details.nik' => ['required', 'string', 'max:30'],
        'details.address' => ['required', 'string', 'max:500'],
        'details.academic_year' => ['required', 'string', 'max:50'],
      ],
      'PP' => [
        'details.recipient' => ['required', 'string', 'max:200'],
        'details.prodi' => ['required', 'string', 'max:150'],
        'details.academic_year' => ['required', 'string', 'max:50'],
        'details.student_name' => ['required', 'string', 'max:150'],
        'details.student_nim' => ['required', 'string', 'max:50'],
        'details.execution_month' => ['required', 'string', 'max:100'],
        'details.kaprodi_name' => ['required', 'string', 'max:150'],
        'details.kaprodi_nim' => ['required', 'string', 'max:50'],
      ],
      'AKT' => [
        'details.waket3_name' => ['required', 'string', 'max:150'],
        'details.waket3_nidn' => ['required', 'string', 'max:50'],
        'details.waket3_position' => ['required', 'string', 'max:150'],
        'details.waket3_institution' => ['required', 'string', 'max:150'],
        'details.student_name' => ['required', 'string', 'max:150'],
        'details.student_nim' => ['required', 'string', 'max:50'],
        'details.prodi' => ['required', 'string', 'max:150'],
        'details.class_name' => ['required', 'string', 'max:100'],
        'details.semester' => ['required', 'string', 'max:30'],
        'details.academic_year' => ['required', 'string', 'max:50'],
        'details.parent_name' => ['required', 'string', 'max:150'],
        'details.parent_nip' => ['required', 'string', 'max:50'],
        'details.parent_rank' => ['required', 'string', 'max:100'],
        'details.parent_institution' => ['required', 'string', 'max:150'],
      ],
      'AK' => [
        'details.student_name' => ['required', 'string', 'max:150'],
        'details.ttl' => ['required', 'string', 'max:150'],
        'details.student_nim' => ['required', 'string', 'max:50'],
        'details.prodi' => ['required', 'string', 'max:150'],
        'details.department' => ['required', 'string', 'max:150'],
        'details.active_date' => ['required', 'date'],
      ],
      default => [],
    };

    $validated = $request->validate($rules + $detailRules);
    $detailsArray = $validated['details'] ?? [];

    $summaryDetail = $validated['detail'] ?? null;
    if (($summaryDetail === null || $summaryDetail === '') && !empty($detailsArray)) {
      $summaryDetail = collect($detailsArray)
        ->map(fn($v, $k) => "{$k}: {$v}")
        ->implode(' | ');
    }

    $recipient = $validated['recipient'] ?? ($detailsArray['recipient'] ?? null);

    $payload = [
      'category' => $validated['category'],
      'purpose' => $validated['purpose'],
      'detail' => $summaryDetail ?: '-',
      'status' => $validated['status'] ?? 'Menunggu Verifikasi',
    ];

    if (isset($validated['subject'])) {
      $payload['subject'] = $validated['subject'];
    }
    if (Schema::hasColumn('letters', 'recipient') && $recipient !== null) {
      $payload['recipient'] = $recipient;
    }
    if (Schema::hasColumn('letters', 'details')) {
      $payload['details'] = json_encode($detailsArray, JSON_UNESCAPED_UNICODE);
    }

    return $payload;
  }

  private function issue(object $letter, int $actor): array
  {
    $issued = now('Asia/Jakarta');
    $key = ['category' => $letter->category, 'year' => $issued->year];
    DB::table('letter_sequences')->insertOrIgnore($key + ['last_number' => 0]);
    $sequence = DB::table('letter_sequences')->where($key)->lockForUpdate()->first()->last_number + 1;
    DB::table('letter_sequences')->where($key)->update(['last_number' => $sequence]);
    $number = sprintf('%03d/%s/STIKES/%d', $sequence, $letter->category, $issued->year);
    $token = Str::random(48);
    $url = rtrim(config('app.url'), '/') . '/validate/' . $token;
    $qr = (new SvgWriter())->write(QrCode::create($url)->setSize(260)->setMargin(12))->getDataUri();
    $owner = DB::table('users')->where('id', $letter->owner_id)->first(['name', 'nim', 'prodi']);
    [$title, $label, $intro] = self::TYPES[$letter->category];

    $details = [];
    if (isset($letter->details)) {
      if (is_array($letter->details)) {
        $details = $letter->details;
      } elseif (is_string($letter->details) && $letter->details !== '') {
        $decoded = json_decode($letter->details, true);
        if (is_array($decoded)) {
          $details = $decoded;
        }
      }
    }

    $html = view('letter', [
      'number' => $number,
      'issued' => $issued->locale('id')->translatedFormat('j F Y'),
      'title' => $title,
      'label' => $label,
      'intro' => $intro,
      'qr' => $qr,
      'token' => $token,
      'category' => $letter->category,
      'name' => $details['student_name'] ?? $letter->subject ?? $owner->name,
      'nim' => $letter->subject ? null : ($details['student_nim'] ?? $owner->nim),
      'prodi' => $letter->subject ? null : ($details['prodi'] ?? $owner->prodi),
      'purpose' => $letter->purpose,
      'detail' => $letter->detail,
      'details' => $details,
    ])->render();
    $options = new Options([
      'isRemoteEnabled' => false,
      'isPhpEnabled' => false,
      'defaultFont' => 'DejaVu Sans',
    ]);
    $pdf = new Dompdf($options);
    $pdf->setPaper('A4');
    $pdf->loadHtml($html, 'UTF-8');
    $pdf->render();
    return [
      'status' => 'Terbit',
      'number' => $number,
      'issued_by' => $actor,
      'issued_at' => now(),
      'token_hash' => hash('sha256', $token),
      'pdf_base64' => base64_encode($pdf->output()),
    ];
  }

  private function history(string $id)
  {
    return DB::table('letter_activity')->where('letter_id', $id)->orderBy('id')->get(['action', 'created_at']);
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

  // =========================================================================
  // ALUR TINJAUAN, REVISI & PENERBITAN HRD
  // =========================================================================

  public function hrdReviewDetail(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'HRD', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('hrd.letters.review', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function hrdRevisionForm(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'HRD', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('hrd.letters.revision', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function hrdStoreRevision(Request $request, string $id)
  {
    $actor = $request->user();
    abort_unless($actor->role === 'HRD', 403);

    $data = $request->validate([
      'revision_field' => 'nullable|string|max:120',
      'note' => 'required|string|max:1000',
    ]);

    DB::transaction(function () use ($request, $id, $actor, $data) {
      $letter = $this->visible($request)->where('letters.id', $id)->lockForUpdate()->first();
      abort_unless($letter, 404, 'Surat tidak ditemukan.');

      DB::table('letters')->where('id', $id)->update([
        'status' => 'Perlu revisi',
        'note' => $data['note'],
        'reviewed_by' => $actor->id,
        'updated_at' => now(),
      ]);

      $this->audit($request, $id, 'Meminta revisi permohonan pegawai');
    }, 3);

    return redirect()->route('letters.index', ['status' => 'Perlu revisi'])
      ->with('notice', 'Permintaan revisi telah dikirim ke pegawai.');
  }

  public function hrdTemplatePreview(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'HRD', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('hrd.letters.template-preview', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function hrdPublishConfirm(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'HRD', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('hrd.letters.publish-confirm', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }

  public function hrdPublish(Request $request, string $id)
  {
    $actor = $request->user();
    abort_unless($actor->role === 'HRD', 403);

    DB::transaction(function () use ($request, $id, $actor) {
      $letter = $this->visible($request)->where('letters.id', $id)->lockForUpdate()->first();
      abort_unless($letter, 404, 'Surat tidak ditemukan.');
      abort_unless($letter->status !== 'Terbit', 409, 'Surat ini sudah diterbitkan.');

      $changes = $this->issue($letter, $actor->id) + ['updated_at' => now()];
      DB::table('letters')->where('id', $id)->update($changes);

      $this->audit($request, $id, 'Menerbitkan surat kepegawaian');
    }, 3);

    return redirect()->route('hrd.letters.published', $id)
      ->with('notice', 'Surat kepegawaian berhasil diterbitkan.');
  }

  public function hrdPublishedSummary(Request $request, string $id)
  {
    abort_unless($request->user()->role === 'HRD', 403);
    $letter = $this->findLetterOrFail($request, $id);
    $stats = $this->statsFor($request);

    return view('hrd.letters.published', [
      'letter' => $letter,
      'pendingCount' => $stats['pending'],
    ]);
  }
}