<?php

namespace App\Support;

/** Helper tampilan untuk halaman mahasiswa (tautan, label status, dan riwayat pengajuan). */
final class MahasiswaUi
{
  public static function url(string $path, array $query = []): string
  {
    return BaakUi::url($path, $query, 'MAHASISWA');
  }

  public static function letterUrl(string $id, string $action = ''): string
  {
    $keep = BaakUi::isPreview() && request()->boolean('resubmitted') ? ['resubmitted' => 1] : [];

    return self::url("/letters/{$id}" . ($action === '' ? '' : "/{$action}"), $keep);
  }

  /** Atribut tombol unduh. Data contoh tidak punya berkas PDF. */
  public static function download(string $id): array
  {
    return BaakUi::isPreview()
      ? ['data-unavailable' => 'Ini data contoh, jadi belum ada PDF yang bisa diunduh']
      : ['href' => route('letters.pdf', $id)];
  }

  /** Status versi panjang pada halaman rincian: [label, warna, ikon]. */
  public static function statusBadge(string $status): array
  {
    return match ($status) {
      'Terbit' => ['Terbit', 'green', 'check-success-18'],
      'Perlu revisi' => ['Perlu revisi', 'red', 'info-red-17'],
      'Ditolak' => ['Ditolak', 'red', 'info-red-17'],
      'Diverifikasi' => ['Diverifikasi', 'blue', 'info-blue-17'],
      'Draft' => ['Draf', 'soft', null],
      default => ['Menunggu verifikasi', 'amber', 'clock-amber-14'],
    };
  }

  /**
   * Riwayat status dari catatan letter_activity, ditambah tahap yang sedang dan akan berjalan.
   * Setiap tahap: title, text, tone (done|amber|blue|red|green|next), icon, current.
   */
  public static function timeline(object $letter, iterable $activity): array
  {
    $labels = [
      'Mengajukan surat' => 'Pengajuan dikirim',
      'Menyetujui verifikasi' => 'Pengajuan diperiksa BAAK',
      'Meminta revisi surat' => 'BAAK meminta revisi',
      'Mengirim ulang perbaikan surat' => 'Perbaikan dikirim ulang',
      'Menolak surat' => 'Pengajuan ditolak',
      'Menerbitkan surat akademik' => 'Surat diterbitkan',
      'Menyetujui penerbitan' => 'Surat diterbitkan',
    ];
    $status = BaakUi::status($letter->status ?? null);

    $steps = [];
    foreach ($activity as $event) {
      if (isset($labels[$event->action])) {
        $icon = $event->action === 'Meminta revisi surat' ? 'info-blue-17' : 'check-success-18';
        $steps[] = self::step($labels[$event->action], BaakUi::dateTime($event->created_at), 'done', $icon);
      }
    }
    if ($status !== 'Draft' && ($steps[0]['title'] ?? null) !== 'Pengajuan dikirim') {
      array_unshift($steps, self::step('Pengajuan dikirim', BaakUi::dateTime($letter->created_at ?? null)));
    }

    $next = self::step('Surat diterbitkan', 'Surat akan tersedia untuk diunduh setelah diterbitkan', 'next', 'download-muted-18');

    return match ($status) {
      'Terbit' => self::finish($steps, 'Surat diterbitkan', $letter->issued_at ?? null, 'green', 'download-success-18'),
      'Ditolak' => self::finish($steps, 'Pengajuan ditolak', null, 'red', 'info-red-17'),
      'Perlu revisi' => [
        ...self::finish($steps, 'BAAK meminta revisi', null, 'blue', 'info-blue-17'),
        self::step('Surat belum diterbitkan', 'BAAK akan memeriksa kembali pengajuan setelah Anda mengirim perbaikan', 'next', 'download-muted-18'),
      ],
      'Diverifikasi' => [...$steps, self::step('Surat sedang disiapkan', 'Pengajuan sudah diverifikasi dan menunggu penerbitan', 'blue', 'info-blue-17', true), $next],
      'Draft' => [self::step('Draf belum dikirim', 'Lengkapi formulir lalu kirim agar BAAK bisa memeriksanya', 'amber', 'clock-amber-18', true), $next],
      default => [...$steps, self::step('Menunggu verifikasi BAAK', 'Pengajuan masuk antrean pemeriksaan', 'amber', 'clock-amber-18', true), $next],
    };
  }

  /** Menandai tahap terakhir sebagai status saat ini (dibuat dulu bila belum tercatat). */
  private static function finish(array $steps, string $title, mixed $time, string $tone, string $icon): array
  {
    $last = array_key_last($steps);
    if ($last === null || $steps[$last]['title'] !== $title) {
      $steps[] = self::step($title, BaakUi::dateTime($time));
      $last = array_key_last($steps);
    }
    $steps[$last] = ['tone' => $tone, 'icon' => $icon, 'current' => true] + $steps[$last];

    return $steps;
  }

  private static function step(string $title, string $text, string $tone = 'done', string $icon = 'check-success-18', bool $current = false): array
  {
    return compact('title', 'text', 'tone', 'icon', 'current');
  }
}
