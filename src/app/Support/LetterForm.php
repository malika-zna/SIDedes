<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Isi formulir surat mahasiswa per jenis, dipakai bersama oleh halaman Ajukan surat dan Perbaiki pengajuan.
 * Nama kolom harus sama dengan aturan validasi di LetterController::input().
 */
final class LetterForm
{
  public const TYPES = [
    'SKA' => [
      'name' => 'Surat Keterangan Alumni',
      'icon' => 'doc-green-19',
      'short' => 'Keterangan resmi bahwa mahasiswa telah menyelesaikan studi atau menjadi alumni',
      'desc' => 'Surat keterangan alumni yang mencantumkan data lulusan dan pejabat penanda tangan Waket III',
      'example' => 'Pemberkasan kerja, kredensial alumni, atau administrasi lanjutan',
      'unit' => 'BAAK memverifikasi status kelulusan dan data pejabat sebelum surat diterbitkan',
      'purposes' => ['Pemberkasan Kerja', 'Administrasi Alumni', 'Verifikasi Instansi'],
    ],
    'PP' => [
      'name' => 'Surat Izin Penelitian',
      'icon' => 'brief-green-19',
      'short' => 'Pengantar resmi untuk kegiatan penelitian, praktik, atau magang',
      'desc' => 'Surat pengantar resmi dari kampus untuk pelaksanaan penelitian atau praktik di instansi tujuan',
      'example' => 'Penelitian skripsi/KTI, praktik klinik, atau survei lapangan',
      'unit' => 'BAAK memverifikasi tujuan, bulan pelaksanaan, dan data Kaprodi sebelum surat terbit',
      'purposes' => ['Penelitian Skripsi / KTI', 'Praktik Klinik / Magang', 'Observasi Lapangan'],
    ],
    'AKT' => [
      'name' => 'Surat Aktif Kuliah (Tunjangan)',
      'icon' => 'doc-green-19',
      'short' => 'Keterangan aktif kuliah untuk keperluan tunjangan orang tua atau instansi',
      'desc' => 'Surat aktif kuliah yang dilengkapi data orang tua/wali serta pejabat Waket III',
      'example' => 'Tunjangan anak PNS/TNI/Polri/BUMN atau administrasi kepegawaian orang tua',
      'unit' => 'BAAK memverifikasi status semester, kelas, dan data orang tua sebelum surat terbit',
      'purposes' => ['Tunjangan Pegawai / PNS', 'Tunjangan Orang Tua / Instansi', 'Administrasi BPJS / Keluarga'],
    ],
    'AK' => [
      'name' => 'Surat Aktif Kuliah',
      'icon' => 'grad-green-19',
      'short' => 'Bukti bahwa Anda terdaftar sebagai mahasiswa aktif',
      'desc' => 'Surat resmi yang menerangkan status aktif mahasiswa pada semester dan jurusan berjalan',
      'example' => 'Beasiswa, administrasi kampus, atau persyaratan kegiatan',
      'unit' => 'BAAK memverifikasi pengajuan sebelum surat diterbitkan',
      'purposes' => ['Beasiswa', 'Administrasi Kependudukan', 'Lomba / Kegiatan Mahasiswa'],
    ],
  ];

  private const LABELS = [
    'purpose_category' => 'Kategori keperluan',
    'active_year' => 'Tahun akademik aktif',
    'recipient' => 'Penerima surat',
    'execution_month' => 'Bulan pelaksanaan',
    'copies' => 'Tembusan tambahan (opsional)',
    'student_name' => 'Nama mahasiswa',
    'student_nim' => 'NIM',
    'gender' => 'Jenis kelamin',
    'ttl' => 'Tempat, tanggal lahir',
    'nik' => 'No. KTP (NIK)',
    'address' => 'Alamat',
    'prodi' => 'Program studi',
    'department' => 'Jurusan',
    'class_name' => 'Kelas',
    'semester' => 'Semester',
    'academic_year' => 'Tahun akademik',
    'active_date' => 'Tanggal aktif kuliah',
    'parent_name' => 'Nama orang tua',
    'parent_nip' => 'NIP orang tua',
    'parent_rank' => 'Golongan/pangkat orang tua',
    'parent_institution' => 'Instansi orang tua',
    'waket3_name' => 'Nama Waket III',
    'waket3_nidn' => 'NIDN Waket III',
    'waket3_position' => 'Jabatan Waket III',
    'waket3_institution' => 'Instansi Waket III',
    'kaprodi_name' => 'Nama Kaprodi',
    'kaprodi_nim' => 'NIM/NIP Kaprodi',
  ];

  private const PLACEHOLDERS = [
    'recipient' => 'Contoh: Direktur RSUD / Kepala Dinas Kesehatan',
    'execution_month' => 'Contoh: Januari – Februari 2027',
    'copies' => 'Contoh: Ketua RW 01 Kelurahan Polowijen',
    'academic_year' => 'Contoh: 2024/2025',
    'ttl' => 'Contoh: Malang, 17 Agustus 2004',
    'nik' => '16 digit NIK',
    'address' => 'Alamat lengkap sesuai KTP / domisili',
    'parent_rank' => 'Contoh: III/c - Penata',
  ];

  private const STUDENT = ['Data mahasiswa', 'Data di bawah ini diambil dari profil akademik Anda'];
  private const WAKET = ['Data pejabat (Waket III)', 'Pejabat penanda tangan surat, terisi otomatis'];
  private const PURPOSE = ['Keperluan surat', 'Kolom bertanda * wajib diisi'];

  /** Urutan bagian: keperluan surat, data mahasiswa, lalu pejabat penanda tangan. */
  private const LAYOUT = [
    'SKA' => [
      [...self::PURPOSE, ['purpose_category', 'academic_year']],
      [...self::STUDENT, ['student_name', 'student_nim', 'prodi', 'gender', 'ttl', 'nik', 'address']],
      [...self::WAKET, ['waket3_name', 'waket3_nidn']],
    ],
    'PP' => [
      [...self::PURPOSE, ['purpose_category', 'active_year', 'recipient', 'execution_month', 'copies']],
      [...self::STUDENT, ['student_name', 'student_nim', 'prodi', 'academic_year']],
      ['Data Kaprodi', 'Pejabat penanda tangan surat, terisi otomatis', ['kaprodi_name', 'kaprodi_nim']],
    ],
    'AKT' => [
      [...self::PURPOSE, ['purpose_category', 'active_year']],
      [...self::STUDENT, ['student_name', 'student_nim', 'prodi', 'class_name', 'semester', 'academic_year']],
      [...self::WAKET, ['waket3_name', 'waket3_nidn', 'waket3_position', 'waket3_institution']],
      ['Data orang tua / wali', 'Isi sesuai data kepegawaian orang tua', ['parent_name', 'parent_nip', 'parent_rank', 'parent_institution']],
    ],
    'AK' => [
      [...self::PURPOSE, ['purpose_category', 'active_year']],
      [...self::STUDENT, ['student_name', 'student_nim', 'ttl', 'prodi', 'department', 'active_date']],
    ],
  ];

  /**
   * Jenis surat yang bisa diajukan. Empat jenis bawaan ditambah template baru yang dibuat BAAK.
   *
   * @return array<string, array>
   */
  public static function types(bool $activeOnly = true): array
  {
    $types = [];
    foreach (LetterTemplate::of('AKD', $activeOnly) as $code => $template) {
      $types[$code] = ['name' => $template->name] + (self::TYPES[$code] ?? [
        'icon' => 'doc-green-19',
        'short' => $template->heading,
        'desc' => 'Surat resmi dari kampus yang diterbitkan setelah pengajuan Anda diperiksa BAAK',
        'example' => 'Sesuai kebutuhan Anda',
        'unit' => 'BAAK memverifikasi pengajuan sebelum surat diterbitkan',
        'purposes' => ['Keperluan Akademik', 'Keperluan Pekerjaan', 'Keperluan Lainnya'],
      ]);
    }

    return $types;
  }

  /** Susunan formulir. Kolom baru yang ditambahkan BAAK di template ikut muncul di sini. */
  private static function layout(string $code): array
  {
    $keys = LetterTemplate::detailKeys($code);
    $template = LetterTemplate::find($code);
    $official = $template?->signer === 'KAPRODI'
      ? ['Data Kaprodi', 'Pejabat penanda tangan surat, terisi otomatis', ['kaprodi_name', 'kaprodi_nim']]
      : [...self::WAKET, ['waket3_name', 'waket3_nidn']];
    $layout = self::LAYOUT[$code] ?? array_values(array_filter([
      [...self::PURPOSE, ['purpose_category', 'active_year', ...array_intersect(['recipient', 'execution_month'], $keys), ...($template?->layout === 'permohonan' ? ['copies'] : [])]],
      [...self::STUDENT, ['student_name', 'student_nim']],
      $template?->signer === 'KETUA' ? null : $official,
    ]));
    $shown = array_merge(...array_column($layout, 2));
    foreach (array_diff($keys, $shown, $code === 'SKA' ? [] : ['academic_year']) as $key) {
      $index = in_array($key, ['recipient', 'execution_month'], true) ? 0 : 1;
      $layout[$index][2][] = $key;
    }

    return $layout;
  }

  /** Kolom yang selalu diisi sendiri oleh mahasiswa. */
  private const MANUAL = ['purpose_category', 'recipient', 'execution_month', 'copies', 'parent_name', 'parent_nip', 'parent_rank', 'parent_institution'];

  /**
   * Bagian formulir untuk satu jenis surat. Kolom profil dikunci bila datanya ada,
   * dan bisa diisi sendiri bila profil masih kosong.
   *
   * @param array $saved isian pengajuan sebelumnya, termasuk purpose_category
   */
  public static function sections(string $code, array $auto, array $saved = []): array
  {
    return array_map(function (array $section) use ($code, $auto, $saved) {
      [$title, $description, $names] = $section;
      $fields = array_map(function (string $name) use ($code, $auto, $saved) {
        // Surat alumni memuat tahun lulus, bukan tahun akademik yang sedang berjalan.
        $graduation = $code === 'SKA' && $name === 'academic_year';
        $value = $graduation || in_array($name, self::MANUAL, true) ? '' : trim((string) ($auto[$name] ?? ''));

        return (object) [
          'name' => $name,
          // Hanya ditampilkan bila null, tidak ikut dikirim.
          'input' => match ($name) {
            'purpose_category' => $name,
            'active_year' => null,
            default => "details[{$name}]",
          },
          'key' => $name === 'purpose_category' ? $name : "details.{$name}",
          'label' => $graduation ? 'Tahun akademik lulus' : self::LABELS[$name],
          'optional' => $name === 'copies',
          'locked' => $value !== '',
          'value' => $value !== '' ? $value : (string) old($name === 'purpose_category' ? $name : "details.{$name}", $saved[$name] ?? ''),
          'placeholder' => self::PLACEHOLDERS[$name] ?? '',
          'type' => match ($name) {
            'address' => 'textarea',
            'active_date' => 'date',
            'gender', 'purpose_category' => 'select',
            default => 'text',
          },
          'options' => match ($name) {
            'gender' => ['Laki-laki', 'Perempuan'],
            'purpose_category' => array_values(array_unique(array_filter([...(self::types(false)[$code]['purposes'] ?? []), $saved[$name] ?? '']))),
            default => [],
          },
        ];
      }, $names);

      return (object) [
        'title' => $title,
        'description' => $description,
        'fields' => $fields,
        'locked' => collect($fields)->every('locked', true),
      ];
    }, self::layout($code));
  }

  /** Data otomatis dari profil mahasiswa, pejabat, dan tahun akademik aktif. */
  public static function auto(?object $user, mixed $waket3, mixed $kaprodi, mixed $year): array
  {
    $birthDate = (string) data_get($user, 'birth_date');
    if ($birthDate !== '') {
      try {
        $birthDate = Carbon::parse($birthDate)->locale('id')->translatedFormat('j F Y');
      } catch (\Throwable) {
        // Tanggal yang tidak terbaca ditampilkan apa adanya.
      }
    }

    return [
      'student_name' => data_get($user, 'name'),
      'student_nim' => data_get($user, 'nim'),
      'gender' => data_get($user, 'gender'),
      'ttl' => implode(', ', array_filter([data_get($user, 'birth_place'), $birthDate])),
      'nik' => data_get($user, 'nik'),
      'address' => data_get($user, 'address'),
      'prodi' => data_get($user, 'prodi'),
      'department' => data_get($user, 'department'),
      'class_name' => data_get($user, 'class_name'),
      'semester' => data_get($user, 'semester'),
      'active_date' => substr((string) data_get($user, 'active_date'), 0, 10),
      'academic_year' => $label = data_get($year, 'label', '2026/2027'),
      'active_year' => $label,
      'waket3_name' => data_get($waket3, 'name', 'Ns. Hendra Wijaya, M.Kep.'),
      'waket3_nidn' => data_get($waket3, 'nidn_nip', '0715048201'),
      'waket3_position' => data_get($waket3, 'position', 'Wakil Ketua III Bidang Kemahasiswaan'),
      'waket3_institution' => data_get($waket3, 'institution', LetterTemplate::CAMPUS),
      'kaprodi_name' => data_get($kaprodi, 'name', 'Dr. Ratna Kusuma, S.Kep., Ns., M.Kep.'),
      'kaprodi_nim' => data_get($kaprodi, 'nidn_nip', '0720097902'),
    ];
  }

  /** @return array<string, string> kolom => label */
  public static function labels(array $keys): array
  {
    return array_intersect_key(self::LABELS, array_flip($keys));
  }

  /** Isian yang sudah dikirim, siap ditampilkan: [label => nilai]. */
  public static function summary(array $details): array
  {
    $rows = [];
    foreach (self::LABELS as $name => $label) {
      if (filled($details[$name] ?? null)) {
        $rows[$label] = $name === 'active_date' ? BaakUi::date($details[$name], 'j F Y') : $details[$name];
      }
    }

    return $rows;
  }

  /** Keterangan tambahan yang ditulis mahasiswa. Ringkasan otomatis dari controller tidak dihitung. */
  public static function notes(object $letter): string
  {
    $detail = trim((string) ($letter->detail ?? ''));
    $generated = collect($letter->details_data ?? [])->map(fn($value, $key) => "{$key}: {$value}")->implode(' | ');

    return in_array($detail, ['-', $generated], true) ? '' : $detail;
  }
}
