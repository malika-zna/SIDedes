<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\LetterIssuer;
use App\Support\PortalSampleData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Surat contoh supaya setiap halaman ada isinya saat dicoba di laptop. Jangan dijalankan di server kampus.
 * Jalankan setelah PortalUserSeeder: php artisan db:seed --class=ContohSuratSeeder
 */
class ContohSuratSeeder extends Seeder
{
  public function run(): void
  {
    if (app()->environment('production')) {
      $this->command?->error('Data contoh tidak boleh dimasukkan ke server production.');
      return;
    }
    $main = User::where('email', 'mahasiswa@example.test')->first();
    $hrd = User::where('email', 'hrd@example.test')->first();
    $baak = User::where('email', 'baak@example.test')->first();
    if (!$main || !$hrd || !$baak) {
      $this->command?->error('Jalankan PortalUserSeeder terlebih dahulu.');
      return;
    }

    foreach (['AKD', 'HRD'] as $book) {
      // Dibalik agar surat terlama mendapat nomor paling kecil.
      foreach (array_reverse(PortalSampleData::rows($book), true) as $index => $row) {
        $id = PortalSampleData::id($book, $index);
        if (DB::table('letters')->where('id', $id)->exists()) {
          continue;
        }
        // "Nadia Putri" pada data contoh diganti akun mahasiswa yang bisa dipakai login.
        $owner = $book === 'HRD' ? $hrd : ($row[1] === 'Nadia Putri' ? $main : $this->student($row[1], $index));
        $this->letter($id, $book, $row, $owner, $book === 'HRD' ? $hrd : $baak);
      }
    }
  }

  private function student(string $name, int $index): User
  {
    return User::firstOrCreate(['email' => Str::slug($name, '.') . '@example.test'], [
      'name' => $name, 'password' => Hash::make(Str::random(32)), 'role' => 'MAHASISWA',
      'nim' => sprintf('2301019%02d', $index), 'prodi' => 'S1 Keperawatan',
    ]);
  }

  private function letter(string $id, string $book, array $row, User $owner, User $officer): void
  {
    [$category, $name, $purpose, $recipient, $detail, $status, $days, $signature, $picked, $extra, $note] = $row;
    $created = now()->subDays($days)->subHours(2);

    DB::transaction(function () use ($id, $book, $category, $name, $purpose, $recipient, $detail, $status, $signature, $picked, $extra, $note, $owner, $officer, $created) {
      $details = PortalSampleData::details($book, $owner->name, $extra);
      if ($book === 'AKD') {
        $details['student_nim'] = $owner->nim;
      }
      DB::table('letters')->insert([
        'id' => $id, 'ref' => LetterIssuer::reference($category), 'owner_id' => $owner->id, 'category' => $category,
        'status' => $status === 'Terbit' ? 'Diproses' : $status, 'purpose' => $purpose, 'recipient' => $recipient,
        'subject' => $book === 'HRD' ? $name : null, 'detail' => $detail, 'details' => json_encode($details, JSON_UNESCAPED_UNICODE),
        'note' => $note, 'reviewed_by' => $status === 'Menunggu Verifikasi' ? null : $officer->id,
        'checked_at' => $status === 'Menunggu Verifikasi' ? null : $created->copy()->addHour(), 'created_at' => $created, 'updated_at' => $created,
      ]);
      if ($book === 'HRD') {
        DB::table('employees')->insertOrIgnore(['name' => $name, 'created_at' => $created, 'updated_at' => $created] + $extra);
      }
      $this->log($id, $owner, 'Mengajukan surat', $created);
      if ($status === 'Perlu revisi') {
        $this->log($id, $officer, 'Meminta revisi surat', $created->copy()->addHour());
      } elseif ($status !== 'Menunggu Verifikasi') {
        $this->log($id, $officer, 'Menyetujui verifikasi', $created->copy()->addHour());
      }
      if ($status === 'Terbit') {
        $issued = $created->copy()->addHours(2);
        $changes = LetterIssuer::issue(DB::table('letters')->where('id', $id)->first(), $officer->id, $signature);
        DB::table('letters')->where('id', $id)->update(['issued_at' => $issued, 'picked_up_at' => $picked ? $issued->copy()->addHours(3) : null] + $changes);
        $this->log($id, $officer, $book === 'HRD' ? 'Menerbitkan surat kepegawaian' : 'Menerbitkan surat akademik', $issued);
        if ($picked) {
          $this->log($id, $officer, 'Mencatat pengambilan surat', $issued->copy()->addHours(3));
        }
      }
    });
  }

  private function log(string $id, User $actor, string $action, $time): void
  {
    DB::table('letter_activity')->insert(['actor_id' => $actor->id, 'actor' => $actor->name, 'letter_id' => $id, 'action' => $action, 'created_at' => $time]);
  }
}
