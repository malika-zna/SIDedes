<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** Data contoh mahasiswa dan HRD. Dipakai rute /preview dan ContohSuratSeeder. */
final class PortalSampleData
{
  private const STUDENT = [
    'student_nim' => '23104027', 'prodi' => 'S1 Keperawatan', 'department' => 'Keperawatan', 'class_name' => '7A', 'semester' => '7',
    'gender' => 'Perempuan', 'ttl' => 'Malang, 17 Agustus 2004', 'active_date' => '2026-08-24', 'academic_year' => '2026/2027',
    'waket3_name' => 'Ns. Hendra Wijaya, M.Kep.', 'waket3_nidn' => '0715048201',
    'kaprodi_name' => 'Dr. Ratna Kusuma, S.Kep., Ns., M.Kep.', 'kaprodi_nim' => '0720097902',
  ];

  /** [jenis, nama, keperluan, ditujukan kepada, keterangan, status, hari lalu, tanda tangan, sudah diambil, isian khusus, catatan revisi] */
  public static function rows(string $book): array
  {
    return $book === 'HRD' ? [
      ['SKK', 'Lina Hartati', 'Administrasi perbankan', null, 'Persyaratan pengajuan kredit', 'Menunggu Verifikasi', 0, null, false, ['employee_id' => 'PGW-0147', 'unit' => 'Administrasi umum', 'position' => 'Staf administrasi'], null],
      ['ST', 'Taufik Hidayat', 'Pembimbing klinik di RSUD Bangil', 'Direktur RSUD Bangil', 'Bersama Maya Lestari, 4 Januari 2027', 'Menunggu Verifikasi', 0, null, false, ['employee_id' => 'PGW-0062', 'unit' => 'Prodi S1 Keperawatan', 'position' => 'Dosen'], null],
      ['ST', 'Arif Setiawan', 'Presentasi promosi ke SMA', 'Kepala SMA mitra', 'Pelaksanaan 6 Januari 2027', 'Diproses', 1, null, false, ['employee_id' => 'PGW-0118', 'unit' => 'Promosi', 'position' => 'Staf promosi'], null],
      ['SKK', 'Yuni Astuti', 'Pengajuan visa', null, 'Pendamping kegiatan luar negeri', 'Perlu revisi', 2, null, false, ['employee_id' => 'PGW-0093', 'unit' => 'Prodi S1 Keperawatan', 'position' => 'Dosen'], 'Isi kolom Ditujukan kepada dengan nama kedutaan tujuan'],
      ['ST', 'Eko Santoso', 'Penyuluhan kesehatan di kelurahan', 'Lurah Polowijen', 'Pelaksanaan 28 Desember 2026', 'Terbit', 5, 'Elektronik', false, ['employee_id' => 'PGW-0045', 'unit' => 'LPPM', 'position' => 'Dosen'], null],
      ['SK', 'Hendra Wijaya', 'Penetapan panitia pengabdian masyarakat', null, 'Berlaku selama semester ganjil 2026/2027', 'Terbit', 7, 'Basah', false, ['employee_id' => 'PGW-0027', 'unit' => 'Pimpinan', 'position' => 'Ketua panitia'], null],
    ] : [
      ['AK', 'Nadia Putri', 'Beasiswa', 'Panitia Seleksi Beasiswa', 'Persyaratan administrasi pendaftaran beasiswa', 'Menunggu Verifikasi', 0, null, false, [], null],
      ['PP', 'Rizky Mahendra', 'Penelitian skripsi', 'Direktur RS Panti Nirmala Malang', 'Hubungan kualitas tidur dan tekanan darah', 'Menunggu Verifikasi', 0, null, false, ['execution_month' => 'Januari 2027'], null],
      ['PP', 'Aulia Safitri', 'Studi pendahuluan', 'Kepala Puskesmas Polowijen', '-', 'Diproses', 1, null, false, ['execution_month' => 'Januari 2027'], null],
      ['AKT', 'Intan Aprilia', 'Tunjangan anak PNS', 'Dinas Pendidikan Kota Malang', '-', 'Perlu revisi', 2, null, false, ['parent_name' => 'Agus Prasetyo', 'parent_nip' => '197508172000031002', 'parent_rank' => 'III/c', 'parent_institution' => 'Dinas Pendidikan'], 'Tulis nama instansi orang tua secara lengkap, termasuk kota'],
      ['AK', 'Bagas Setiawan', 'BPJS Kesehatan', 'BPJS Kesehatan Cabang Malang', '-', 'Terbit', 6, 'Elektronik', false, [], null],
      ['PP', 'Bayu Nugroho', 'Studi pendahuluan', 'Lurah Polowijen', '-', 'Terbit', 9, 'Basah', true, ['execution_month' => 'Desember 2026', 'copies' => 'Ketua RW 01 Kelurahan Polowijen'], null],
      ['AKT', 'Nadia Putri', 'Tunjangan anak PNS', 'Dinas Kesehatan Kota Malang', '-', 'Terbit', 12, 'Basah', false, ['parent_name' => 'Budi Santosa', 'parent_nip' => '197001011995031001', 'parent_rank' => 'III/d', 'parent_institution' => 'Dinas Kesehatan Kota Malang'], null],
    ];
  }

  public static function id(string $book, int $index): string
  {
    return sprintf('01941234-5678-7000-%d000-%012d', $book === 'HRD' ? 9 : 8, 500 + $index);
  }

  public static function details(string $book, string $name, array $extra): array
  {
    return $book === 'HRD' ? $extra : ['student_name' => $name] + $extra + self::STUDENT;
  }

  /** Bentuk siap tampil untuk /preview. Semua pengajuan mahasiswa dianggap milik satu akun contoh. */
  public static function letters(string $book): Collection
  {
    return collect(self::rows($book))->map(function (array $row, int $index) use ($book) {
      [$category, $name, $purpose, $recipient, $detail, $status, $days, $signature, $picked, $extra, $note] = $row;
      $name = $book === 'AKD' ? 'Nadia Putri' : $name;
      $created = now()->subDays($days);
      $issued = $status === 'Terbit' ? $created->copy()->addDay() : null;
      $number = count(self::rows($book)) - $index;

      return (object) [
        'id' => self::id($book, $index), 'ref' => sprintf('%s-%d-%03d', $book, $created->year, $number), 'owner_id' => 0,
        'category' => $category, 'title' => LetterTemplate::title($category), 'applicant_name' => $name, 'subject' => $book === 'HRD' ? $name : null,
        'purpose' => $purpose, 'recipient' => $recipient, 'detail' => $detail, 'status' => $status, 'note' => $note,
        'details_data' => self::details($book, $name, $extra), 'created_at' => $created, 'issued_at' => $issued, 'signature' => $signature,
        'number' => $issued ? LetterTemplate::number($category, $number, $issued->copy()->timezone('Asia/Jakarta')) : null,
        'picked_up_at' => $picked ? $issued : null, 'is_resubmitted' => false,
        'delivery' => $signature === 'Basah' ? ($picked ? 'Diambil ' . BaakUi::date($issued) : 'Menunggu diambil') : 'Siap diunduh',
      ];
    });
  }

  public static function stats(Collection $letters): array
  {
    $count = fn(string $status) => $letters->where('status', $status)->count();

    return [
      'total' => $letters->count(), 'pending' => $count('Menunggu Verifikasi'), 'revision' => $count('Perlu revisi'),
      'processing' => $count('Diproses'), 'issued' => $count('Terbit'),
    ];
  }
}
