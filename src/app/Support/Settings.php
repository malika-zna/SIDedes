<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Pengaturan yang diubah Admin di Konfigurasi surat. */
final class Settings
{
  private const DEFAULTS = ['retention_years' => '5', 'mark_gaps' => '1'];
  private static ?array $cache = null;

  public static function get(string $key): string
  {
    if (BaakUi::isPreview()) {
      return self::DEFAULTS[$key];
    }
    self::$cache ??= DB::table('settings')->pluck('value', 'key')->all();

    return self::$cache[$key] ?? self::DEFAULTS[$key];
  }

  public static function set(string $key, string $value): void
  {
    DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value]);
    self::$cache = null;
  }

  /** Lama arsip disimpan, dalam tahun. */
  public static function retention(): int
  {
    return (int) self::get('retention_years');
  }
}
