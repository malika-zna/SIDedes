<?php

use App\Support\LetterTemplate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('letter_templates', function (Blueprint $t) {
      $t->string('code', 5)->primary();
      $t->enum('book', ['AKD', 'HRD']);
      $t->string('name', 120);
      $t->string('heading', 150);
      $t->string('number_code', 20)->unique();
      $t->enum('signer', ['WAKET_3', 'KAPRODI', 'KETUA']);
      $t->enum('signature', ['Keduanya', 'Elektronik', 'Basah'])->default('Keduanya');
      $t->enum('layout', ['keterangan', 'permohonan'])->default('keterangan');
      $t->json('content');
      $t->enum('status', ['Aktif', 'Draf'])->default('Draf');
      $t->unsignedSmallInteger('position')->default(100);
      $t->string('updated_by')->nullable();
      $t->timestamps();
    });

    Schema::create('invitations', function (Blueprint $t) {
      $t->id();
      $t->string('name');
      $t->string('email')->unique();
      $t->enum('role', ['MAHASISWA', 'BAAK', 'HRD', 'ADMIN']);
      $t->string('nim', 48)->nullable();
      $t->string('prodi')->nullable();
      $t->char('token_hash', 64)->unique();
      $t->foreignId('invited_by')->nullable()->constrained('users')->nullOnDelete();
      $t->dateTime('sent_at');
      $t->dateTime('expires_at');
      $t->dateTime('accepted_at')->nullable();
      $t->timestamps();
    });

    Schema::create('admin_logs', function (Blueprint $t) {
      $t->id();
      $t->string('kind', 20)->index(); // role, invite, config, template
      $t->string('title', 150);
      $t->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
      $t->string('actor');
      $t->string('actor_role', 20);
      $t->string('subject');
      $t->string('subject_detail')->nullable();
      $t->string('before')->nullable();
      $t->string('after')->nullable();
      $t->string('note', 500)->nullable();
      $t->unsignedBigInteger('ref_id')->nullable();
      $t->dateTime('created_at');
    });

    Schema::create('settings', function (Blueprint $t) {
      $t->string('key', 60)->primary();
      $t->string('value');
    });

    // Data pegawai yang pernah dicatat HRD, dipakai untuk mengisi formulir otomatis.
    Schema::create('employees', function (Blueprint $t) {
      $t->id();
      $t->string('employee_id', 50)->nullable()->unique();
      $t->string('name', 180)->index();
      $t->string('unit', 150);
      $t->string('position', 150);
      $t->timestamps();
    });

    Schema::table('officials', function (Blueprint $t) {
      $t->string('substitute_name', 150)->nullable()->after('is_active');
      $t->string('substitute_nidn', 60)->nullable()->after('substitute_name');
      $t->boolean('use_substitute')->default(false)->after('substitute_nidn');
    });

    Schema::table('letters', function (Blueprint $t) {
      // Isi surat saat diterbitkan, supaya perubahan template tidak mengubah surat lama.
      $t->longText('document')->nullable()->after('pdf_base64');
    });

    foreach (array_values(LetterTemplate::defaults()) as $order => $template) {
      DB::table('letter_templates')->insert(LetterTemplate::toRow($template) + [
        'position' => $order + 1, 'updated_by' => 'Bawaan sistem', 'created_at' => now(), 'updated_at' => now(),
      ]);
    }

    // Lengkapi data dari surat yang sudah ada.
    foreach (DB::table('letters')->orderBy('created_at')->get(['id', 'category', 'status', 'purpose', 'recipient', 'subject', 'detail', 'details']) as $letter) {
      $letter->details_data = json_decode((string) $letter->details, true) ?: [];
      if ($letter->status === 'Terbit') {
        DB::table('letters')->where('id', $letter->id)->update(['document' => json_encode(LetterTemplate::document($letter), JSON_UNESCAPED_UNICODE)]);
      }
      if (filled($letter->subject) && filled($letter->details_data['employee_id'] ?? null)) {
        DB::table('employees')->insertOrIgnore([
          'employee_id' => $letter->details_data['employee_id'], 'name' => $letter->subject,
          'unit' => $letter->details_data['unit'] ?? '-', 'position' => $letter->details_data['position'] ?? '-', 'created_at' => now(), 'updated_at' => now(),
        ]);
      }
    }
  }

  public function down(): void
  {
    Schema::table('letters', fn(Blueprint $t) => $t->dropColumn('document'));
    Schema::table('officials', fn(Blueprint $t) => $t->dropColumn(['substitute_name', 'substitute_nidn', 'use_substitute']));
    foreach (['employees', 'settings', 'admin_logs', 'invitations', 'letter_templates'] as $table) {
      Schema::dropIfExists($table);
    }
  }
};
