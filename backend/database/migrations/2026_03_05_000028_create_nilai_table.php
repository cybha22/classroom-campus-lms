<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tugas_id');
            $table->string('mahasiswa_npm', 20);
            $table->decimal('nilai', 5, 2)->default(0);
            $table->string('jenis', 50)->default('Tugas');

            $table->foreign('tugas_id')->references('id')->on('tugas')->onDelete('cascade');
            $table->foreign('mahasiswa_npm')->references('npm')->on('mahasiswa')->onDelete('cascade');

            $table->unique(['tugas_id', 'mahasiswa_npm']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
