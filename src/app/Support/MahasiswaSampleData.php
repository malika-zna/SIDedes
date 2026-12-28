<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Data contoh halaman mahasiswa untuk rute /preview (tanpa login dan tanpa database).
 * Tampilannya mengikuti Figma, jenis surat dan isiannya mengikuti formulir di LetterForm.
 */
final class MahasiswaSampleData
{
  public static function user(): object
  {
    return (object) [
      'id' => 1,
      'name' => 'Nadia Putri',
      'role' => 'MAHASISWA',
      'nim' => '23104027',
      'prodi' => 'S1 Keperawatan',
      'gender' => 'Perempuan',
      'birth_place' => 'Malang',
      'birth_date' => '2005-03-12',
      'nik' => '3500000000000000',
      'address' => 'Jl. Contoh No. 1, Kota Malang',
      'department' => 'Keperawatan',
      'class_name' => '7A',
      'semester' => 7,
      'active_date' => '2026-08-24',
    ];
  }

  public static function stats(): array
  {
    $counts = self::letters()->countBy('status');

    return [
      'total' => $counts->sum(),
      'pending' => $counts['Menunggu Verifikasi'] ?? 0,
      'revision' => $counts['Perlu revisi'] ?? 0,
      'processing' => $counts['Diproses'] ?? 0,
      'issued' => $counts['Terbit'] ?? 0,
    ];
  }

  public static function letters(bool $resubmitted = false): Collection
  {
    $parent = ['parent_name' => 'Budi Santoso', 'parent_nip' => '000000000000000000', 'parent_rank' => 'III/c - Penata', 'parent_institution' => 'Dinas Pendidikan (contoh)'];
    $letters = collect([
      self::make(48, 'AK', 'Beasiswa', 'Menunggu Verifikasi', 23, [], 'Persyaratan administrasi pendaftaran beasiswa'),
      self::make(42, 'PP', 'Penelitian Skripsi / KTI', 'Diproses', 22, ['recipient' => 'Direktur RSUD Saiful Anwar', 'execution_month' => 'Januari – Februari 2027']),
      self::make(36, 'AKT', 'Tunjangan Pegawai / PNS', $resubmitted ? 'Menunggu Verifikasi' : 'Perlu revisi', 18, $parent),
      self::make(29, 'AK', 'Administrasi Kependudukan', 'Terbit', 12, []),
      self::make(17, 'PP', 'Observasi Lapangan', 'Terbit', 4, ['recipient' => 'Kepala Puskesmas Dinoyo', 'execution_month' => 'Desember 2026']),
      self::make(8, 'AKT', 'Tunjangan Orang Tua / Instansi', 'Terbit', 1, $parent),
    ]);
    $letters[2]->note = 'Periksa kembali NIP dan golongan/pangkat orang tua, lalu kirim ulang pengajuan';
    foreach ([[3, 12, 18, 'Semester Ganjil 2026/2027', 'Elektronik'], [4, 7, 11, 'Selama masa penelitian', 'Basah'], [5, 2, 4, 'Semester Ganjil 2026/2027', 'Basah']] as [$index, $day, $sequence, $valid, $signature]) {
      $letters[$index]->valid_for = $valid;
      $letters[$index]->signature = $signature;
      $letters[$index]->issued_at = self::at($day, 11, 30);
      $letters[$index]->number = LetterTemplate::number($letters[$index]->category, $sequence, self::at($day, 11, 30));
    }

    return $letters;
  }

  /** Pengajuan yang baru dikirim dari formulir contoh. */
  public static function submitted(string $category): object
  {
    $codes = array_keys(LetterForm::TYPES);
    $category = in_array($category, $codes, true) ? $category : 'AK';

    return self::make(49 + array_search($category, $codes, true), $category, LetterForm::TYPES[$category]['purposes'][0], 'Menunggu Verifikasi', 23, []);
  }

  public static function find(string $id, bool $resubmitted = false): object
  {
    $letters = self::letters($resubmitted);

    return $letters->concat(array_map(self::submitted(...), array_keys(LetterForm::TYPES)))->firstWhere('id', $id) ?? $letters->first();
  }

  /** Riwayat dengan bentuk yang sama seperti tabel letter_activity. */
  public static function activity(object $letter, bool $resubmitted = false): Collection
  {
    $created = $letter->created_at;
    $events = [['Mengajukan surat', $created]];
    if ($letter->status === 'Diproses') {
      $events[] = ['Menyetujui verifikasi', $created->copy()->setTime(10, 12)];
    }
    if ($letter->status === 'Perlu revisi' || ($resubmitted && $letter->ref === 'AKD-2026-036')) {
      $events[] = ['Meminta revisi surat', $created->copy()->setTime(10, 15)];
    }
    if ($resubmitted && $letter->ref === 'AKD-2026-036') {
      $events[] = ['Mengirim ulang perbaikan surat', $created->copy()->setTime(11, 5)];
    }
    if ($letter->status === 'Terbit') {
      $events[] = ['Menyetujui verifikasi', $letter->issued_at->copy()->setTime(11, 18)];
      $events[] = ['Menerbitkan surat akademik', $letter->issued_at];
    }

    return collect($events)->map(fn(array $event) => (object) ['action' => $event[0], 'created_at' => $event[1]]);
  }

  private static function at(int $day, int $hour, int $minute): Carbon
  {
    return Carbon::create(2026, 12, $day, $hour, $minute, 0, 'Asia/Jakarta');
  }

  private static function make(int $no, string $category, string $purpose, string $status, int $day, array $manual, string $detail = ''): object
  {
    $auto = LetterForm::auto(self::user(), null, null, null);
    $details = [];
    foreach (LetterForm::sections($category, $auto, $manual) as $section) {
      foreach ($section->fields as $field) {
        if (str_starts_with((string) $field->input, 'details')) {
          $details[$field->name] = $field->value;
        }
      }
    }

    return (object) [
      'id' => sprintf('01941234-5678-7000-9000-%012d', $no),
      'ref' => sprintf('AKD-2026-%03d', $no),
      'category' => $category,
      'title' => LetterForm::TYPES[$category]['name'],
      'number' => null,
      'applicant_name' => self::user()->name,
      'status' => $status,
      'purpose' => $purpose,
      'recipient' => $manual['recipient'] ?? null,
      'detail' => $detail,
      'details_data' => $details,
      'note' => null,
      'created_at' => self::at($day, 9, 42),
      'issued_at' => null,
    ];
  }
}
