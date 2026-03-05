<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tugas_id');
            $table->string('mahasiswa_npm', 20);
            $table->string('file_path', 255);
            $table->dateTime('waktu_kirim');
            $table->string('status', 20)->default('Terkirim');

            $table->foreign('tugas_id')->references('id')->on('tugas')->onDelete('cascade');
            $table->foreign('mahasiswa_npm')->references('npm')->on('mahasiswa')->onDelete('cascade');

            $table->unique(['tugas_id', 'mahasiswa_npm']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
    }
};
