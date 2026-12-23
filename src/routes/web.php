<?php

use App\Http\Controllers\LetterController;
use App\Http\Middleware\AuthenticatedPortal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

if (app()->environment('local')) {
    Route::get('/preview-dashboard', function () {
        $previewUser = (object) [
            'id' => 1,
            'name' => 'Nabila Putri Rahma',
            'role' => 'MAHASISWA',
            'nim' => '230101045',
            'prodi' => 'S1 Keperawatan',
        ];
        

        return view('sidedes.dashboard', [
            'previewUser' => $previewUser,
            'types' => [
                'AK' => ['Surat Aktif Kuliah', 'Instansi tujuan', ''],
                'PP' => ['Surat Pengantar Penelitian', 'Judul dan lokasi penelitian', ''],
                'IP' => ['Surat Izin Praktik', 'Lokasi dan periode praktik', ''],
            ],
            'stats' => ['total' => 4, 'pending' => 1, 'processing' => 1, 'issued' => 2],
            'pendingCount' => 1,
            'recentLetters' => collect(),
            'categories' => [
                'AK' => ['name' => 'Surat Aktif Kuliah'],
                'PP' => ['name' => 'Surat Pengantar Penelitian'],
                'IP' => ['name' => 'Surat Izin Praktik'],
            ],
        ]);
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
    Route::get('/login', fn () => view('auth.login'))->name('login');

    Route::post('/login', function (Request $request) {
        $data = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:72',
        ]);

        $credentials = [
            'email' => Str::lower($data['email']),
            'password' => $data['password'],
        ];

        if (! Auth::attempt($credentials)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi salah.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    })->middleware('throttle:8,1')->name('login.submit');
});

// Portal terautentikasi (Blade)
Route::middleware(AuthenticatedPortal::class)->group(function () {
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    Route::get('/', [LetterController::class, 'dashboard'])->name('dashboard');
    Route::get('/letters', [LetterController::class, 'index'])->name('letters.index');
    Route::post('/letters', [LetterController::class, 'create'])->name('letters.store');
    Route::get('/letters/{id}', [LetterController::class, 'show'])->whereUuid('id')->name('letters.show');
    Route::patch('/letters/{id}', [LetterController::class, 'update'])->whereUuid('id')->name('letters.update');
    Route::post('/letters/{id}/review', [LetterController::class, 'review'])->whereUuid('id')->name('letters.review');
    Route::get('/letters/{id}/pdf', [LetterController::class, 'pdf'])->whereUuid('id')->name('letters.pdf');
    Route::get('/activity', [LetterController::class, 'activity'])->name('activity.index');
});

// use App\Http\Controllers\LetterController;
// use App\Http\Middleware\AuthenticatedPortal;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Str;

// Route::get('/', function () {
//     $file = public_path('portal.html');
//     abort_unless(is_file($file), 503, 'Frontend belum dipasang. Lihat server/README.md.');
//     return response()->file($file, ['Cache-Control' => 'no-cache']);
// });

// Route::prefix('api')->group(function () {
//     Route::get('session', fn (Request $request) => response()->json([
//         'user' => $request->user()?->only(['id','name','role','nim','prodi']),
//         'csrf' => csrf_token(),
//     ])->header('Cache-Control', 'no-store'));
//     Route::post('login', function (Request $request) {
//         $data = $request->validate(['email'=>'required|email|max:255', 'password'=>'required|string|max:72']);
//         $data['email'] = Str::lower($data['email']);
//         abort_if(strlen($data['password']) > 72 || !Auth::attempt($data), 422, 'Email atau kata sandi salah.');
//         $request->session()->regenerate();
//         return response()->json([
//             'user' => $request->user()->only(['id','name','role','nim','prodi']), 'csrf' => csrf_token(),
//         ])->header('Cache-Control', 'no-store');
//     })->middleware('throttle:8,1');
//     Route::get('validate/{token}', [LetterController::class, 'validateToken'])
//         ->where('token', '[A-Za-z0-9]{48}')->middleware('throttle:30,1');
//     Route::middleware(AuthenticatedPortal::class)->group(function () {
//         Route::post('logout', function (Request $request) {
//             Auth::logout();
//             $request->session()->invalidate();
//             $request->session()->regenerateToken();
//             return response()->json(['ok'=>true]);
//         });
//         Route::get('letters', [LetterController::class,'index']);
//         Route::post('letters', [LetterController::class,'create']);
//         Route::patch('letters/{id}', [LetterController::class,'update'])->whereUuid('id');
//         Route::post('letters/{id}/review', [LetterController::class,'review'])->whereUuid('id');
//         Route::get('letters/{id}/pdf', [LetterController::class,'pdf'])->whereUuid('id');
//         Route::get('activity', [LetterController::class,'activity']);
//     });
// });