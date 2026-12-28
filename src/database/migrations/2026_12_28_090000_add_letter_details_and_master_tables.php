<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('users', function (Blueprint $t) {
      $t->string('gender', 20)->nullable()->after('prodi');
      $t->string('birth_place', 100)->nullable()->after('gender');
      $t->date('birth_date')->nullable()->after('birth_place');
      $t->string('nik', 30)->nullable()->after('birth_date');
      $t->text('address')->nullable()->after('nik');
      $t->string('department', 120)->nullable()->after('address');
      $t->string('class_name', 60)->nullable()->after('department');
      $t->unsignedTinyInteger('semester')->nullable()->after('class_name');
      $t->date('active_date')->nullable()->after('semester');
    });

    Schema::create('officials', function (Blueprint $t) {
      $t->id();
      $t->string('role_key', 30); // WAKET_3, KAPRODI
      $t->string('name', 150);
      $t->string('nidn_nip', 60);
      $t->string('position', 150);
      $t->string('institution', 150);
      $t->string('prodi', 150)->nullable();
      $t->boolean('is_active')->default(true);
      $t->timestamps();
      $t->index(['role_key', 'is_active']);
    });

    Schema::create('academic_years', function (Blueprint $t) {
      $t->id();
      $t->string('label', 50)->unique(); // contoh: 2026/2027
      $t->string('term', 20)->nullable(); // Ganjil / Genap
      $t->boolean('is_active')->default(false);
      $t->timestamps();
    });

    Schema::table('letters', function (Blueprint $t) {
      $t->string('recipient', 240)->nullable()->after('purpose');
      $t->json('details')->nullable()->after('detail');
      $t->foreignId('academic_year_id')->nullable()->after('details')->constrained('academic_years')->nullOnDelete();
    });
  }

  public function down(): void
  {
    Schema::table('letters', function (Blueprint $t) {
      $t->dropConstrainedForeignId('academic_year_id');
      $t->dropColumn(['recipient', 'details']);
    });
    Schema::dropIfExists('academic_years');
    Schema::dropIfExists('officials');
    Schema::table('users', function (Blueprint $t) {
      $t->dropColumn([
        'gender',
        'birth_place',
        'birth_date',
        'nik',
        'address',
        'department',
        'class_name',
        'semester',
        'active_date',
      ]);
    });
  }
};