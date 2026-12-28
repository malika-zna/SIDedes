<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AdminLog;
use App\Support\AdminUi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Undangan akun baru: dikirim Admin, lalu diaktifkan penerima dengan membuat kata sandi. */
class InvitationController
{
  private const DAYS = 7;

  public function create()
  {
    return view('admin.users.invite', [
      'pendingInvites' => DB::table('invitations')->whereNull('accepted_at')->count(),
      'programs' => DB::table('users')->whereNotNull('prodi')->distinct()->orderBy('prodi')->pluck('prodi'),
    ]);
  }

  public function store(Request $request)
  {
    $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
    $data = $request->validate([
      'name' => 'required|string|max:255',
      'email' => ['required', 'email', 'max:255', 'unique:users,email', Rule::unique('invitations', 'email')->whereNull('accepted_at')],
      'role' => ['required', Rule::in(array_keys(AdminUi::ROLES))],
      'nim' => ['nullable', 'required_if:role,MAHASISWA', 'string', 'max:48', 'unique:users,nim'],
      'prodi' => ['nullable', 'required_if:role,MAHASISWA', 'string', 'max:150'],
    ], [
      'required' => 'Kolom ini wajib diisi.', 'required_if' => 'Kolom ini wajib diisi untuk mahasiswa.', 'email' => 'Alamat email tidak sesuai.',
      'email.unique' => 'Email ini sudah punya akun atau undangan.', 'nim.unique' => 'NIM ini sudah punya akun.', 'max' => 'Isian terlalu panjang.',
    ]);
    if ($data['role'] !== 'MAHASISWA') {
      $data['nim'] = $data['prodi'] = null;
    }

    $token = Str::random(48);
    $id = DB::transaction(function () use ($request, $data, $token) {
      DB::table('invitations')->where('email', $data['email'])->whereNotNull('accepted_at')->delete();
      $id = DB::table('invitations')->insertGetId($data + $this->fresh($token) + ['invited_by' => $request->user()->id, 'created_at' => now()]);
      $this->log($request, 'Undangan pengguna dikirim', $id, (object) $data);

      return $id;
    });

    return $this->send($id, $token);
  }

  public function resend(Request $request, int $id)
  {
    $invitation = DB::table('invitations')->where('id', $id)->whereNull('accepted_at')->first();
    abort_unless($invitation, 404, 'Undangan tidak ditemukan atau sudah diterima.');
    $token = Str::random(48);
    DB::table('invitations')->where('id', $id)->update($this->fresh($token)); // tautan lama otomatis tidak berlaku
    $this->log($request, 'Undangan dikirim ulang', $id, $invitation);

    return $this->send($id, $token);
  }

  public function show(string $token)
  {
    $invitation = $this->valid($token);

    return response()->view('auth.activate', compact('invitation', 'token'), $invitation ? 200 : 404)->header('Cache-Control', 'no-store');
  }

  public function accept(Request $request, string $token)
  {
    $request->validate(['password' => 'required|string|min:12|max:72|confirmed'], [
      'password.required' => 'Buat kata sandi terlebih dahulu.', 'password.min' => 'Kata sandi minimal 12 karakter.',
      'password.max' => 'Kata sandi terlalu panjang.', 'password.confirmed' => 'Ulangi kata sandi yang sama di kedua kolom.',
    ]);

    $done = DB::transaction(function () use ($request, $token) {
      $invitation = $this->valid($token, lock: true);
      if (!$invitation || User::where('email', $invitation->email)->exists()) {
        return false;
      }
      User::create([
        'name' => $invitation->name, 'email' => $invitation->email, 'role' => $invitation->role,
        'nim' => $invitation->nim, 'prodi' => $invitation->prodi, 'password' => Hash::make($request->input('password')),
      ]);
      DB::table('invitations')->where('id', $invitation->id)->update(['accepted_at' => now(), 'updated_at' => now()]);

      return true;
    });

    return $done
      ? redirect()->route('login')->with('notice', 'Akun Anda sudah aktif. Silakan masuk.')
      : redirect()->route('invitations.show', $token);
  }

  private function fresh(string $token): array
  {
    return ['token_hash' => hash('sha256', $token), 'sent_at' => now(), 'expires_at' => now()->addDays(self::DAYS), 'updated_at' => now()];
  }

  private function valid(string $token, bool $lock = false): ?object
  {
    return DB::table('invitations')->where('token_hash', hash('sha256', $token))->whereNull('accepted_at')->where('expires_at', '>', now())
      ->when($lock, fn($q) => $q->lockForUpdate())->first();
  }

  private function log(Request $request, string $title, int $id, object $data): void
  {
    AdminLog::write($request->user(), 'invite', $title, $data->name, ['subject_detail' => $data->email, 'after' => $data->role, 'ref_id' => $id]);
  }

  /** Mengirim email. Jika server email belum diatur, tautan ditampilkan ke Admin untuk dikirim sendiri. */
  private function send(int $id, string $token)
  {
    $invitation = DB::table('invitations')->where('id', $id)->first();
    $link = route('invitations.show', $token);
    $emailed = !in_array(config('mail.default'), ['log', 'array', null], true);
    if ($emailed) {
      try {
        Mail::send('mail.invitation', ['invitation' => $invitation, 'link' => $link], fn($message) => $message
          ->to($invitation->email, $invitation->name)->subject('Undangan akun SIDedes'));
      } catch (\Throwable $error) {
        report($error);
        $emailed = false;
      }
    }

    return redirect()->route('admin.users', ['tab' => 'undangan'])->with('invited', [
      'email' => $invitation->email, 'role' => $invitation->role, 'emailed' => $emailed, 'link' => $emailed ? null : $link,
    ]);
  }
}
