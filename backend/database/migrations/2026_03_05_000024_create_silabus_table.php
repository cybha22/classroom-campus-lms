<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('silabus', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kelas_id');
            $table->integer('minggu_ke');
            $table->text('capaian_pembelajaran')->nullable();
            $table->text('rencana_pembelajaran')->nullable();
            $table->string('mode', 10)->default('Offline');

            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
            $table->index('kelas_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('silabus');
    }
};
