<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Helper tampilan bersama (tautan, tanggal, dan bentuk data surat). */
final class BaakUi
{
  public static function isPreview(): bool
  {
    return request()->is('preview/*');
  }

  /** Peran yang sedang membuka halaman. Pada /preview diambil dari ?role=. */
  public static function role(): string
  {
    return self::isPreview() ? strtoupper((string) request()->query('role', 'MAHASISWA')) : (string) auth()->user()?->role;
  }

  public static function url(string $path, array $query = [], ?string $role = null): string
  {
    if (self::isPreview()) {
      $path = '/preview' . ($path === '/' ? '/dashboard' : $path);
      $query = ['role' => $role ?? self::role()] + $query;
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
    $issued = ($letter->status ?? '') === 'Terbit';

    return match (self::role()) {
      'BAAK' => self::letterUrl($letter->id, $issued ? 'published' : 'verify'),
      'HRD' => self::letterUrl($letter->id, $issued ? 'hrd-published' : 'hrd-review'),
      default => self::url("/letters/{$letter->id}"),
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
    $nim = $data['student_nim'] ?? $data['employee_id'] ?? null;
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
      'unit' => $data['unit'] ?? '—',
      'position' => $data['position'] ?? '—',
      'category' => $letter->category ?? '',
      'purpose' => $letter->purpose ?? '—',
      'recipient' => $letter->recipient ?? $data['recipient'] ?? '—',
      'previous_recipient' => $letter->previous_recipient ?? null,
      'detail' => in_array($detail, ['', '-'], true) ? '—' : $detail,
      'previous_detail' => ($letter->previous_detail ?? null) === '-' ? '—' : ($letter->previous_detail ?? null),
      'extra' => self::extraFields($letter->category ?? '', $data),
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
      'signature' => $letter->signature ?? null,
      'picked_up_at' => $letter->picked_up_at ?? null,
      'letter_purpose' => $letter->letter_purpose ?? null,
    ];
  }

  /** Isian khusus tiap jenis surat yang perlu ikut diperiksa petugas. */
  private static function extraFields(string $category, array $data): array
  {
    $labels = match ($category) {
      'AK' => ['ttl' => 'Tempat, tanggal lahir', 'department' => 'Jurusan', 'active_date' => 'Aktif sejak'],
      'AKT' => ['class_name' => 'Kelas', 'academic_year' => 'Tahun akademik', 'parent_name' => 'Nama orang tua', 'parent_nip' => 'NIP orang tua', 'parent_rank' => 'Golongan / pangkat', 'parent_institution' => 'Instansi orang tua'],
      'PP' => ['execution_month' => 'Bulan pelaksanaan', 'copies' => 'Tembusan tambahan'],
      'SKA' => ['academic_year' => 'Tahun akademik lulus', 'gender' => 'Jenis kelamin', 'ttl' => 'Tempat, tanggal lahir', 'nik' => 'No. KTP', 'address' => 'Alamat'],
      default => $category !== '' && LetterTemplate::book($category) === 'AKD'
        ? array_diff_key(LetterForm::labels(LetterTemplate::detailKeys($category)), array_flip(['student_name', 'student_nim', 'prodi', 'semester', 'recipient']))
        : [],
    };
    $fields = [];
    foreach ($labels as $key => $label) {
      if (filled($data[$key] ?? null)) {
        $fields[$label] = $key === 'active_date' ? LetterTemplate::longDate($data[$key]) : $data[$key];
      }
    }

    return $fields;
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
