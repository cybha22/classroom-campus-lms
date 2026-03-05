<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pertemuan_id');
            $table->string('mahasiswa_npm', 20);
            $table->string('status', 20)->default('Hadir');
            $table->dateTime('waktu_presensi')->nullable();

            $table->foreign('pertemuan_id')->references('id')->on('pertemuan')->onDelete('cascade');
            $table->foreign('mahasiswa_npm')->references('npm')->on('mahasiswa')->onDelete('cascade');

            $table->unique(['pertemuan_id', 'mahasiswa_npm']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};
