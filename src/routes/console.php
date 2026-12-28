<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('sidedes:user {role} {email} {name} {--nim=} {--prodi=}', function () {
    $role = Str::upper($this->argument('role'));
    $email = Str::lower($this->argument('email'));
    $validator = Validator::make([
        'role' => $role, 'email' => $email, 'name' => $this->argument('name'),
        'nim' => $this->option('nim'), 'prodi' => $this->option('prodi'),
    ], [
        'role' => 'required|in:MAHASISWA,BAAK,HRD,ADMIN',
        'email' => 'required|email|max:255|unique:users,email',
        'name' => 'required|string|max:255',
        'nim' => 'nullable|required_if:role,MAHASISWA|string|max:48|unique:users,nim',
        'prodi' => 'nullable|required_if:role,MAHASISWA|string|max:255',
    ]);
    if ($validator->fails()) {
        $this->error($validator->errors()->first());
        return 1;
    }
    $password = $this->secret('Kata sandi (minimum 12 karakter)');
    if (!is_string($password) || mb_strlen($password) < 12 || strlen($password) > 72) {
        $this->error('Kata sandi harus 12 karakter atau lebih dan maksimal 72 byte.');
        return 1;
    }
    DB::table('users')->insert($validator->validated() + [
        'password' => Hash::make($password), 'created_at' => now(), 'updated_at' => now(),
    ]);
    $this->info('Akun dibuat.');
    return 0;
})->purpose('Buat akun SIDedes dari konsol server');

Artisan::command('sidedes:backup', function () {
    $this->info('Cadangan dibuat: ' . (App\Support\Backup::run() ?? 'sedang berjalan di proses lain'));
})->purpose('Buat cadangan database di storage/app/backups');

Artisan::command('sidedes:restore {file}', function () {
    if (!$this->confirm('Seluruh data sekarang akan diganti dengan isi cadangan. Lanjutkan?')) {
        return 1;
    }
    App\Support\Backup::restore($this->argument('file'));
    $this->info('Data sudah dipulihkan.');
    return 0;
})->purpose('Pulihkan database dari berkas di storage/app/backups');
