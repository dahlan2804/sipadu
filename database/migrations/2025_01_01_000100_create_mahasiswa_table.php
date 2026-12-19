<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Profil akademik mahasiswa, terhubung satu-satu dengan tabel users.
     */
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('nim', 20)->unique();
            $table->string('nama');
            $table->string('program_studi')->default('Teknik Informatika');
            $table->string('jenjang', 5)->default('S1');
            $table->year('angkatan');
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->index('program_studi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
