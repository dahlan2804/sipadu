<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penilaian kini dikirim pelapor tamu lewat halaman lacak, sehingga
     * ratings.user_id harus boleh kosong.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            // Instalasi SQLite baru sudah memakai skema final dari migrasi awal.
            return;
        }

        Schema::table('ratings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        DB::statement('ALTER TABLE ratings MODIFY user_id BIGINT UNSIGNED NULL');

        Schema::table('ratings', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::table('ratings')->whereNull('user_id')->delete();

        Schema::table('ratings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        DB::statement('ALTER TABLE ratings MODIFY user_id BIGINT UNSIGNED NOT NULL');

        Schema::table('ratings', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
