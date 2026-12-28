<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Pejabat penanda tangan beserta penggantinya. Diatur Admin di Konfigurasi surat. */
final class Officials
{
  /** peran => [singkat, lengkap] */
  public const LABELS = [
    'WAKET_3' => ['Wakil Ketua III', 'Wakil Ketua III Bidang Kemahasiswaan'],
    'KAPRODI' => ['Ka. Prodi', 'Ketua Program Studi'],
    'KETUA' => ['Ketua STIKes', 'Ketua ' . LetterTemplate::CAMPUS],
  ];

  public static function find(string $role, ?string $prodi = null): ?object
  {
    if (BaakUi::isPreview()) {
      return self::sample($role, $prodi);
    }

    return DB::table('officials')->where('is_active', true)->where('role_key', $role)
      ->when($role === 'KAPRODI', fn($q) => $q->where('prodi', $prodi))
      ->orderByDesc('id')->first();
  }

  /** Nama dan jabatan yang tercantum di surat. Memakai pengganti jika Admin mengaktifkannya. */
  public static function signer(string $role, ?string $prodi = null): object
  {
    $row = self::find($role, $prodi);
    $substitute = $row && !empty($row->use_substitute) && filled($row->substitute_name ?? null);
    $position = self::LABELS[$role][1] . ($role === 'KAPRODI' && filled($prodi) ? " {$prodi}" : '');
    $line = $role === 'KAPRODI' ? 'Ka. Prodi ' . ($prodi ?: '………………') : $position;

    return (object) [
      'name' => (string) ($substitute ? $row->substitute_name : ($row->name ?? '')),
      'nidn' => (string) ($substitute ? $row->substitute_nidn : ($row->nidn_nip ?? '')),
      'position' => $substitute ? "Plh. {$position}" : $position,
      'position_line' => $substitute ? "Plh. {$line}" : $line,
      'on_behalf' => $role === 'WAKET_3' ? 'An. Ketua ' . LetterTemplate::CAMPUS : null,
    ];
  }

  /** Semua pejabat yang dibutuhkan surat, termasuk yang datanya belum diisi. */
  public static function slots(): array
  {
    $prodi = DB::table('users')->where('role', 'MAHASISWA')->whereNotNull('prodi')->distinct()->pluck('prodi')
      ->merge(DB::table('officials')->where('role_key', 'KAPRODI')->whereNotNull('prodi')->pluck('prodi'))->unique()->sort();
    $slots = [['WAKET_3', null], ['KETUA', null], ...$prodi->map(fn($name) => ['KAPRODI', $name])->all()];

    return array_map(fn($slot) => (object) [
      'role' => $slot[0], 'prodi' => $slot[1],
      'label' => self::LABELS[$slot[0]][1] . ($slot[1] ? " {$slot[1]}" : ''),
      'row' => self::find(...$slot),
    ], $slots);
  }

  private static function sample(string $role, ?string $prodi): object
  {
    $names = ['WAKET_3' => ['Ns. Hendra Wijaya, M.Kep.', '0715048201'], 'KAPRODI' => ['Dr. Ratna Kusuma, S.Kep., Ns., M.Kep.', '0720097902'], 'KETUA' => ['Nama Ketua (contoh)', '0700000000']];

    return (object) ['name' => $names[$role][0], 'nidn_nip' => $names[$role][1], 'prodi' => $prodi, 'use_substitute' => false, 'substitute_name' => null];
  }
}
