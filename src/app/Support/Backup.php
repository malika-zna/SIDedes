<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Cadangan harian database di storage/app/backups, satu berkas .sql.gz per hari.
 * Dijalankan oleh kunjungan petugas pertama setelah pukul 02.00 WIB, jadi tidak perlu cron.
 */
final class Backup
{
  private const KEEP = 14;
  private const SKIP = ['sessions', 'cache', 'cache_locks'];

  public static function directory(): string
  {
    return storage_path('app/backups');
  }

  public static function latest(): ?object
  {
    $files = glob(self::directory() . '/sidedes-*.sql.gz') ?: [];
    rsort($files);

    return $files ? (object) ['path' => $files[0], 'name' => basename($files[0]), 'at' => Carbon::createFromTimestamp(filemtime($files[0]), 'Asia/Jakarta')] : null;
  }

  public static function runIfDue(): void
  {
    $now = now('Asia/Jakarta');
    if ($now->hour >= 2 && !self::latest()?->at->isSameDay($now)) {
      self::run();
    }
  }

  public static function run(): ?string
  {
    $dir = self::directory();
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
      throw new \RuntimeException('Folder cadangan tidak bisa dibuat. Periksa izin folder storage.');
    }
    $lock = fopen("{$dir}/.lock", 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
      return null; // cadangan lain sedang berjalan
    }

    $target = "{$dir}/sidedes-" . now('Asia/Jakarta')->format('Y-m-d') . '.sql.gz';
    $temp = "{$target}.tmp";
    try {
      $gz = gzopen($temp, 'wb6');
      $pdo = DB::connection()->getPdo();
      gzwrite($gz, "SET FOREIGN_KEY_CHECKS=0;\n");
      foreach (DB::select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"') as $row) {
        $table = array_values((array) $row)[0];
        $create = array_values((array) DB::selectOne("SHOW CREATE TABLE `{$table}`"))[1];
        gzwrite($gz, "DROP TABLE IF EXISTS `{$table}`;\n" . str_replace("\n", ' ', $create) . ";\n");
        if (in_array($table, self::SKIP, true)) {
          continue;
        }
        foreach (DB::table($table)->cursor() as $record) {
          $values = array_map(fn($value) => match (true) {
            $value === null => 'NULL',
            is_int($value), is_float($value) => (string) $value,
            default => $pdo->quote((string) $value),
          }, (array) $record);
          // Satu perintah per baris, supaya bisa dipulihkan baris demi baris.
          gzwrite($gz, "INSERT INTO `{$table}` (`" . implode('`,`', array_keys($values)) . '`) VALUES (' . implode(',', $values) . ");\n");
        }
      }
      gzwrite($gz, "SET FOREIGN_KEY_CHECKS=1;\n");
      gzclose($gz);
      rename($temp, $target);
    } finally {
      if (is_file($temp)) {
        unlink($temp);
      }
      flock($lock, LOCK_UN);
      fclose($lock);
    }

    $files = glob("{$dir}/sidedes-*.sql.gz") ?: [];
    rsort($files);
    array_map('unlink', array_slice($files, self::KEEP));

    return basename($target);
  }

  public static function restore(string $name): void
  {
    $path = self::directory() . '/' . basename($name);
    if (!is_file($path)) {
      throw new \RuntimeException('Berkas cadangan tidak ditemukan.');
    }
    $gz = gzopen($path, 'rb');
    while (($line = gzgets($gz)) !== false) {
      if (trim($line) !== '') {
        DB::unprepared($line);
      }
    }
    gzclose($gz);
  }
}
