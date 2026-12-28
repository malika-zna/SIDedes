<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Data contoh halaman Admin untuk rute /preview (tanpa login dan tanpa database). */
final class AdminSampleData
{
  public const ROLE_TOTALS = ['BAAK' => 3, 'HRD' => 3, 'MAHASISWA' => 312, 'ADMIN' => 2];

  public static function users(): Collection
  {
    return collect([
      [108, 'Rafi Akbar', 'HRD'], [102, 'Sari Wulandari', 'BAAK'], [103, 'Dimas Pratama', 'HRD'], [104, 'Nadia Putri', 'MAHASISWA'], [101, 'Ayu Rahmawati', 'ADMIN'],
    ])->map(fn($row) => (object) ['id' => $row[0], 'name' => $row[1], 'email' => self::email($row[1]), 'role' => $row[2], 'nim' => $row[2] === 'MAHASISWA' ? '23104027' : null, 'prodi' => $row[2] === 'MAHASISWA' ? 'S1 Keperawatan' : null]);
  }

  public static function invitations(): Collection
  {
    return collect([['Mira Anggraini', 'BAAK', 23], ['Fahri Utama', 'HRD', 22], ['Dewi Kusuma', 'MAHASISWA', 22], ['Rahma Sari', 'MAHASISWA', 21], ['Yusuf Hakim', 'BAAK', 21]])
      ->map(fn($row, $index) => (object) ['id' => $index + 1, 'name' => $row[0], 'email' => self::email($row[0]), 'role' => $row[1], 'sent_at' => self::at($row[2]), 'expires_at' => now()->addWeek()]);
  }

  public static function logs(): Collection
  {
    return collect([
      ['role', 'Peran pengguna diubah', 'Rafi Akbar', 'USR-0108', 'HRD', 'BAAK', 'Rafi berpindah tugas ke unit akademik', 23],
      ['invite', 'Undangan pengguna dikirim', 'Mira Anggraini', self::email('Mira Anggraini'), null, 'BAAK', null, 23],
      ['template', 'Template surat diperbarui', 'Surat Aktif Kuliah', '2.3/SKT', 'Aktif', 'Aktif', null, 22],
      ['config', 'Nomor surat terlompat', 'Nomor akademik berikutnya', 'Nomor 015 sampai 031 tidak dipakai', '015', '032', null, 22],
    ])->map(fn($row, $index) => (object) [
      'id' => 4 - $index, 'kind' => $row[0], 'title' => $row[1], 'actor' => 'Ayu Rahmawati', 'actor_role' => 'ADMIN', 'subject' => $row[2], 'subject_detail' => $row[3],
      'before' => $row[4], 'after' => $row[5], 'note' => $row[6], 'accepted_at' => null, 'created_at' => self::at($row[7]),
    ]);
  }

  private static function email(string $name): string
  {
    return str_replace(' ', '.', strtolower($name)) . '@example.org';
  }

  private static function at(int $day): Carbon
  {
    return Carbon::create(2026, 12, $day, 9, 30, 0, 'Asia/Jakarta');
  }
}
