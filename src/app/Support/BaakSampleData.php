<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Data contoh halaman BAAK, mengikuti isi desain di Figma.
 * Dipakai rute /preview (tanpa login dan tanpa database). Daftar template juga
 * dipakai di portal karena tabel template belum tersedia.
 */
final class BaakSampleData
{
  private const NAMES = [
    'Galuh Pramesti', 'Wahyu Hidayat', 'Nisa Rahmawati', 'Aditya Nugraha', 'Dewi Lestari', 'Ilham Maulana',
    'Salsa Kirana', 'Reza Pahlevi', 'Mega Utami', 'Yusuf Hakim', 'Tiara Anjani', 'Hendra Gunawan',
  ];

  private const ROMAN = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

  private const CODES = [
    'Surat Aktif Kuliah' => '2.3/SKT',
    'Surat Izin Penelitian' => '2.1/AKD',
    'Surat Pengantar Praktik' => '2.1/AKD',
    'Surat Keterangan Lulus' => '2.3/SKT',
    'Surat Keterangan Alumni' => '5/KMH',
    'Surat Aktif Kuliah (Tunjangan)' => '2.3/KMH',
  ];

  public static function today(): Carbon
  {
    return Carbon::create(2026, 12, 23, 12, 0, 0, 'Asia/Jakarta');
  }

  public static function stats(): array
  {
    return ['total' => 48, 'pending' => 12, 'revision' => 5, 'processing' => 0, 'issued' => 31];
  }

  public static function categoryTotals(): array
  {
    return ['Surat Aktif Kuliah' => 22, 'Surat Pengantar Praktik' => 14, 'Surat Rekomendasi' => 7, 'Jenis lainnya' => 5];
  }

  /** Pengajuan yang belum terbit: 12 menunggu, 5 perlu revisi, 3 diverifikasi. */
  public static function queue(bool $resubmitted = false): Collection
  {
    $rows = [
      [48, 'Surat Aktif Kuliah', 'Nadia Putri', 23, 'Menunggu'],
      [47, 'Surat Pengantar Praktik', 'Rizky Mahendra', 23, 'Menunggu'],
      [46, 'Surat Aktif Kuliah', 'Aulia Safitri', 23, 'Menunggu'],
      [45, 'Surat Rekomendasi', 'Bagas Setiawan', 23, 'Menunggu'],
      [44, 'Surat Aktif Kuliah', 'Putri Azzahra', 22, 'Menunggu'],
      [43, 'Surat Keterangan Lulus', 'Fikri Ramadhan', 22, 'Menunggu'],
      [42, 'Surat Rekomendasi', 'Intan Aprilia', 22, 'Perlu revisi'],
      [41, 'Surat Aktif Kuliah', 'Galuh Pramesti', 22, 'Menunggu'],
      [40, 'Surat Pengantar Praktik', 'Wahyu Hidayat', 22, 'Menunggu'],
      [39, 'Surat Izin Penelitian', 'Nisa Rahmawati', 21, 'Menunggu'],
      [38, 'Surat Aktif Kuliah', 'Aditya Nugraha', 21, 'Menunggu'],
      [37, 'Surat Aktif Kuliah', 'Dewi Lestari', 21, 'Perlu revisi'],
      [36, 'Surat Pengantar Praktik', 'Ilham Maulana', 21, 'Menunggu'],
      [35, 'Surat Rekomendasi', 'Salsa Kirana', 20, 'Menunggu'],
      [34, 'Surat Aktif Kuliah', 'Reza Pahlevi', 20, 'Perlu revisi'],
      [33, 'Surat Pengantar Praktik', 'Mega Utami', 20, 'Diverifikasi'],
      [32, 'Surat Aktif Kuliah', 'Yusuf Hakim', 19, 'Perlu revisi'],
      [31, 'Surat Izin Penelitian', 'Tiara Anjani', 19, 'Diverifikasi'],
      [30, 'Surat Aktif Kuliah', 'Hendra Gunawan', 18, 'Perlu revisi'],
      [29, 'Surat Aktif Kuliah', 'Laras Ayu', 18, 'Diverifikasi'],
    ];

    return collect($rows)->map(function (array $row) use ($resubmitted) {
      [$no, $title, $name, $day, $status] = $row;
      $letter = self::make(1000 + $no, $title, $name, $status, Carbon::create(2026, 12, $day, 9, 42, 0, 'Asia/Jakarta'));
      $letter->ref = sprintf('AKD-2026-%03d', $no);
      if ($no === 48) {
        $letter->warning = 'Nama program beasiswa dan batas pengumpulan belum dicantumkan';
        if ($resubmitted) {
          $letter->warning = null;
          $letter->is_resubmitted = true;
          $letter->resubmitted_at = Carbon::create(2026, 12, 23, 11, 5, 0, 'Asia/Jakarta');
          $letter->previous_detail = $letter->detail;
          $letter->previous_warning = 'Belum mencantumkan nama program dan batas pengumpulan';
          $letter->detail .= "\nProgram beasiswa: Beasiswa Prestasi Kendedes 2027\nBatas pengumpulan: 30 Desember 2026";
          $letter->note = 'Tambahkan nama program beasiswa dan batas pengumpulan pada kolom Keterangan tambahan, lalu kirim ulang pengajuan';
        }
      }

      return $letter;
    });
  }

  /** 31 surat terbit pada Desember 2026: 4 menunggu diambil, 27 sudah diserahkan. */
  public static function issued(): Collection
  {
    $rows = [
      ['Surat Aktif Kuliah', 'Nadia Putri', 23, 'Elektronik', 'Siap diunduh'],
      ['Surat Izin Penelitian', 'Dian Maharani', 23, 'Basah', 'Menunggu diambil'],
      ['Surat Keterangan Lulus', 'Bayu Nugroho', 22, 'Basah', 'Diambil 23 Des'],
      ['Surat Pengantar Praktik', 'Siti Rahma', 22, 'Basah', 'Menunggu diambil'],
      ['Surat Keterangan Alumni', 'Yoga Pradana', 21, 'Elektronik', 'Dikirim lewat WA'],
      ['Surat Aktif Kuliah (Tunjangan)', 'Laras Ayu', 21, 'Basah', 'Diambil 22 Des'],
    ];
    $titles = array_keys(self::CODES);
    for ($i = 6; $i < 31; $i++) {
      $day = max(1, 21 - intdiv($i, 2));
      $electronic = $i % 2 === 0;
      $rows[] = [
        $titles[$i % count($titles)], self::NAMES[$i % count(self::NAMES)], $day,
        $electronic ? 'Elektronik' : 'Basah',
        in_array($i, [7, 9], true) ? 'Menunggu diambil' : ($electronic ? 'Siap diunduh' : 'Diambil ' . ($day + 1) . ' Des'),
      ];
    }

    return collect($rows)->map(function (array $row, int $index) {
      [$title, $name, $day, $signature, $delivery] = $row;
      $issued = Carbon::create(2026, 12, $day, 11, 30, 0, 'Asia/Jakarta');
      $letter = self::make(2000 + $index, $title, $name, 'Terbit', $issued->copy()->setTime(9, 42), $issued);
      $letter->ref = $index === 0 ? 'AKD-2026-048' : sprintf('AKD-2026-%03d', 31 - $index);
      $letter->number = self::number(31 - $index, $title, $issued);
      $letter->signature = $signature;
      $letter->delivery = $delivery;

      return $letter;
    });
  }

  /** 412 arsip: lima baris pertama sesuai desain, sisanya dibuat agar cari, filter, dan halaman bisa dicoba. */
  public static function archive(): Collection
  {
    $rows = [
      [25, 'Surat Aktif Kuliah', 'Galih Saputra', '23104051', 'Reguler', '2026-12-19', 'PDF'],
      [19, 'Surat Keterangan Alumni', 'Rangga Wijaya', 'Alumni 2024', 'RPL', '2026-12-14', 'PDF'],
      [164, 'Surat Izin Penelitian', 'Melati Kusuma', '22104018', 'Reguler', '2025-11-12', 'PDF'],
      [87, 'Surat Pengantar Praktik', 'Andi Firmansyah', '21104009', 'RPL', '2024-06-10', 'Hasil pindai'],
      [12, 'Surat Aktif Kuliah (Tunjangan)', 'Citra Ayuningtyas', 'Alumni 2024', 'Reguler', '2022-02-08', 'Hasil pindai'],
    ];
    $titles = array_keys(self::CODES);
    for ($i = 5; $i < 412; $i++) {
      $title = $titles[$i % count($titles)];
      $date = $i >= 404
        ? Carbon::create(2022, 3, 412 - $i)
        : Carbon::create(2025, 10, 28)->subDays(($i - 5) * 3);
      $rows[] = [
        412 - $i, $title, self::NAMES[$i % count(self::NAMES)],
        str_contains($title, 'Alumni') ? 'Alumni ' . ($date->year - 1) : sprintf('%d104%03d', $date->year % 100 - 2, $i % 90 + 1),
        $i % 4 === 0 ? 'RPL' : 'Reguler', $date->toDateString(), $date->year >= 2025 ? 'PDF' : 'Hasil pindai',
      ];
    }

    return collect($rows)->map(function (array $row, int $index) {
      [$sequence, $title, $name, $identity, $track, $date, $file] = $row;
      $issued = Carbon::parse($date . ' 11:30', 'Asia/Jakarta');
      $letter = self::make(3000 + $index, $title, $name, 'Terbit', $issued->copy()->setTime(9, 42), $issued);
      $letter->ref = sprintf('AKD-%d-%03d', $issued->year, $sequence);
      $letter->number = self::number($sequence, $title, $issued);
      $letter->identity = $identity;
      $letter->track = $track;
      $letter->alumni = str_starts_with($identity, 'Alumni');
      $letter->file_type = $file;
      $letter->details_data['student_nim'] = $letter->alumni ? null : $identity;

      return $letter;
    });
  }

  public static function find(string $id): ?object
  {
    return self::queue(request()->boolean('resubmitted'))->firstWhere('id', $id)
      ?? self::issued()->firstWhere('id', $id)
      ?? self::archive()->firstWhere('id', $id);
  }

  /** Empat pengajuan terbaru pada dasbor. */
  public static function recent(): Collection
  {
    $queue = self::queue();

    return collect([$queue[0], $queue[1], $queue[6], self::issued()[2]]);
  }

  public static function templates(): Collection
  {
    $waket = ['Wakil Ketua III', 'Wakil Ketua III Bidang Kemahasiswaan'];
    $prodi = ['Ka. Prodi', 'Ketua Program Studi'];
    $student = ['Nama', 'NIM', 'Tempat, tanggal lahir', 'Program studi', 'Jurusan'];
    $research = ['Nama', 'NIM', 'Program studi', 'Semester'];

    return collect([
      ['aktif-kuliah', 'Surat Aktif Kuliah', '2.3/SKT', $waket, 23, $student],
      ['aktif-kuliah-tunjangan', 'Surat Aktif Kuliah (Tunjangan)', '2.3/KMH', $waket, 22, [...$student, 'Data orang tua']],
      ['izin-penelitian', 'Surat Izin Penelitian', '2.1/AKD', $prodi, 22, $research],
      ['pengantar-praktik', 'Surat Pengantar Praktik', '2.1/AKD', $prodi, 18, $research],
      ['rekomendasi', 'Surat Rekomendasi', '2.3/SKT', $waket, 15, $student],
      ['keterangan-lulus', 'Surat Keterangan Lulus', '2.3/SKT', $waket, 15, $student],
      ['keterangan-alumni', 'Surat Keterangan Alumni', '5/KMH', $waket, 22, ['Nama', 'NIM', 'Tahun lulus', 'Program studi']],
      ['cuti-akademik', 'Surat Cuti Akademik', '2.1/AKD', $prodi, 12, $research],
      ['pindah-studi', 'Surat Pindah Studi', '2.1/AKD', $prodi, 10, $research],
      ['berkelakuan-baik', 'Surat Berkelakuan Baik', '2.3/KMH', $waket, 8, $student],
    ])->map(fn(array $row) => (object) [
      'slug' => $row[0],
      'name' => $row[1],
      'code' => $row[2],
      'signer' => $row[3][0],
      'signer_full' => $row[3][1],
      'updated_at' => Carbon::create(2026, 12, $row[4], 12, 0, 0, 'Asia/Jakarta'),
      'fields' => $row[5],
      'copies' => 'Waket II, Waket III, dan Arsip',
      'editor' => 'Sari Wulandari',
      'status' => 'Aktif',
    ]);
  }

  private static function number(int $sequence, string $title, Carbon $date): string
  {
    return sprintf('%03d.%s/%s/%d', $sequence, self::CODES[$title], self::ROMAN[$date->month - 1], $date->year);
  }

  private static function make(int $no, string $title, string $name, string $status, Carbon $created, ?Carbon $issued = null): object
  {
    $practice = str_contains($title, 'Praktik') || str_contains($title, 'Penelitian');

    return (object) [
      'id' => sprintf('01941234-5678-7000-8000-%012d', $no),
      'category' => '',
      'title' => $title,
      'number' => null,
      'applicant_name' => $name,
      'status' => $status,
      'purpose' => $practice ? 'Kegiatan akademik' : 'Beasiswa',
      'recipient' => $practice ? 'RSUD Saiful Anwar' : 'Panitia Seleksi Beasiswa',
      'detail' => $practice ? 'Pelaksanaan kegiatan di lokasi mitra' : 'Persyaratan administrasi pendaftaran beasiswa',
      'letter_purpose' => $practice
        ? 'Surat ini dibuat untuk pelaksanaan kegiatan akademik di lokasi mitra.'
        : 'Surat ini dibuat untuk melengkapi persyaratan administrasi pendaftaran beasiswa.',
      'note' => $status === 'Perlu revisi' ? 'Lengkapi kolom Keterangan tambahan, lalu kirim ulang pengajuan' : null,
      'is_resubmitted' => false,
      'created_at' => $created,
      'checked_at' => $created->copy()->setTime(11, 18),
      'issued_at' => $issued ?? $created->copy()->setTime(11, 30),
      'issuer' => 'Sari Wulandari',
      'details_data' => [
        'student_name' => $name,
        'student_nim' => $name === 'Nadia Putri' ? '23104027' : sprintf('23104%03d', $no % 900 + 30),
        'prodi' => 'S1 Keperawatan',
        'semester' => 7,
      ],
    ];
  }
}
