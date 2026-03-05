<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertemuan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kelas_id');
            $table->integer('minggu_ke');
            $table->date('tanggal');
            $table->dateTime('batas_presensi')->nullable();
            $table->boolean('is_open')->default(false);

            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
            $table->index('kelas_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertemuan');
    }
};
