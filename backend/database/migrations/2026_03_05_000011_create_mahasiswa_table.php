<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->string('npm', 20)->primary();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('no_telp', 20)->nullable();
            $table->string('password', 255);
            $table->string('foto', 255)->nullable();
            $table->unsignedBigInteger('prodi_id')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('prodi_id')->references('id')->on('program_studi')->onDelete('set null');
            $table->index('prodi_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
