<?php

namespace App\Support;

/** Nama, warna, dan penjelasan setiap peran untuk halaman Admin. */
final class AdminUi
{
  /** peran => [label, warna lencana, ikon, tugas singkat, akses, kalimat setelah peran berubah, akses yang dicabut] */
  public const ROLES = [
    'BAAK' => ['BAAK', 'soft', 'doc-green-16', 'Kelola pengajuan dan penerbitan surat akademik', 'Meninjau pengajuan mahasiswa, meminta revisi, dan menerbitkan surat akademik', 'mengelola surat akademik', 'meninjau pengajuan atau menerbitkan surat akademik'],
    'HRD' => ['HRD', 'blue', 'users-green-16', 'Kelola permohonan dan penerbitan surat kepegawaian', 'Meninjau permohonan pegawai, meminta revisi, dan menerbitkan surat kepegawaian', 'mengelola surat kepegawaian', 'meninjau permohonan atau menerbitkan surat kepegawaian'],
    'MAHASISWA' => ['Mahasiswa', 'soft', 'account-green-16', 'Ajukan surat dan unduh surat milik sendiri', 'Mengajukan surat akademik dan mengunduh surat milik sendiri', 'mengajukan dan mengunduh surat sendiri', 'mengajukan surat akademik'],
    'ADMIN' => ['Admin', 'green', 'shield-green-16', 'Kelola pengguna, peran, dan konfigurasi surat', 'Mengelola pengguna, peran, konfigurasi surat, dan log aktivitas', 'mengelola pengguna dan konfigurasi', 'mengelola pengguna, peran, atau konfigurasi surat'],
  ];

  /** kemampuan => peran yang diizinkan. Ini rangkuman aturan di controller, bukan pengaturan yang bisa diubah. */
  public const ABILITIES = [
    'Proses surat akademik' => 'BAAK',
    'Proses surat kepegawaian' => 'HRD',
    'Ajukan dan unduh surat pribadi' => 'MAHASISWA',
    'Kelola pengguna dan penugasan peran' => 'ADMIN',
    'Kelola konfigurasi dan lihat log aktivitas' => 'ADMIN',
  ];

  public static function label(?string $role): string
  {
    return self::ROLES[$role][0] ?? (string) $role;
  }

  public static function tone(?string $role): string
  {
    return self::ROLES[$role][1] ?? 'soft';
  }

  /** @return array<string, string> */
  public static function roles(): array
  {
    return array_map(fn($role) => $role[0], self::ROLES);
  }

  public static function userId(int $id): string
  {
    return sprintf('USR-%04d', $id);
  }

  /** Keterangan singkat di bawah nama pengguna. */
  public static function about(object $user): string
  {
    return $user->role === 'MAHASISWA'
      ? implode(', ', array_filter([$user->nim ?? null, $user->prodi ?? null])) ?: 'Mahasiswa'
      : 'Petugas ' . self::label($user->role);
  }
}
