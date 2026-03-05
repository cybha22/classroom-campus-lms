<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kelas', 10);
            $table->unsignedBigInteger('mata_kuliah_id');
            $table->string('dosen_nip', 20);
            $table->unsignedBigInteger('tahun_ajaran_id');
            $table->unsignedBigInteger('ruangan_id')->nullable();
            $table->string('hari', 10);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->char('mode', 1)->default('O');
            $table->integer('kapasitas')->default(40);

            $table->foreign('mata_kuliah_id')->references('id')->on('mata_kuliah')->onDelete('cascade');
            $table->foreign('dosen_nip')->references('nip')->on('dosen')->onDelete('cascade');
            $table->foreign('tahun_ajaran_id')->references('id')->on('tahun_ajaran')->onDelete('cascade');
            $table->foreign('ruangan_id')->references('id')->on('ruangan')->onDelete('set null');

            $table->index('mata_kuliah_id');
            $table->index('dosen_nip');
            $table->index('tahun_ajaran_id');
            $table->index('ruangan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
