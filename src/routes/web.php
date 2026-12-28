<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\TemplateController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\AuthenticatedPortal;
use App\Support\AdminSampleData;
use App\Support\BaakSampleData;
use App\Support\LetterTemplate;
use App\Support\MahasiswaSampleData;
use App\Support\Officials;
use App\Support\PortalSampleData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

if (app()->environment('local')) {
  Route::prefix('preview')->group(function () {
    $getPreviewUser = function (Request $request) {
      $role = strtoupper($request->query('role', 'MAHASISWA'));
      $users = [
        'MAHASISWA' => ['id' => 1, 'name' => 'Nadia Putri', 'role' => 'MAHASISWA', 'nim' => '23104027', 'prodi' => 'S1 Keperawatan', 'semester' => 7],
        'BAAK' => ['id' => 2, 'name' => 'Sari Wulandari', 'role' => 'BAAK'],
        'HRD' => ['id' => 3, 'name' => 'Dimas Pratama', 'role' => 'HRD'],
        'ADMIN' => ['id' => 4, 'name' => 'Ayu Rahmawati', 'role' => 'ADMIN'],
      ];

      return (object) ($users[$role] ?? $users['MAHASISWA']);
    };

    $isRole = fn(Request $r, string $role) => $getPreviewUser($r)->role === $role;

    // Data contoh halaman BAAK
    $baakPage = fn(Request $r, string $view, array $data = []) => view($view, $data + [
      'previewUser' => $getPreviewUser($r),
      'stats' => BaakSampleData::stats(),
    ]);
    $baakLetterPage = fn(string $view) => fn(Request $r, string $id) => $baakPage($r, $view, [
      'letter' => BaakSampleData::find($id) ?? BaakSampleData::queue($r->boolean('resubmitted'))->first(),
    ]);

    // Data contoh halaman mahasiswa
    $mahasiswaPage = fn(string $view, array $data = []) => view("mahasiswa.{$view}", $data + [
      'previewUser' => MahasiswaSampleData::user(),
      'stats' => MahasiswaSampleData::stats(),
    ]);
    $mahasiswaLetterPage = fn(string $view) => function (Request $r, string $id) use ($mahasiswaPage, $view) {
      $letter = $id === 'new'
        ? MahasiswaSampleData::submitted((string) $r->query('category'))
        : MahasiswaSampleData::find($id, $r->boolean('resubmitted'));

      return $mahasiswaPage("letters.{$view}", [
        'letter' => $letter,
        'activity' => MahasiswaSampleData::activity($letter, $r->boolean('resubmitted')),
      ]);
    };

    // Data contoh halaman HRD
    $hrdPage = function (Request $r, string $view, array $data = []) use ($getPreviewUser) {
      $letters = PortalSampleData::letters('HRD');

      return view("hrd.{$view}", $data + [
        'previewUser' => $getPreviewUser($r),
        'letters' => $letters,
        'recentLetters' => $letters->take(4),
        'categoryTotals' => $letters->countBy('title')->sortDesc()->all(),
        'stats' => PortalSampleData::stats($letters),
        'source' => null,
        'employees' => collect(),
        'employee' => (object) ['name' => 'Lina Hartati', 'unit' => 'Administrasi umum', 'position' => 'Staf administrasi'],
        'backup' => (object) ['at' => BaakSampleData::today()],
      ]);
    };
    $hrdLetterPage = fn(string $view) => fn(Request $r, string $id) => $hrdPage($r, "letters.{$view}", [
      'letter' => PortalSampleData::letters('HRD')->firstWhere('id', $id) ?? PortalSampleData::letters('HRD')->first(),
    ]);
    $hrdIssued = fn() => PortalSampleData::letters('HRD')->where('status', 'Terbit')->values();

    // Halaman yang ada di beberapa peran
    Route::get('/dashboard', fn(Request $r) => match ($getPreviewUser($r)->role) {
      'MAHASISWA' => $mahasiswaPage('dashboard', ['recentLetters' => MahasiswaSampleData::letters()->take(4)]),
      'BAAK' => $baakPage($r, 'baak.dashboard', ['recentLetters' => BaakSampleData::recent(), 'categoryTotals' => BaakSampleData::categoryTotals()]),
      'HRD' => $hrdPage($r, 'dashboard'),
      default => view('admin.dashboard', [
        'previewUser' => $getPreviewUser($r), 'pendingInvites' => 5, 'roleTotals' => AdminSampleData::ROLE_TOTALS, 'logs' => AdminSampleData::logs(), 'activeTemplates' => ['AKD' => 4, 'HRD' => 5],
      ]),
    });
    Route::get('/letters', fn(Request $r) => match ($getPreviewUser($r)->role) {
      'BAAK' => $baakPage($r, 'baak.letters.index', [
        'letters' => $r->query('status') === 'Terbit'
          ? BaakSampleData::issued()
          : BaakSampleData::queue($r->query('sub') === 'resubmitted' || $r->boolean('resubmitted')),
      ]),
      'HRD' => $hrdPage($r, 'letters.index', $r->query('status') === 'Terbit' ? ['letters' => $hrdIssued()] : []),
      default => $mahasiswaPage('letters.index', ['letters' => MahasiswaSampleData::letters($r->boolean('resubmitted'))]),
    });
    $templatePage = fn(Request $r, string $view, array $data) => $isRole($r, 'HRD') ? $hrdPage($r, $view, $data + ['book' => 'HRD']) : $baakPage($r, "baak.{$view}", $data + ['book' => 'AKD']);
    Route::get('/templates', fn(Request $r) => $templatePage($r, 'templates', ['templates' => LetterTemplate::of($isRole($r, 'HRD') ? 'HRD' : 'AKD')]));
    Route::get('/templates/create', fn(Request $r) => $templatePage($r, 'template-form', ['template' => null]));
    Route::get('/templates/{code}/edit', fn(Request $r, string $code) => $templatePage($r, 'template-form', ['template' => LetterTemplate::find($code) ?? LetterTemplate::find('AK')]));
    Route::get('/archive', fn(Request $r) => match ($getPreviewUser($r)->role) {
      'BAAK' => $baakPage($r, 'baak.archive', ['letters' => BaakSampleData::archive(), 'backup' => null]),
      'HRD' => $hrdPage($r, 'archive', ['letters' => $hrdIssued()]),
      default => $mahasiswaPage('archive', ['letters' => MahasiswaSampleData::letters()->where('status', 'Terbit')->values()]),
    });
    Route::get('/help', fn(Request $r) => match ($getPreviewUser($r)->role) {
      'BAAK' => $baakPage($r, 'baak.help'),
      'HRD' => $hrdPage($r, 'help'),
      'ADMIN' => view('admin.help', ['previewUser' => $getPreviewUser($r), 'pendingInvites' => 5]),
      default => $mahasiswaPage('help'),
    });
    Route::get('/letters/create', fn(Request $r) => $isRole($r, 'HRD') ? $hrdPage($r, 'letters.create') : $mahasiswaPage('letters.create', [
      'source' => is_string($r->query('dari')) ? MahasiswaSampleData::find($r->query('dari')) : null,
    ]));
    Route::get('/letters/{id}/edit', fn(Request $r, string $id) => $isRole($r, 'HRD') ? $hrdLetterPage('edit')($r, $id) : $mahasiswaLetterPage('edit')($r, $id));

    // Halaman mahasiswa
    Route::get('/letters/{id}/confirmation', $mahasiswaLetterPage('confirmation'));
    Route::get('/letters/{id}', $mahasiswaLetterPage('show'));
    Route::get('/letters/{id}/resubmit-confirmation', $mahasiswaLetterPage('resubmit-confirmation'));
    Route::get('/letters/{id}/preview', $mahasiswaLetterPage('preview'));

    // Halaman BAAK
    Route::get('/letters/{id}/verify', $baakLetterPage('baak.letters.verify'));
    Route::get('/letters/{id}/request-revision', $baakLetterPage('baak.letters.revision'));
    Route::get('/letters/{id}/template-preview', $baakLetterPage('baak.letters.template-preview'));
    Route::get('/letters/{id}/publish-confirm', $baakLetterPage('baak.letters.publish-confirm'));
    Route::get('/letters/{id}/published', $baakLetterPage('baak.letters.published'));

    // Halaman HRD
    Route::get('/letters/{id}/hrd-review', $hrdLetterPage('review'));
    Route::get('/letters/{id}/hrd-request-revision', $hrdLetterPage('revision'));
    Route::get('/letters/{id}/hrd-template-preview', $hrdLetterPage('template-preview'));
    Route::get('/letters/{id}/hrd-publish-confirm', $hrdLetterPage('publish-confirm'));
    Route::get('/letters/{id}/hrd-published', $hrdLetterPage('published'));

    // Halaman Admin
    $adminPage = fn(Request $r, string $view, array $data = []) => view("admin.{$view}", $data + [
      'previewUser' => $getPreviewUser($r),
      'pendingInvites' => 5,
      'roleTotals' => AdminSampleData::ROLE_TOTALS,
    ]);
    $adminUser = fn(string $id) => AdminSampleData::users()->firstWhere('id', (int) $id) ?? AdminSampleData::users()->first();
    Route::get('/users', fn(Request $r) => $adminPage($r, 'users.index', ['users' => AdminSampleData::users(), 'invitations' => AdminSampleData::invitations()]));
    Route::get('/users/invite', fn(Request $r) => $adminPage($r, 'users.invite', ['programs' => ['S1 Keperawatan']]));
    Route::get('/users/{id}/role', fn(Request $r, string $id) => $adminPage($r, 'roles.edit', ['target' => $adminUser($id), 'draft' => null]));
    Route::get('/users/{id}/role/confirm', fn(Request $r, string $id) => $adminPage($r, 'roles.confirm', [
      'target' => $adminUser($id), 'draft' => ['role' => 'BAAK', 'reason' => 'Rafi berpindah tugas ke unit akademik'],
    ]));
    Route::get('/users/{id}/role/updated', fn(Request $r, string $id) => $adminPage($r, 'roles.updated', ['target' => $adminUser($id), 'log' => AdminSampleData::logs()->first()]));
    Route::get('/roles', fn(Request $r) => $adminPage($r, 'roles.index'));
    Route::get('/settings', fn(Request $r) => $adminPage($r, 'settings.index', [
      'templates' => LetterTemplate::all(), 'next' => ['AKD' => 32, 'HRD' => 16], 'markGaps' => true, 'retention' => 5, 'substitutes' => 1, 'backup' => null,
    ]));
    Route::get('/settings/types/{code}', fn(Request $r, string $code) => $adminPage($r, 'settings.edit', ['template' => LetterTemplate::find($code) ?? LetterTemplate::find('AK')]));
    Route::get('/settings/officials', fn(Request $r) => $adminPage($r, 'settings.officials', ['slots' => array_map(fn($slot) => (object) [
      'role' => $slot[0], 'prodi' => $slot[1], 'label' => Officials::LABELS[$slot[0]][1] . ($slot[1] ? " {$slot[1]}" : ''), 'row' => Officials::find(...$slot),
    ], [['WAKET_3', null], ['KETUA', null], ['KAPRODI', 'S1 Keperawatan']])]));
    Route::get('/activity', fn(Request $r) => $adminPage($r, 'activity.index', [
      'kind' => (string) $r->query('jenis'), 'logs' => AdminSampleData::logs()->when($r->query('jenis'), fn($logs, $kind) => $logs->where('kind', $kind)->values()),
    ]));
  });
}

// Validasi surat publik (mendukung QR link /validate/{token} dan form cek manual)
Route::get('/validate', [LetterController::class, 'validatePage'])
  ->name('letters.validate.form')
  ->middleware('throttle:30,1,validasi');

Route::get('/validate/{token}', [LetterController::class, 'validateToken'])
  ->where('token', '[A-Za-z0-9]{48}')
  ->name('letters.validate')
  ->middleware('throttle:30,1,validasi');

// Autentikasi sesi Blade
Route::middleware('guest')->group(function () {
  Route::get('/login', fn() => view('auth.login'))->name('login');

  Route::post('/login', function (Request $request) {
    $data = $request->validate([
      'email' => 'required|email|max:255',
      'password' => 'required|string|max:72',
    ]);

    $credentials = [
      'email' => Str::lower($data['email']),
      'password' => $data['password'],
    ];

    // Dihitung per akun, supaya satu jaringan kampus tidak ikut terkunci.
    $limiter = 'login:' . $credentials['email'] . '|' . $request->ip();
    if (RateLimiter::tooManyAttempts($limiter, 8)) {
      return back()
        ->withInput($request->only('email'))
        ->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($limiter) . ' detik.']);
    }

    if (!Auth::attempt($credentials)) {
      RateLimiter::hit($limiter);

      return back()
        ->withInput($request->only('email'))
        ->withErrors(['email' => 'Email atau kata sandi salah.']);
    }

    RateLimiter::clear($limiter);
    $request->session()->regenerate();

    return redirect()->intended(route('dashboard'));
  })->middleware('throttle:120,1,login')->name('login.submit');

  // Aktivasi akun dari undangan Admin
  Route::get('/undangan/{token}', [InvitationController::class, 'show'])->where('token', '[A-Za-z0-9]{48}')->name('invitations.show')->middleware('throttle:60,1,undangan');
  Route::post('/undangan/{token}', [InvitationController::class, 'accept'])->where('token', '[A-Za-z0-9]{48}')->name('invitations.accept')->middleware('throttle:20,1,aktivasi');
});

// Portal terautentikasi (Blade) - SEMUA RUTE UTAMA DIGABUNG DI SINI
Route::middleware(AuthenticatedPortal::class)->group(function () {
  Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
  })->name('logout');

  Route::get('/', [LetterController::class, 'dashboard'])->name('dashboard');
  Route::get('/letters', [LetterController::class, 'index'])->name('letters.index');

  // 1. Wizard Pengajuan Baru (Gambar 1 & 2) -> diletakkan SEBELUM /letters/{id}
  Route::get('/letters/create', [LetterController::class, 'createForm'])->name('letters.create');
  Route::post('/letters', [LetterController::class, 'create'])->name('letters.store');

  // 2. Konfirmasi Pengajuan Baru (Gambar 3)
  Route::get('/letters/{id}/confirmation', [LetterController::class, 'confirmation'])->whereUuid('id')->name('letters.confirmation');

  // 3. Detail Status Pengajuan (Gambar 4, 5, 6)
  Route::get('/letters/{id}', [LetterController::class, 'show'])->whereUuid('id')->name('letters.show');

  // 4. Perbaiki Pengajuan / Revisi & Konfirmasi Kirim Ulang (Gambar 7 & 8)
  Route::get('/letters/{id}/edit', [LetterController::class, 'edit'])->whereUuid('id')->name('letters.edit');
  Route::match(['put', 'patch'], '/letters/{id}', [LetterController::class, 'update'])->whereUuid('id')->name('letters.update');
  Route::get('/letters/{id}/resubmit-confirmation', [LetterController::class, 'resubmitConfirmation'])->whereUuid('id')->name('letters.resubmit-confirmation');

  // 5. Review BAAK/HRD, Pratinjau PDF & Unduh PDF (Gambar 9)
  Route::post('/letters/{id}/approve', [LetterController::class, 'approve'])->whereUuid('id')->name('letters.approve');
  Route::post('/letters/{id}/pickup', [LetterController::class, 'pickup'])->whereUuid('id')->name('letters.pickup');
  Route::get('/letters/{id}/preview', [LetterController::class, 'previewPdf'])->whereUuid('id')->name('letters.preview');
  Route::get('/letters/{id}/pdf', [LetterController::class, 'pdf'])->whereUuid('id')->name('letters.pdf');


  // --- RUTE KHUSUS ROLE BAAK (Taruh di dalam AuthenticatedPortal) ---

  // 1. Halaman Antrean Verifikasi menggunakan rute yang sudah ada: GET /letters (letters.index)
//    Filter tab & chip (?status=Menunggu&sub=resubmitted) ditangani via query string.

  // 2. Detail Verifikasi (Gambar 2 & 8 - otomatis tampilkan perbandingan jika dikirim ulang)
  Route::get('/letters/{id}/verify', [LetterController::class, 'verifyDetail'])
    ->whereUuid('id')->name('baak.letters.verify');

  // 3. Halaman Form Minta Revisi & Submit Revisi (Gambar 3)
  Route::get('/letters/{id}/request-revision', [LetterController::class, 'revisionForm'])
    ->whereUuid('id')->name('baak.letters.revision-form');
  Route::post('/letters/{id}/request-revision', [LetterController::class, 'storeRevision'])
    ->whereUuid('id')->name('baak.letters.request-revision');

  // 4. Pratinjau Surat dari Templat (Gambar 4)
  Route::get('/letters/{id}/template-preview', [LetterController::class, 'templatePreview'])
    ->whereUuid('id')->name('baak.letters.template-preview');

  // 5. Konfirmasi Penerbitan & Eksekusi Terbit (Gambar 5)
  Route::get('/letters/{id}/publish-confirm', [LetterController::class, 'publishConfirm'])
    ->whereUuid('id')->name('baak.letters.publish-confirm');
  Route::post('/letters/{id}/publish', [LetterController::class, 'publish'])
    ->whereUuid('id')->name('baak.letters.publish');

  // 6. Bukti Surat Berhasil Diterbitkan (Gambar 6)
  Route::get('/letters/{id}/published', [LetterController::class, 'publishedSummary'])
    ->whereUuid('id')->name('baak.letters.published');

  // 7. Template Surat, Arsip & Pusat Bantuan (isi halaman menyesuaikan peran)
  Route::get('/templates', [TemplateController::class, 'index'])->name('templates');
  Route::get('/templates/create', [TemplateController::class, 'create'])->name('templates.create');
  Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');
  Route::get('/templates/{code}/edit', [TemplateController::class, 'edit'])->name('templates.edit');
  Route::put('/templates/{code}', [TemplateController::class, 'update'])->name('templates.update');
  Route::get('/archive', [LetterController::class, 'archive'])->name('archive');
  Route::get('/archive/rekap', [LetterController::class, 'exportArchive'])->name('archive.export');
  Route::get('/help', [LetterController::class, 'help'])->name('help');

  // --- RUTE KHUSUS ROLE HRD (Taruh di dalam AuthenticatedPortal) ---
  Route::get('/letters/{id}/hrd-review', [LetterController::class, 'hrdReviewDetail'])
    ->whereUuid('id')->name('hrd.letters.review');

  Route::get('/letters/{id}/hrd-request-revision', [LetterController::class, 'hrdRevisionForm'])
    ->whereUuid('id')->name('hrd.letters.revision-form');
  Route::post('/letters/{id}/hrd-request-revision', [LetterController::class, 'storeRevision'])
    ->whereUuid('id')->name('hrd.letters.request-revision');

  Route::get('/letters/{id}/hrd-template-preview', [LetterController::class, 'hrdTemplatePreview'])
    ->whereUuid('id')->name('hrd.letters.template-preview');

  Route::get('/letters/{id}/hrd-publish-confirm', [LetterController::class, 'hrdPublishConfirm'])
    ->whereUuid('id')->name('hrd.letters.publish-confirm');
  Route::post('/letters/{id}/hrd-publish', [LetterController::class, 'publish'])
    ->whereUuid('id')->name('hrd.letters.publish');

  Route::get('/letters/{id}/hrd-published', [LetterController::class, 'hrdPublishedSummary'])
    ->whereUuid('id')->name('hrd.letters.published');

  // --- RUTE KHUSUS ROLE ADMIN ---
  Route::middleware(AdminOnly::class)->group(function () {
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/invite', [InvitationController::class, 'create'])->name('admin.invitations.create');
    Route::post('/users/invite', [InvitationController::class, 'store'])->name('admin.invitations.store');
    Route::post('/users/invitations/{id}/resend', [InvitationController::class, 'resend'])->whereNumber('id')->name('admin.invitations.resend');

    Route::get('/roles', [AdminController::class, 'roles'])->name('admin.roles');
    Route::get('/users/{user}/role', [AdminController::class, 'editRole'])->whereNumber('user')->name('admin.roles.edit');
    Route::post('/users/{user}/role/review', [AdminController::class, 'reviewRole'])->whereNumber('user')->name('admin.roles.review');
    Route::get('/users/{user}/role/confirm', [AdminController::class, 'confirmRole'])->whereNumber('user')->name('admin.roles.confirm');
    Route::post('/users/{user}/role', [AdminController::class, 'saveRole'])->whereNumber('user')->name('admin.roles.save');
    Route::get('/users/{user}/role/updated', [AdminController::class, 'roleUpdated'])->whereNumber('user')->name('admin.roles.updated');

    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'saveSettings'])->name('admin.settings.save');
    Route::get('/settings/types/{code}', [AdminController::class, 'editType'])->name('admin.settings.type');
    Route::post('/settings/types/{code}', [AdminController::class, 'saveType'])->name('admin.settings.type.save');
    Route::get('/settings/officials', [AdminController::class, 'officials'])->name('admin.officials');
    Route::post('/settings/officials', [AdminController::class, 'saveOfficial'])->name('admin.officials.save');
    Route::post('/backups', [AdminController::class, 'createBackup'])->name('admin.backups.create');
    Route::get('/backups/latest', [AdminController::class, 'downloadBackup'])->name('admin.backups.download');

    Route::get('/activity', [AdminController::class, 'activity'])->name('activity.index');
  });
});
