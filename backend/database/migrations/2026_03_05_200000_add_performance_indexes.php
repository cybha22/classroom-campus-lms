<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presensi', function (Blueprint $table) {
            $table->index('mahasiswa_npm');
            $table->index('status');
        });

        Schema::table('pengumpulan_tugas', function (Blueprint $table) {
            $table->index('mahasiswa_npm');
        });

        Schema::table('nilai', function (Blueprint $table) {
            $table->index('mahasiswa_npm');
        });

        Schema::table('forum_post', function (Blueprint $table) {
            $table->index(['user_id', 'user_type']);
        });
    }

    public function down(): void
    {
        Schema::table('presensi', function (Blueprint $table) {
            $table->dropIndex(['mahasiswa_npm']);
            $table->dropIndex(['status']);
        });

        Schema::table('pengumpulan_tugas', function (Blueprint $table) {
            $table->dropIndex(['mahasiswa_npm']);
        });

        Schema::table('nilai', function (Blueprint $table) {
            $table->dropIndex(['mahasiswa_npm']);
        });

        Schema::table('forum_post', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'user_type']);
        });
    }
};
