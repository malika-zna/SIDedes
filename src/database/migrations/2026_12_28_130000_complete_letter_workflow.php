<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  private const STATUSES = ['Draft', 'Menunggu Verifikasi', 'Perlu revisi', 'Diproses', 'Terbit', 'Ditolak'];

  public function up(): void
  {
    Schema::table('letters', function (Blueprint $t) {
      // "Perlu revisi" belum ada di daftar status, sehingga tombol Minta revisi selalu gagal.
      $t->enum('status', self::STATUSES)->change();
      $t->string('note', 1000)->nullable()->change();

      $t->string('ref', 20)->nullable()->unique()->after('id');
      $t->text('previous_detail')->nullable()->after('detail');
      $t->string('previous_recipient', 240)->nullable()->after('recipient');
      $t->boolean('is_resubmitted')->default(false)->after('note');
      $t->dateTime('resubmitted_at')->nullable()->after('is_resubmitted');
      $t->dateTime('checked_at')->nullable()->after('resubmitted_at');
      $t->enum('signature', ['Elektronik', 'Basah'])->nullable()->after('issued_at');
      $t->dateTime('picked_up_at')->nullable()->after('signature');
    });

    // Lengkapi nomor pengajuan untuk surat yang sudah ada.
    $counter = [];
    foreach (DB::table('letters')->where('status', '<>', 'Draft')->orderBy('created_at')->get(['id', 'category', 'created_at']) as $letter) {
      $book = in_array($letter->category, ['SK', 'ST', 'SKK'], true) ? 'HRD' : 'AKD';
      $year = (int) substr((string) $letter->created_at, 0, 4);
      $number = $counter["R-{$book}|{$year}"] = ($counter["R-{$book}|{$year}"] ?? 0) + 1;
      DB::table('letters')->where('id', $letter->id)->update(['ref' => sprintf('%s-%d-%03d', $book, $year, $number)]);
    }
    foreach ($counter as $key => $last) {
      [$category, $year] = explode('|', $key);
      DB::table('letter_sequences')->updateOrInsert(['category' => $category, 'year' => $year], ['last_number' => $last]);
    }

    DB::table('officials')->where('institution', 'STIKES Malang')->update(['institution' => 'STIKes Kendedes Malang']);
  }

  public function down(): void
  {
    DB::table('letters')->where('status', 'Perlu revisi')->update(['status' => 'Menunggu Verifikasi']);
    Schema::table('letters', function (Blueprint $t) {
      $t->dropUnique(['ref']);
      $t->dropColumn(['ref', 'previous_detail', 'previous_recipient', 'is_resubmitted', 'resubmitted_at', 'checked_at', 'signature', 'picked_up_at']);
      $t->enum('status', array_values(array_diff(self::STATUSES, ['Perlu revisi'])))->change();
    });
    DB::table('letter_sequences')->whereIn('category', ['R-AKD', 'R-HRD'])->delete();
  }
};
