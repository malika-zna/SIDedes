<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AdminLog;
use App\Support\AdminUi;
use App\Support\Backup;
use App\Support\LetterTemplate;
use App\Support\Officials;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Halaman Admin: dasbor, pengguna, peran, konfigurasi surat, dan log aktivitas. */
class AdminController
{
  // =========================================================================
  // 1. DASBOR
  // =========================================================================

  public function dashboard(Request $request)
  {
    return $this->page($request, 'admin.dashboard', [
      'roleTotals' => $this->roleTotals(),
      'activeTemplates' => array_count_values(array_map(fn($t) => $t->book, array_filter(LetterTemplate::all(), fn($t) => $t->status === 'Aktif'))),
      'logs' => $this->adminLogs(limit: 4),
    ]);
  }

  // =========================================================================
  // 2. PENGGUNA DAN PERAN
  // =========================================================================

  public function users(Request $request)
  {
    return $this->page($request, 'admin.users.index', [
      'users' => User::orderBy('name')->get(['id', 'name', 'email', 'role', 'nim', 'prodi']),
      'invitations' => DB::table('invitations')->whereNull('accepted_at')->orderByDesc('sent_at')->orderByDesc('id')->get(),
    ]);
  }

  public function roles(Request $request)
  {
    return $this->page($request, 'admin.roles.index', ['roleTotals' => $this->roleTotals()]);
  }

  public function editRole(Request $request, User $user)
  {
    return $this->page($request, 'admin.roles.edit', ['target' => $user, 'draft' => $this->draft($request, $user)]);
  }

  public function reviewRole(Request $request, User $user)
  {
    $data = $request->validate([
      'role' => ['required', Rule::in(array_keys(AdminUi::ROLES)), Rule::notIn([$user->role])],
      'reason' => 'required|string|max:240',
    ], [
      'role.required' => 'Pilih peran baru.', 'role.not_in' => 'Pilih peran yang berbeda dari peran saat ini.', 'role.in' => 'Peran tidak tersedia.',
      'reason.required' => 'Tulis alasan perubahan.', 'reason.max' => 'Alasan terlalu panjang.',
    ]);
    $this->ensureOther($request, $user);
    $request->session()->put("role-draft.{$user->id}", $data);

    return redirect()->route('admin.roles.confirm', $user);
  }

  public function confirmRole(Request $request, User $user)
  {
    $draft = $this->draft($request, $user);

    return $draft ? $this->page($request, 'admin.roles.confirm', ['target' => $user, 'draft' => $draft]) : redirect()->route('admin.roles.edit', $user);
  }

  public function saveRole(Request $request, User $user)
  {
    $draft = $this->draft($request, $user);
    if (!$draft) {
      return redirect()->route('admin.roles.edit', $user);
    }
    $this->ensureOther($request, $user);

    DB::transaction(function () use ($request, $user, $draft) {
      $before = $user->role;
      $user->forceFill(['role' => $draft['role']])->save();
      AdminLog::write($request->user(), 'role', 'Peran pengguna diubah', $user->name, [
        'subject_detail' => AdminUi::userId($user->id), 'before' => $before, 'after' => $draft['role'], 'note' => $draft['reason'], 'ref_id' => $user->id,
      ]);
    });
    $request->session()->forget("role-draft.{$user->id}");

    return redirect()->route('admin.roles.updated', $user);
  }

  public function roleUpdated(Request $request, User $user)
  {
    $log = $this->adminLogs('role')->firstWhere('ref_id', $user->id);

    return $log ? $this->page($request, 'admin.roles.updated', ['target' => $user, 'log' => $log]) : redirect()->route('admin.users');
  }

  // =========================================================================
  // 3. LOG AKTIVITAS
  // =========================================================================

  public function activity(Request $request)
  {
    $kind = is_string($request->query('jenis')) ? $request->query('jenis') : '';

    return $this->page($request, 'admin.activity.index', [
      'kind' => $kind,
      'logs' => $kind === 'surat' ? $this->letterLogs() : $this->adminLogs($kind),
    ]);
  }

  // =========================================================================
  // 4. KONFIGURASI SURAT
  // =========================================================================

  public function settings(Request $request)
  {
    return $this->page($request, 'admin.settings.index', [
      'templates' => LetterTemplate::all(),
      'next' => ['AKD' => $this->lastNumber('AKD') + 1, 'HRD' => $this->lastNumber('HRD') + 1],
      'markGaps' => Settings::get('mark_gaps') === '1',
      'retention' => Settings::retention(),
      'substitutes' => DB::table('officials')->where('is_active', true)->where('use_substitute', true)->count(),
      'backup' => Backup::latest(),
    ]);
  }

  public function saveSettings(Request $request)
  {
    $data = $request->validate([
      'next.AKD' => 'required|integer|min:1|max:9999', 'next.HRD' => 'required|integer|min:1|max:9999',
      'retention' => 'required|integer|min:1|max:50',
    ], [
      'required' => 'Kolom ini wajib diisi.', 'integer' => 'Isi dengan angka.', 'min' => 'Angka terlalu kecil.', 'max' => 'Angka terlalu besar.',
    ]);
    $markGaps = $request->boolean('mark_gaps');
    $actor = $request->user();

    DB::transaction(function () use ($data, $markGaps, $actor) {
      $year = now('Asia/Jakarta')->year;
      foreach (['AKD' => 'akademik', 'HRD' => 'kepegawaian'] as $book => $label) {
        $where = ['category' => $book, 'year' => $year];
        DB::table('letter_sequences')->insertOrIgnore($where + ['last_number' => 0]);
        $last = (int) DB::table('letter_sequences')->where($where)->lockForUpdate()->value('last_number');
        $next = (int) $data['next'][$book];
        if ($next <= $last) {
          throw ValidationException::withMessages(["next.{$book}" => sprintf('Nomor %03d sudah dipakai. Isi %03d atau lebih.', $last, $last + 1)]);
        }
        if ($next > $last + 1) {
          DB::table('letter_sequences')->where($where)->update(['last_number' => $next - 1]);
          AdminLog::write($actor, 'config', $markGaps ? 'Nomor surat terlompat' : 'Nomor berikutnya diubah', "Nomor {$label} berikutnya", [
            'subject_detail' => sprintf('Nomor %03d sampai %03d tidak dipakai', $last + 1, $next - 1),
            'before' => sprintf('%03d', $last + 1), 'after' => sprintf('%03d', $next),
          ]);
        }
      }
      if ((int) $data['retention'] !== Settings::retention()) {
        AdminLog::write($actor, 'config', 'Masa simpan arsip diubah', 'Masa simpan arsip', ['before' => Settings::retention() . ' tahun', 'after' => $data['retention'] . ' tahun']);
        Settings::set('retention_years', (string) $data['retention']);
      }
      if ($markGaps !== (Settings::get('mark_gaps') === '1')) {
        AdminLog::write($actor, 'config', 'Penanda nomor terlompat diubah', 'Tandai nomor yang terlompat', ['before' => $markGaps ? 'Mati' : 'Aktif', 'after' => $markGaps ? 'Aktif' : 'Mati']);
        Settings::set('mark_gaps', $markGaps ? '1' : '0');
      }
    });

    return redirect()->route('admin.settings')->with('notice', 'Konfigurasi surat disimpan');
  }

  public function editType(Request $request, string $code)
  {
    $template = LetterTemplate::find($code);
    abort_unless($template, 404);

    return $this->page($request, 'admin.settings.edit', ['template' => $template]);
  }

  public function saveType(Request $request, string $code)
  {
    $template = LetterTemplate::find($code);
    abort_unless($template, 404);
    $data = $request->validate([
      'number_code' => ['required', 'string', 'max:20', 'regex:' . TemplateController::NUMBER_CODE, Rule::unique('letter_templates', 'number_code')->ignore($code, 'code')],
      'signer' => ['required', Rule::in(array_keys(Officials::LABELS))],
      'signature' => ['required', Rule::in(array_keys(LetterTemplate::SIGNATURES))],
      'status' => 'required|in:Aktif,Draf',
    ], TemplateController::MESSAGES);

    $labels = ['number_code' => 'kode nomor', 'signer' => 'penanda tangan', 'signature' => 'tanda tangan', 'status' => 'status'];
    $changed = array_filter(array_keys($labels), fn($key) => $template->$key !== $data[$key]);
    if ($changed) {
      DB::table('letter_templates')->where('code', $code)->update($data + ['updated_by' => $request->user()->name, 'updated_at' => now()]);
      LetterTemplate::flush();
      $show = fn(string $key, string $value) => $key === 'signer' ? Officials::LABELS[$value][0] : ($key === 'signature' ? LetterTemplate::SIGNATURES[$value] : $value);
      AdminLog::write($request->user(), 'config', 'Aturan surat diubah', $template->name, [
        'subject_detail' => 'Mengubah ' . implode(', ', array_map(fn($key) => $labels[$key], $changed)),
        'before' => implode(', ', array_map(fn($key) => $show($key, $template->$key), $changed)),
        'after' => implode(', ', array_map(fn($key) => $show($key, $data[$key]), $changed)),
      ]);
    }

    return redirect()->route('admin.settings', $template->book === 'HRD' ? ['buku' => 'HRD'] : [])->with('notice', "Aturan {$template->name} disimpan");
  }

  public function officials(Request $request)
  {
    return $this->page($request, 'admin.settings.officials', ['slots' => Officials::slots()]);
  }

  public function saveOfficial(Request $request)
  {
    $data = $request->validate([
      'role' => ['required', Rule::in(array_keys(Officials::LABELS))], 'prodi' => 'nullable|required_if:role,KAPRODI|string|max:150',
      'name' => 'required|string|max:150', 'nidn' => 'required|string|max:60',
      'substitute_name' => 'nullable|required_with:use_substitute|string|max:150', 'substitute_nidn' => 'nullable|required_with:use_substitute|string|max:60',
    ], [
      'name.required' => 'Nama pejabat wajib diisi.', 'nidn.required' => 'NIDN atau NIP wajib diisi.',
      'substitute_name.required_with' => 'Isi nama pengganti sebelum mengaktifkannya.', 'substitute_nidn.required_with' => 'Isi NIDN pengganti sebelum mengaktifkannya.',
      'max' => 'Isian terlalu panjang.',
    ]);
    $prodi = $data['role'] === 'KAPRODI' ? $data['prodi'] : null;
    $label = Officials::LABELS[$data['role']][1] . ($prodi ? " {$prodi}" : '');
    $before = Officials::signer($data['role'], $prodi)->name;

    DB::transaction(function () use ($request, $data, $prodi, $label, $before) {
      $row = Officials::find($data['role'], $prodi);
      $values = [
        'name' => $data['name'], 'nidn_nip' => $data['nidn'], 'position' => $label, 'institution' => LetterTemplate::CAMPUS, 'updated_at' => now(),
        'substitute_name' => $data['substitute_name'] ?? null, 'substitute_nidn' => $data['substitute_nidn'] ?? null,
        'use_substitute' => $request->boolean('use_substitute'),
      ];
      $row
        ? DB::table('officials')->where('id', $row->id)->update($values)
        : DB::table('officials')->insert($values + ['role_key' => $data['role'], 'prodi' => $prodi, 'is_active' => true, 'created_at' => now()]);
      AdminLog::write($request->user(), 'config', 'Penanda tangan diubah', $label, [
        'subject_detail' => $request->boolean('use_substitute') ? 'Memakai penanda tangan pengganti' : 'Memakai pejabat utama',
        'before' => $before ?: 'Belum diisi', 'after' => Officials::signer($data['role'], $prodi)->name,
      ]);
    });

    return redirect()->route('admin.officials')->with('notice', "Data {$label} disimpan");
  }

  public function createBackup(Request $request)
  {
    try {
      $file = Backup::run();
    } catch (\Throwable $error) {
      report($error);

      return redirect()->route('admin.settings')->withErrors('Cadangan gagal dibuat. Minta Tim TI memeriksa izin folder storage.');
    }
    if ($file) {
      AdminLog::write($request->user(), 'config', 'Cadangan data dibuat', $file);
    }

    return redirect()->route('admin.settings')->with('notice', $file ? 'Cadangan data berhasil dibuat' : 'Cadangan lain sedang dibuat. Coba lagi sebentar lagi.');
  }

  public function downloadBackup(Request $request)
  {
    $backup = Backup::latest();
    abort_unless($backup, 404, 'Belum ada cadangan.');
    AdminLog::write($request->user(), 'config', 'Cadangan data diunduh', $backup->name);

    return response()->download($backup->path, $backup->name, ['Content-Type' => 'application/gzip', 'Cache-Control' => 'no-store']);
  }

  // =========================================================================
  // 5. HELPER
  // =========================================================================

  private function page(Request $request, string $view, array $data)
  {
    return view($view, $data + ['pendingInvites' => DB::table('invitations')->whereNull('accepted_at')->count()]);
  }

  private function draft(Request $request, User $user): ?array
  {
    $draft = $request->session()->get("role-draft.{$user->id}");

    return $draft && $draft['role'] !== $user->role ? $draft : null;
  }

  /** Admin tidak bisa mengubah perannya sendiri, supaya selalu ada satu Admin yang bisa masuk. */
  private function ensureOther(Request $request, User $user): void
  {
    if ($request->user()->id === $user->id) {
      throw ValidationException::withMessages(['role' => 'Anda tidak bisa mengubah peran sendiri. Minta Admin lain melakukannya.']);
    }
  }

  private function roleTotals(): array
  {
    $totals = DB::table('users')->select('role', DB::raw('COUNT(*) as total'))->groupBy('role')->pluck('total', 'role');

    return array_map(fn($role) => (int) ($totals[$role] ?? 0), array_combine(array_keys(AdminUi::ROLES), array_keys(AdminUi::ROLES)));
  }

  private function lastNumber(string $book): int
  {
    return (int) DB::table('letter_sequences')->where(['category' => $book, 'year' => now('Asia/Jakarta')->year])->value('last_number');
  }

  private function adminLogs(string $kind = '', int $limit = 300): Collection
  {
    return DB::table('admin_logs')
      ->leftJoin('invitations', fn($join) => $join->on('invitations.id', '=', 'admin_logs.ref_id')->where('admin_logs.kind', 'invite'))
      ->when(isset(AdminLog::KINDS[$kind]), fn($q) => $q->where('admin_logs.kind', $kind))
      ->orderByDesc('admin_logs.id')->limit($limit)
      ->get(['admin_logs.*', 'invitations.accepted_at', 'invitations.expires_at']);
  }

  /** Riwayat surat dengan bentuk yang sama seperti admin_logs. */
  private function letterLogs(): Collection
  {
    return DB::table('letter_activity')
      ->join('letters', 'letters.id', '=', 'letter_activity.letter_id')
      ->join('users as owner', 'owner.id', '=', 'letters.owner_id')
      ->join('users as actor', 'actor.id', '=', 'letter_activity.actor_id')
      ->orderByDesc('letter_activity.id')->limit(300)
      ->get(['letter_activity.id', 'letter_activity.action', 'letter_activity.actor', 'actor.role as actor_role', 'letter_activity.created_at',
        'letters.id as letter_id', 'letters.ref', 'letters.number', 'letters.category', 'letters.subject as employee', 'owner.name as owner'])
      ->map(fn($row) => (object) [
        'id' => $row->id, 'kind' => 'surat', 'title' => $row->action, 'actor' => $row->actor, 'actor_role' => $row->actor_role,
        'subject' => $row->employee ?? $row->owner, 'subject_detail' => $row->number ?? $row->ref ?? 'Draf', 'before' => null, 'after' => LetterTemplate::title($row->category),
        'note' => null, 'letter_id' => $row->letter_id, 'created_at' => $row->created_at,
      ]);
  }
}
