<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Helper tampilan untuk halaman BAAK (tautan, tanggal, dan bentuk data surat). */
final class BaakUi
{
  public static function isPreview(): bool
  {
    return request()->is('preview/*');
  }

  public static function url(string $path, array $query = [], string $role = 'BAAK'): string
  {
    if (self::isPreview()) {
      $path = '/preview' . ($path === '/' ? '/dashboard' : $path);
      $query = ['role' => $role] + $query;
    }
    $query = array_filter($query, fn($value) => $value !== null && $value !== '');

    return url($path) . ($query ? '?' . http_build_query($query) : '');
  }

  public static function letterUrl(string $id, string $action): string
  {
    $keep = self::isPreview() && request()->boolean('resubmitted') ? ['resubmitted' => 1] : [];

    return self::url("/letters/{$id}/{$action}", $keep);
  }

  /** Halaman tujuan saat sebuah surat dibuka dari daftar. */
  public static function openUrl(object $letter): string
  {
    return self::letterUrl($letter->id, ($letter->status ?? '') === 'Terbit' ? 'published' : 'verify');
  }

  /** Ikon jenis surat. Bentuknya membedakan jenis, warnanya netral karena warna dipakai untuk status. */
  public static function typeIcon(?string $title): string
  {
    return match (true) {
      str_contains((string) $title, 'Tunjangan') => 'people-green-19',
      str_contains((string) $title, 'Aktif Kuliah') => 'grad-green-19',
      str_contains((string) $title, 'Penelitian'), str_contains((string) $title, 'Praktik') => 'brief-green-19',
      default => 'doc-green-19',
    };
  }

  public static function status(?string $status): string
  {
    return match ($status) {
      null, '', 'Menunggu Verifikasi' => 'Menunggu',
      'Diproses' => 'Diverifikasi',
      default => $status,
    };
  }

  public static function date(mixed $value, string $format = 'j M'): string
  {
    if (empty($value)) {
      return '—';
    }
    $date = $value instanceof \DateTimeInterface
      ? Carbon::instance($value)
      : Carbon::parse($value, 'UTC');

    return $date->timezone('Asia/Jakarta')->locale('id')->translatedFormat($format);
  }

  /** Lama pengajuan menunggu dalam hari kalender, misalnya "Menunggu 2 hari". */
  public static function waiting(mixed $since): string
  {
    if (empty($since)) {
      return '';
    }
    $start = Carbon::parse(self::date($since, 'Y-m-d'));
    $today = Carbon::parse(self::date(self::isPreview() ? BaakSampleData::today() : now(), 'Y-m-d'));
    $days = max(0, (int) $start->diffInDays($today));

    return $days === 0 ? 'Masuk hari ini' : "Menunggu {$days} hari";
  }

  public static function dateTime(mixed $value): string
  {
    return empty($value) ? '—' : self::date($value, 'j F Y, H.i') . ' WIB';
  }

  /** Pengajuan yang belum terbit belum punya nomor surat, jadi dipakai potongan id sebagai rujukan. */
  public static function reference(object $letter): string
  {
    return $letter->ref ?? strtoupper(substr((string) $letter->id, 0, 8));
  }

  /** Menyamakan bentuk data surat dari database dan data contoh. */
  public static function letter(object $letter): object
  {
    $data = $letter->details_data ?? [];
    $name = $data['student_name'] ?? $letter->applicant_name ?? '—';
    $nim = $data['student_nim'] ?? null;
    $title = $letter->title ?? 'Surat Akademik';
    $detail = trim((string) ($letter->detail ?? ''));

    return (object) [
      'id' => $letter->id,
      'ref' => self::reference($letter),
      'number' => $letter->number ?? null,
      'title' => $title,
      'file' => $title . '.pdf',
      'status' => self::status($letter->status ?? null),
      'name' => $name,
      'nim' => $nim ?? '—',
      'applicant' => $nim ? "{$name}, {$nim}" : $name,
      'prodi' => $data['prodi'] ?? '—',
      'semester' => $data['semester'] ?? '—',
      'purpose' => $letter->purpose ?? '—',
      'recipient' => $letter->recipient ?? $data['recipient'] ?? '—',
      'detail' => $detail === '' ? '—' : $detail,
      'previous_detail' => $letter->previous_detail ?? null,
      'note' => $letter->note ?? null,
      'resubmitted' => !empty($letter->is_resubmitted),
      'resubmitted_at' => $letter->resubmitted_at ?? null,
      'created_at' => $letter->created_at ?? null,
      'issued_at' => $letter->issued_at ?? null,
      // Hanya ada pada data contoh
      'warning' => $letter->warning ?? null,
      'previous_warning' => $letter->previous_warning ?? null,
      'checked_at' => $letter->checked_at ?? null,
      'issuer' => $letter->issuer ?? null,
      'letter_purpose' => $letter->letter_purpose ?? null,
    ];
  }

  public static function search(Collection $rows, string $term, array $fields): Collection
  {
    $term = mb_strtolower(trim($term));

    return $term === '' ? $rows : $rows->filter(fn($row) => collect($fields)
      ->contains(fn($field) => str_contains(mb_strtolower((string) ($row->{$field} ?? '')), $term)))->values();
  }

  public static function paginate(Collection $rows, int $perPage): LengthAwarePaginator
  {
    $last = max(1, (int) ceil($rows->count() / $perPage));
    $page = min(max(1, (int) request()->query('page', 1)), $last);

    return (new LengthAwarePaginator(
      $rows->forPage($page, $perPage)->values(),
      $rows->count(),
      $perPage,
      $page,
      ['path' => request()->url()]
    ))->appends(request()->except('page'));
  }
}
