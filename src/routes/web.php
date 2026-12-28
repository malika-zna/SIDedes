<?php

use App\Http\Controllers\LetterController;
use App\Http\Middleware\AuthenticatedPortal;
use App\Support\BaakSampleData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    $categories = [
      'AK' => ['name' => 'Surat Aktif Kuliah'],
      'PP' => ['name' => 'Surat Pengantar Ijin Penelitian'],
      'SA' => ['name' => 'Surat Keterangan Alumni'],
    ];

    $recentLetters = collect([
      (object) ['id' => '01941234-5678-7000-8000-000000000001', 'category' => 'AK', 'type' => 'AK', 'title' => 'Surat Aktif Kuliah', 'number' => 'AKD-2026-048', 'applicant_name' => 'Nadia Putri', 'purpose' => 'Beasiswa', 'recipient' => 'Panitia Seleksi Beasiswa', 'detail' => 'Persyaratan administrasi pendaftaran beasiswa.', 'status' => 'Menunggu', 'created_at' => now()],
      (object) ['id' => '01941234-5678-7000-8000-000000000002', 'category' => 'PP', 'type' => 'PP', 'title' => 'Surat Pengantar Ijin Penelitian', 'number' => 'AKD-2026-042', 'applicant_name' => 'Rizky Mahendra', 'purpose' => 'Praktik Klinik', 'recipient' => 'RSUD Saiful Anwar', 'detail' => 'Praktik Klinik Keperawatan', 'status' => 'Diverifikasi', 'created_at' => now()->subDay()],
      (object) ['id' => '01941234-5678-7000-8000-000000000003', 'category' => 'IP', 'type' => 'IP', 'title' => 'Surat Aktif Kuliah', 'number' => 'AKD-2026-036', 'applicant_name' => 'Intan Aprilia', 'purpose' => 'Beasiswa', 'recipient' => 'Panitia Seleksi Beasiswa', 'detail' => 'Persyaratan administrasi pendaftaran beasiswa.', 'note' => 'Tambahkan nama program beasiswa dan batas pengumpulan pada kolom Keterangan tambahan, lalu kirim ulang pengajuan.', 'status' => 'Perlu revisi', 'created_at' => now()->subDays(5)],
      (object) ['id' => '01941234-5678-7000-8000-000000000004', 'category' => 'AK', 'type' => 'AK', 'title' => 'Surat Aktif Kuliah', 'number' => 'AKD-2026-029', 'applicant_name' => 'Bayu Nugroho', 'purpose' => 'Beasiswa', 'recipient' => 'Panitia Seleksi Beasiswa', 'detail' => 'Persyaratan administrasi pendaftaran beasiswa.', 'status' => 'Terbit', 'created_at' => now()->subDays(11)],
    ]);

    $findLetter = fn(string $id) => $recentLetters->firstWhere('id', $id) ?? $recentLetters->first();

    $isBaak = fn(Request $r) => $getPreviewUser($r)->role === 'BAAK';

    // Data contoh khusus halaman BAAK
    $baakPage = fn(Request $r, string $view, array $data = []) => view($view, $data + [
      'previewUser' => $getPreviewUser($r),
      'stats' => BaakSampleData::stats(),
    ]);
    $baakLetterPage = fn(string $view) => fn(Request $r, string $id) => $baakPage($r, $view, [
      'letter' => BaakSampleData::find($id) ?? BaakSampleData::queue($r->boolean('resubmitted'))->first(),
    ]);

    Route::get('/dashboard', fn(Request $r) => $isBaak($r)
      ? $baakPage($r, 'baak.dashboard', [
        'recentLetters' => BaakSampleData::recent(),
        'categoryTotals' => BaakSampleData::categoryTotals(),
      ])
      : view('shared.dashboard', [
        'previewUser' => $getPreviewUser($r),
        'recentLetters' => $recentLetters,
        'categories' => $categories,
      ]));

    Route::get('/templates', fn(Request $r) => $baakPage($r, 'baak.templates', ['templates' => BaakSampleData::templates()]));
    Route::get('/archive', fn(Request $r) => $baakPage($r, 'baak.archive', ['letters' => BaakSampleData::archive()]));
    Route::get('/help', fn(Request $r) => $baakPage($r, 'baak.help'));

    // 1. Daftar Surat (Otomatis pilih folder mahasiswa atau baak sesuai role)
    Route::get('/letters', function (Request $r) use ($getPreviewUser, $recentLetters, $categories, $isBaak, $baakPage) {
      if ($isBaak($r)) {
        return $baakPage($r, 'baak.letters.index', [
          'letters' => $r->query('status') === 'Terbit'
            ? BaakSampleData::issued()
            : BaakSampleData::queue($r->query('sub') === 'resubmitted' || $r->boolean('resubmitted')),
        ]);
      }

      $user = $getPreviewUser($r);
      $folder = strtolower($user->role); // 'mahasiswa' atau 'baak'

      return view("{$folder}.letters.index", [
        'previewUser' => $user,
        'letters' => $recentLetters,
        'categories' => $categories,
      ]);
    });

    // 2. Halaman Khusus Mahasiswa (Arahkan ke mahasiswa.letters.*)
    Route::get('/letters/create', function (Request $r) use ($getPreviewUser) {
      $user = $getPreviewUser($r);
      $prodi = (string) ($user->prodi ?? 'S1 Keperawatan');

      $officials = \Illuminate\Support\Facades\Schema::hasTable('officials')
        ? \Illuminate\Support\Facades\DB::table('officials')->where('is_active', true)->orderByDesc('id')->get()
        : collect();

      $waket3 = $officials->firstWhere('role_key', 'WAKET_3');
      $kaprodi = $officials->first(fn($o) => ($o->role_key ?? null) === 'KAPRODI' && ($o->prodi ?? null) === $prodi)
        ?? $officials->firstWhere('role_key', 'KAPRODI');

      $activeAcademicYear = \Illuminate\Support\Facades\Schema::hasTable('academic_years')
        ? \Illuminate\Support\Facades\DB::table('academic_years')->orderByDesc('is_active')->orderByDesc('id')->first()
        : null;

      return view('mahasiswa.letters.create', [
        'previewUser' => $user,
        'officials' => $officials,
        'waket3' => $waket3,
        'kaprodi' => $kaprodi,
        'activeAcademicYear' => $activeAcademicYear,
      ]);
    });

    Route::get('/letters/{id}/confirmation', fn(Request $r, string $id) => view('mahasiswa.letters.confirmation', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    Route::get('/letters/{id}', fn(Request $r, string $id) => view('mahasiswa.letters.show', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    Route::get('/letters/{id}/edit', fn(Request $r, string $id) => view('mahasiswa.letters.edit', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    Route::get('/letters/{id}/resubmit-confirmation', fn(Request $r, string $id) => view('mahasiswa.letters.resubmit-confirmation', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    Route::get('/letters/{id}/preview', fn(Request $r, string $id) => view('mahasiswa.letters.preview', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    Route::get('/activity', fn(Request $r) => view('sidedes.activity', [
      'previewUser' => $getPreviewUser($r),
      'activities' => collect(),
    ]));

    Route::get('/letters/{id}/verify', $baakLetterPage('baak.letters.verify'));
    Route::get('/letters/{id}/request-revision', $baakLetterPage('baak.letters.revision'));
    Route::get('/letters/{id}/template-preview', $baakLetterPage('baak.letters.template-preview'));
    Route::get('/letters/{id}/publish-confirm', $baakLetterPage('baak.letters.publish-confirm'));
    Route::get('/letters/{id}/published', $baakLetterPage('baak.letters.published'));

    // --- RUTE PREVIEW KHUSUS ROLE HRD ---
    Route::get('/letters/{id}/hrd-review', function (Request $r, string $id) use ($getPreviewUser, $findLetter) {
      $letter = clone $findLetter($id);
      if ($r->boolean('resubmitted')) {
        $letter->is_resubmitted = true;
        $letter->recipient = 'Bank Arunika (contoh)';
        $letter->note = 'Isi kolom Ditujukan kepada dengan nama lengkap bank penerima, lalu kirim ulang permohonan.';
      }
      return view('hrd.letters.review', [
        'previewUser' => $getPreviewUser($r),
        'letter' => $letter,
      ]);
    });

    Route::get('/letters/{id}/hrd-request-revision', fn(Request $r, string $id) => view('hrd.letters.revision', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    Route::get('/letters/{id}/hrd-template-preview', fn(Request $r, string $id) => view('hrd.letters.template-preview', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    Route::get('/letters/{id}/hrd-publish-confirm', fn(Request $r, string $id) => view('hrd.letters.publish-confirm', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    Route::get('/letters/{id}/hrd-published', fn(Request $r, string $id) => view('hrd.letters.published', [
      'previewUser' => $getPreviewUser($r),
      'letter' => $findLetter($id),
    ]));

    // --- RUTE PREVIEW KHUSUS ROLE ADMIN ---
    Route::prefix('admin')->group(function () use ($getPreviewUser) {
      // Pengguna (Tab Aktif & Tab Undangan Tertunda)
      Route::get('/users', fn(Request $r) => view('admin.users.index', [
        'previewUser' => $getPreviewUser($r),
      ]));
      Route::get('/users/invite', fn(Request $r) => view('admin.users.invite', [
        'previewUser' => $getPreviewUser($r),
      ]));

      // Peran & Akses
      Route::get('/roles', fn(Request $r) => view('admin.roles.index', [
        'previewUser' => $getPreviewUser($r),
      ]));
      Route::get('/roles/{id}/edit', fn(Request $r, string $id) => view('admin.roles.edit', [
        'previewUser' => $getPreviewUser($r),
        'targetId' => $id,
      ]));
      Route::get('/roles/{id}/confirm', fn(Request $r, string $id) => view('admin.roles.confirm', [
        'previewUser' => $getPreviewUser($r),
        'targetId' => $id,
      ]));
      Route::get('/roles/{id}/updated', fn(Request $r, string $id) => view('admin.roles.updated', [
        'previewUser' => $getPreviewUser($r),
        'targetId' => $id,
      ]));

      // Log Aktivitas
      Route::get('/activity', fn(Request $r) => view('admin.activity.index', [
        'previewUser' => $getPreviewUser($r),
      ]));
    });
  });
}

// Validasi surat publik (mendukung QR link /validate/{token} dan form cek manual)
Route::get('/validate', [LetterController::class, 'validatePage'])
  ->name('letters.validate.form')
  ->middleware('throttle:30,1');

Route::get('/validate/{token}', [LetterController::class, 'validateToken'])
  ->where('token', '[A-Za-z0-9]{48}')
  ->name('letters.validate')
  ->middleware('throttle:30,1');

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

    if (!Auth::attempt($credentials)) {
      return back()
        ->withInput($request->only('email'))
        ->withErrors(['email' => 'Email atau kata sandi salah.']);
    }

    $request->session()->regenerate();

    return redirect()->intended(route('dashboard'));
  })->middleware('throttle:8,1')->name('login.submit');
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
  Route::post('/letters/{id}/review', [LetterController::class, 'review'])->whereUuid('id')->name('letters.review');
  Route::get('/letters/{id}/preview', [LetterController::class, 'previewPdf'])->whereUuid('id')->name('letters.preview');
  Route::get('/letters/{id}/pdf', [LetterController::class, 'pdf'])->whereUuid('id')->name('letters.pdf');

  Route::get('/activity', [LetterController::class, 'activity'])->name('activity.index');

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

  // 7. Template Surat, Arsip Akademik & Pusat Bantuan
  Route::get('/templates', [LetterController::class, 'baakTemplates'])->name('baak.templates');
  Route::get('/archive', [LetterController::class, 'baakArchive'])->name('baak.archive');
  Route::get('/help', [LetterController::class, 'baakHelp'])->name('baak.help');

  // --- RUTE KHUSUS ROLE HRD (Taruh di dalam AuthenticatedPortal) ---
  Route::get('/letters/{id}/hrd-review', [LetterController::class, 'hrdReviewDetail'])
    ->whereUuid('id')->name('hrd.letters.review');

  Route::get('/letters/{id}/hrd-request-revision', [LetterController::class, 'hrdRevisionForm'])
    ->whereUuid('id')->name('hrd.letters.revision-form');
  Route::post('/letters/{id}/hrd-request-revision', [LetterController::class, 'hrdStoreRevision'])
    ->whereUuid('id')->name('hrd.letters.request-revision');

  Route::get('/letters/{id}/hrd-template-preview', [LetterController::class, 'hrdTemplatePreview'])
    ->whereUuid('id')->name('hrd.letters.template-preview');

  Route::get('/letters/{id}/hrd-publish-confirm', [LetterController::class, 'hrdPublishConfirm'])
    ->whereUuid('id')->name('hrd.letters.publish-confirm');
  Route::post('/letters/{id}/hrd-publish', [LetterController::class, 'hrdPublish'])
    ->whereUuid('id')->name('hrd.letters.publish');

  Route::get('/letters/{id}/hrd-published', [LetterController::class, 'hrdPublishedSummary'])
    ->whereUuid('id')->name('hrd.letters.published');

});
