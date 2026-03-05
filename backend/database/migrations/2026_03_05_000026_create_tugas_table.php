<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kelas_id');
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->string('jenis', 50)->default('Tugas');
            $table->dateTime('batas_upload');
            $table->dateTime('batas_keterlambatan')->nullable();
            $table->string('file_pendukung', 255)->nullable();

            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
            $table->index('kelas_id');
            $table->index('batas_upload');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
