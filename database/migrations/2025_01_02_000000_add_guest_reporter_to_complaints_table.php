<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pelaporan tanpa akun: pengaduan boleh tidak memiliki user_id,
     * identitas pelapor tamu disimpan pada kolom reporter_*.
     */
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('reporter_name', 120)->nullable()->after('user_id');
            $table->string('reporter_nim', 30)->nullable()->after('reporter_name');
            $table->string('reporter_email', 150)->nullable()->after('reporter_nim');

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->index('reporter_email');
        });
    }

    public function down(): void
    {
        // Pengaduan tanpa akun tidak dapat dipetakan kembali ke kolom user_id NOT NULL.
        DB::table('complaints')->whereNull('user_id')->delete();

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['reporter_email']);
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['reporter_name', 'reporter_nim', 'reporter_email']);
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
