<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Template surat. Isinya tersimpan di tabel letter_templates dan diubah dari menu Template surat (BAAK, HRD)
 * serta Konfigurasi surat (Admin). Pratinjau di layar dan PDF memakai sumber yang sama.
 *
 * defaults() adalah isi awal: surat akademik mengikuti folder "DRAFT SURAT" di Google Drive, sedangkan
 * surat kepegawaian belum punya draft resmi sehingga kalimatnya perlu disetujui HRD.
 */
final class LetterTemplate
{
  public const CAMPUS = 'STIKes Kendedes Malang';
  public const CAMPUS_FULL = 'Sekolah Tinggi Ilmu Kesehatan Kendedes Malang';
  public const SIGNATURES = ['Keduanya' => 'Elektronik, basah', 'Elektronik' => 'Elektronik', 'Basah' => 'Basah'];
  private const EMPTY = '………………';
  private const ROMAN = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

  /** Isian yang bisa dipakai di kalimat surat: {token} => [label, kolom data pengajuan]. */
  private const TOKENS = [
    'AKD' => [
      'nama' => ['Nama', 'student_name'], 'nim' => ['NIM', 'student_nim'], 'ttl' => ['Tempat, tanggal lahir', 'ttl'],
      'jenis_kelamin' => ['Jenis kelamin', 'gender'], 'no_ktp' => ['No. KTP', 'nik'], 'alamat' => ['Alamat', 'address'],
      'prodi' => ['Program studi', 'prodi'], 'jurusan' => ['Jurusan', 'department'], 'kelas' => ['Kelas', 'class_name'],
      'semester' => ['Semester', 'semester'], 'tahun_akademik' => ['Tahun akademik', 'academic_year'],
      'tanggal_aktif' => ['Tanggal aktif', 'active_date'], 'bulan_pelaksanaan' => ['Bulan pelaksanaan', 'execution_month'],
    ],
    'HRD' => [
      'nama' => ['Nama', null], 'id_pegawai' => ['ID pegawai', 'employee_id'], 'unit_kerja' => ['Unit kerja', 'unit'], 'jabatan' => ['Jabatan', 'position'],
    ],
  ];
  private const COMMON = ['keperluan' => 'Keperluan', 'penerima' => 'Penerima surat', 'keterangan' => 'Keterangan tambahan', 'kampus' => 'Nama kampus', 'kampus_lengkap' => 'Nama kampus lengkap'];

  private static ?array $cache = null;

  // ------------------------------------------------------------------ data

  /** @return array<string, object> kode => template */
  public static function all(): array
  {
    if (BaakUi::isPreview()) {
      return self::defaults();
    }

    return self::$cache ??= DB::table('letter_templates')->orderBy('position')->orderBy('name')->get()
      ->mapWithKeys(fn($row) => [$row->code => self::make((array) $row + ['content' => null], json_decode($row->content, true) ?: [])])
      ->all();
  }

  public static function flush(): void
  {
    self::$cache = null;
  }

  public static function find(string $code): ?object
  {
    return self::all()[$code] ?? null;
  }

  /** @return array<string, object> */
  public static function of(string $book, bool $activeOnly = false): array
  {
    return array_filter(self::all(), fn($t) => $t->book === $book && (!$activeOnly || $t->status === 'Aktif'));
  }

  public static function codes(string $book, bool $activeOnly = false): array
  {
    return array_keys(self::of($book, $activeOnly));
  }

  /** Bentuk baris untuk tabel letter_templates. */
  public static function toRow(object $t): array
  {
    return [
      'code' => $t->code, 'book' => $t->book, 'name' => $t->name, 'heading' => $t->heading, 'number_code' => $t->number_code,
      'signer' => $t->signer, 'signature' => $t->signature, 'layout' => $t->layout, 'status' => $t->status,
      'content' => json_encode($t->content, JSON_UNESCAPED_UNICODE),
    ];
  }

  private static function make(array $row, array $content): object
  {
    return (object) [
      'code' => $row['code'], 'book' => $row['book'], 'name' => $row['name'], 'heading' => $row['heading'], 'number_code' => $row['number_code'],
      'signer' => $row['signer'], 'signature' => $row['signature'] ?? 'Keduanya', 'layout' => $row['layout'] ?? 'keterangan', 'status' => $row['status'] ?? 'Aktif',
      'updated_by' => $row['updated_by'] ?? 'Bawaan sistem', 'updated_at' => $row['updated_at'] ?? null,
      'content' => $content + [
        'about' => '', 'basis' => [], 'opening' => '', 'signer_rows' => 0, 'middle' => '', 'fields' => ['nama' => 'Nama'],
        'body' => '', 'family' => [], 'closing' => '', 'copies' => ['Arsip'],
      ],
    ];
  }

  // ------------------------------------------------------------------ keterangan template

  public static function title(string $code): string
  {
    return self::find($code)?->name ?? 'Surat';
  }

  public static function book(string $code): string
  {
    return self::find($code)?->book ?? 'AKD';
  }

  /** Contoh: 031.2.3/SKT/XII/2026, sama dengan cara penulisan di buku agenda. */
  public static function number(string $code, int $sequence, Carbon $date): string
  {
    return sprintf('%03d.%s/%s/%d', $sequence, self::find($code)?->number_code ?? $code, self::ROMAN[$date->month - 1], $date->year);
  }

  public static function numberFormat(string $code): string
  {
    return '[urut].' . (self::find($code)?->number_code ?? $code) . '/[bulan]/[tahun]';
  }

  public static function signerRole(string $code): string
  {
    return Officials::LABELS[self::find($code)?->signer ?? 'WAKET_3'][1];
  }

  /** Jenis tanda tangan yang boleh dipilih saat menerbitkan. */
  public static function signatures(string $code): array
  {
    $allowed = self::find($code)?->signature ?? 'Keduanya';

    return $allowed === 'Keduanya' ? ['Elektronik', 'Basah'] : [$allowed];
  }

  /** Seluruh isian yang tersedia untuk satu buku: token => label. */
  public static function tokens(string $book): array
  {
    return array_map(fn($t) => $t[0], self::TOKENS[$book]) + self::COMMON;
  }

  /** Isian yang bisa ditampilkan sebagai baris data di surat. */
  public static function rowTokens(string $book): array
  {
    return array_diff_key(array_map(fn($t) => $t[0], self::TOKENS[$book]), ['bulan_pelaksanaan' => 1]);
  }

  /** Token yang ditulis di kalimat surat. */
  public static function tokensIn(string ...$texts): array
  {
    preg_match_all('/\{([a-z_]+)\}/', implode(' ', $texts), $found);

    return array_values(array_unique($found[1]));
  }

  private static function usedTokens(object $t): array
  {
    $c = $t->content;

    return array_unique([
      ...array_keys($c['fields']),
      ...self::tokensIn($c['opening'], $c['middle'], $c['body'], $c['closing'], ...$c['basis'], ...$c['copies']),
      ...($t->layout === 'permohonan' ? ['penerima'] : []),
    ]);
  }

  /** Kolom data pengajuan yang dibutuhkan surat ini, misalnya student_name atau parent_nip. */
  public static function detailKeys(string $code): array
  {
    $t = self::find($code);
    if (!$t) {
      return [];
    }
    $keys = array_map(fn($token) => $token === 'penerima' ? 'recipient' : (self::TOKENS[$t->book][$token][1] ?? null), self::usedTokens($t));

    return array_values(array_unique(array_filter([...$keys, ...array_keys($t->content['family'])])));
  }

  public static function needsRecipient(string $code): bool
  {
    $t = self::find($code);

    return $t !== null && in_array('penerima', self::usedTokens($t), true);
  }

  /** Label data yang terisi dari profil. */
  public static function autoFields(string $code): array
  {
    $t = self::find($code);
    $skip = ['bulan_pelaksanaan', 'penerima', 'keperluan', 'keterangan', 'kampus', 'kampus_lengkap', $code === 'SKA' ? 'tahun_akademik' : ''];

    return $t ? array_values(array_intersect_key(self::tokens($t->book), array_flip(array_diff(self::usedTokens($t), $skip)))) : [];
  }

  public static function manualFields(string $code): string
  {
    $t = self::find($code);
    if (!$t) {
      return 'Keperluan';
    }
    $used = self::usedTokens($t);
    $parts = array_values(array_filter([
      'keperluan',
      in_array('penerima', $used, true) ? 'penerima surat' : null,
      in_array('bulan_pelaksanaan', $used, true) ? 'bulan pelaksanaan' : null,
      $code === 'SKA' ? 'tahun akademik lulus' : null,
      $t->content['family'] ? 'data orang tua' : null,
      $t->layout === 'permohonan' && $t->book === 'AKD' ? 'tembusan tambahan' : null,
    ]));

    return ucfirst(count($parts) > 1 ? implode(', ', array_slice($parts, 0, -1)) . ' dan ' . end($parts) : $parts[0]);
  }

  public static function copies(string $code): array
  {
    return array_map(fn($line) => self::fill($line, self::campus()), self::find($code)?->content['copies'] ?? []);
  }

  /** Masa berlaku surat. Semester ganjil September sampai Februari, genap Maret sampai Agustus. */
  public static function validity(string $code, Carbon $issued): string
  {
    $odd = $issued->month >= 9 || $issued->month <= 2;
    $year = $issued->month >= 9 ? $issued->year : $issued->year - 1;

    return match ($code) {
      'AK', 'AKT' => 'Semester ' . ($odd ? 'Ganjil ' : 'Genap ') . $year . '/' . ($year + 1),
      'PP' => 'Selama masa penelitian',
      default => 'Tidak dibatasi',
    };
  }

  public static function longDate(mixed $value): string
  {
    return filled($value) ? Carbon::parse($value)->locale('id')->translatedFormat('j F Y') : self::EMPTY;
  }

  // ------------------------------------------------------------------ isi surat

  /** Menyusun isi surat dari data pengajuan. Surat yang sudah terbit memakai isi saat diterbitkan. */
  public static function document(object $letter): object
  {
    if (!empty($letter->document)) {
      return (object) json_decode($letter->document, true);
    }
    $t = self::find($letter->category) ?? self::make(['code' => $letter->category, 'book' => 'AKD', 'name' => 'Surat', 'heading' => 'Surat', 'number_code' => $letter->category, 'signer' => 'WAKET_3'], []);
    $c = $t->content;
    $d = $letter->details_data ?? [];
    $values = self::values($t, $letter, $d);
    $signer = Officials::signer($t->signer, $d['prodi'] ?? null);
    $show = fn(string $token) => ($values[$token] ?? '') !== '' ? $values[$token] : ($token === 'id_pegawai' ? '-' : self::EMPTY);
    $rows = fn(array $map, callable $value) => collect($map)->mapWithKeys(fn($label, $key) => [$label => $value($key)])->all();

    return (object) [
      'title' => $t->name,
      'heading' => $t->heading,
      'to' => $t->layout === 'permohonan' ? $show('penerima') : null,
      'about' => $t->layout === 'permohonan' ? ($c['about'] ?: $t->heading) : null,
      'basis' => $t->layout === 'permohonan' ? self::lines($c['basis'], $values) : [],
      'opening' => self::lines(explode("\n", $c['opening']), $values),
      'signer_rows' => array_slice(['Nama' => $signer->name ?: self::EMPTY, 'NIDN' => $signer->nidn ?: self::EMPTY, 'Jabatan' => $signer->position, 'Instansi' => self::CAMPUS], 0, (int) $c['signer_rows']),
      'middle' => $c['signer_rows'] ? self::fill($c['middle'], $values) : null,
      'rows' => $rows($c['fields'], $show),
      'body' => self::lines(explode("\n", $c['body']), $values),
      'family' => $rows($c['family'], fn($key) => trim((string) ($d[$key] ?? '')) ?: self::EMPTY),
      'closing' => self::fill($c['closing'], $values),
      'on_behalf' => $signer->on_behalf,
      'signer' => $signer->position_line,
      'signer_name' => $signer->name,
      'signer_id' => $signer->nidn,
      'copies' => array_values(array_filter([...self::lines($c['copies'], $values), $t->layout === 'permohonan' ? trim((string) ($d['copies'] ?? '')) : ''])),
    ];
  }

  private static function campus(): array
  {
    return ['kampus' => self::CAMPUS, 'kampus_lengkap' => self::CAMPUS_FULL];
  }

  private static function values(object $t, object $letter, array $d): array
  {
    $values = self::campus() + [
      'keperluan' => trim((string) ($letter->purpose ?? '')),
      'penerima' => trim((string) ($letter->recipient ?? $d['recipient'] ?? '')),
      'keterangan' => in_array(trim((string) ($letter->detail ?? '')), ['', '-', '—'], true) ? '' : trim((string) $letter->detail),
    ];
    foreach (self::TOKENS[$t->book] as $token => [, $key]) {
      $value = $key === null ? ($letter->subject ?? '') : ($d[$key] ?? '');
      $values[$token] = $key === 'active_date' && filled($value) ? self::longDate($value) : trim((string) $value);
    }

    return $values;
  }

  private static function fill(string $text, array $values): string
  {
    return preg_replace_callback('/\{([a-z_]+)\}/', fn($m) => ($values[$m[1]] ?? '') !== '' ? $values[$m[1]] : self::EMPTY, $text);
  }

  /** Baris kosong dilewati, begitu juga baris yang hanya berisi {isian} yang belum ada datanya. */
  private static function lines(array $lines, array $values): array
  {
    $result = [];
    foreach ($lines as $line) {
      $line = trim($line);
      if ($line === '' || (preg_match('/^\{([a-z_]+)\}$/', $line, $m) && ($values[$m[1]] ?? '') === '')) {
        continue;
      }
      $result[] = self::fill($line, $values);
    }

    return $result;
  }

  // ------------------------------------------------------------------ isi awal

  /** @return array<string, object> */
  public static function defaults(): array
  {
    $sincere = 'Demikian surat keterangan ini dibuat dengan sesungguhnya untuk dipergunakan sebagaimana mestinya.';
    $use = 'Demikian surat ini dibuat untuk dipergunakan sebagaimana mestinya.';
    $staff = ['nama' => 'Nama', 'id_pegawai' => 'ID pegawai', 'unit_kerja' => 'Unit kerja', 'jabatan' => 'Jabatan'];
    $hrd = fn(string $opening) => ['opening' => $opening, 'fields' => $staff, 'body' => "Perihal: {keperluan}.\n{keterangan}", 'closing' => $use];

    $list = [
      ['AK', 'AKD', 'Surat Aktif Kuliah', 'Surat Keterangan Aktif Kuliah', '2.3/SKT', 'WAKET_3', 'Keduanya', 'keterangan', [
        'opening' => 'Wakil Ketua III Bidang Kemahasiswaan {kampus_lengkap} dengan ini menerangkan bahwa:',
        'fields' => ['nama' => 'Nama', 'ttl' => 'Tempat, tanggal lahir', 'nim' => 'Nomor Induk Mahasiswa', 'prodi' => 'Program studi', 'jurusan' => 'Jurusan'],
        'body' => 'Adalah benar yang bersangkutan sedang menjalani kuliah di {kampus_lengkap}, serta tercatat sebagai Mahasiswa Aktif Program Studi {prodi} terhitung mulai tanggal {tanggal_aktif}.',
        'closing' => 'Demikian keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.',
        'copies' => ['Waket II, III', 'Arsip'],
      ]],
      ['AKT', 'AKD', 'Surat Aktif Kuliah (Tunjangan)', 'Surat Keterangan', '2.3/KMH', 'WAKET_3', 'Keduanya', 'keterangan', [
        'opening' => 'Yang bertanda tangan di bawah ini:', 'signer_rows' => 4, 'middle' => 'Dengan ini menyatakan dengan sesungguhnya bahwa:',
        'fields' => ['nama' => 'Nama', 'nim' => 'NIM', 'prodi' => 'Program', 'kelas' => 'Kelas'],
        'body' => "Adalah benar-benar Mahasiswa Program Studi {prodi} {kampus} Semester {semester} Tahun Akademik {tahun_akademik}.\nBahwa orang tua mahasiswa tersebut adalah:",
        'family' => ['parent_name' => 'Nama', 'parent_nip' => 'NIP', 'parent_rank' => 'Gol / Pangkat', 'parent_institution' => 'Instansi / Kesatuan'],
        'closing' => $sincere, 'copies' => ['Waket II, III', 'Arsip'],
      ]],
      ['PP', 'AKD', 'Surat Izin Penelitian', 'Permohonan Ijin Penelitian', '2.1/AKD', 'KAPRODI', 'Basah', 'permohonan', [
        'about' => 'Permohonan Ijin Penelitian',
        'basis' => [
          'Keputusan Menteri Pendidikan Nasional Republik Indonesia Nomor: 047/D/O/2009 tentang Ijin Penyelenggaraan {kampus};',
          'Kalender Akademik Program Studi {prodi} {kampus} TA. {tahun_akademik}.',
        ],
        'opening' => 'Sehubungan dengan hal tersebut, kami mengajukan permohonan kepada {penerima} untuk memberikan rekomendasi ijin penelitian kepada mahasiswa Program Studi {prodi} {kampus} di bawah ini:',
        'fields' => ['nama' => 'Nama', 'nim' => 'NIM'],
        'body' => 'Pelaksanaan pada bulan {bulan_pelaksanaan}.',
        'closing' => 'Demikian permohonan kami, atas kebijaksanaan dan kerja samanya yang baik kami ucapkan terima kasih.',
        'copies' => ['Ka. LPPM {kampus}', 'Ka. BAAK {kampus}'],
      ]],
      ['SKA', 'AKD', 'Surat Keterangan Alumni', 'Surat Keterangan Alumni', '5/KMH', 'WAKET_3', 'Keduanya', 'keterangan', [
        'opening' => 'Yang bertanda tangan di bawah ini:', 'signer_rows' => 3, 'middle' => 'Menerangkan sesungguhnya bahwa:',
        'fields' => ['nama' => 'Nama', 'nim' => 'NIM', 'jenis_kelamin' => 'Jenis kelamin', 'ttl' => 'Tempat, tanggal lahir', 'no_ktp' => 'No. KTP', 'alamat' => 'Alamat'],
        'body' => 'Adalah benar-benar alumni lulusan Program Studi {prodi} {kampus} Tahun Akademik {tahun_akademik}.',
        'closing' => $sincere, 'copies' => ['Waket II, III', 'Ka. BAAK', 'Arsip'],
      ]],
      ['SKK', 'HRD', 'Surat Keterangan Kerja', 'Surat Keterangan Kerja', '2/SKK', 'KETUA', 'Keduanya', 'keterangan', [
        'opening' => 'Ketua {kampus} menerangkan bahwa:', 'fields' => $staff,
        'body' => "Pegawai tersebut tercatat aktif bekerja di {kampus}. Surat ini ditujukan kepada {penerima} untuk keperluan {keperluan}.\n{keterangan}",
        'closing' => 'Demikian surat keterangan ini dibuat untuk digunakan sebagaimana mestinya.',
      ]],
      ['ST', 'HRD', 'Surat Tugas', 'Surat Tugas', '2/ST', 'KETUA', 'Keduanya', 'keterangan', $hrd('Ketua {kampus} memberikan tugas kepada:')],
      ['SK', 'HRD', 'Surat Keputusan', 'Surat Keputusan', '2/SK', 'KETUA', 'Basah', 'keterangan', $hrd('Ketua {kampus} memutuskan dan menetapkan bagi:')],
      ['SE', 'HRD', 'Surat Edaran', 'Surat Edaran', '2/SE', 'KETUA', 'Keduanya', 'keterangan', $hrd('Ketua {kampus} menyampaikan edaran kepada:')],
      ['SPD', 'HRD', 'Persetujuan Pengunduran Diri', 'Surat Persetujuan Pengunduran Diri', '2/SPD', 'KETUA', 'Basah', 'keterangan', $hrd('Ketua {kampus} menyetujui permohonan pengunduran diri dari:')],
    ];

    $templates = [];
    foreach ($list as [$code, $book, $name, $heading, $number, $signer, $signature, $layout, $content]) {
      $templates[$code] = self::make(compact('code', 'book', 'name', 'heading', 'signer', 'signature', 'layout') + ['number_code' => $number], $content);
    }

    return $templates;
  }
}
