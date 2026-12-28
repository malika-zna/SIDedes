<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/** Catatan perubahan akun, hak akses, konfigurasi, dan template. */
final class AdminLog
{
  /** jenis => [label, ikon] */
  public const KINDS = [
    'invite' => ['Undangan', 'users-green-18'],
    'role' => ['Peran & akses', 'shield-green-18'],
    'config' => ['Konfigurasi surat', 'doc-green-17'],
    'template' => ['Template surat', 'edit-green-16'],
  ];

  public static function write(User $actor, string $kind, string $title, string $subject, array $extra = []): void
  {
    DB::table('admin_logs')->insert($extra + [
      'kind' => $kind, 'title' => $title, 'subject' => $subject,
      'actor_id' => $actor->id, 'actor' => $actor->name, 'actor_role' => $actor->role, 'created_at' => now(),
    ]);
  }
}
