<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('password');
            $t->enum('role', ['MAHASISWA', 'BAAK', 'HRD', 'ADMIN']);
            $t->string('nim', 48)->nullable()->unique();
            $t->string('prodi')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('letter_sequences', function (Blueprint $t) {
            $t->string('category', 5);
            $t->unsignedSmallInteger('year');
            $t->unsignedBigInteger('last_number');
            $t->primary(['category', 'year']);
        });
        Schema::create('letters', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignId('owner_id')->constrained('users');
            $t->string('category', 5);
            $t->enum('status', ['Draft', 'Menunggu Verifikasi', 'Diproses', 'Terbit', 'Ditolak']);
            $t->string('purpose', 240);
            $t->string('subject', 180)->nullable();
            $t->text('detail');
            $t->string('note', 500)->nullable();
            $t->foreignId('reviewed_by')->nullable()->constrained('users');
            $t->foreignId('issued_by')->nullable()->constrained('users');
            $t->string('number')->nullable()->unique();
            $t->char('token_hash', 64)->nullable()->unique();
            $t->dateTime('issued_at')->nullable();
            $t->longText('pdf_base64')->nullable();
            $t->timestamps();
            $t->index(['category', 'status', 'created_at']);
            $t->index(['owner_id', 'created_at']);
        });
        Schema::create('letter_activity', function (Blueprint $t) {
            $t->id();
            $t->foreignId('actor_id')->constrained('users');
            $t->string('actor');
            $t->foreignUuid('letter_id')->constrained('letters');
            $t->string('action', 80);
            $t->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_activity');
        Schema::dropIfExists('letters');
        Schema::dropIfExists('letter_sequences');
        Schema::dropIfExists('users');
    }
};
