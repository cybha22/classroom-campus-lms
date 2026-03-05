<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('silabus_id');
            $table->string('nama_file', 100);
            $table->string('file_path', 255);

            $table->foreign('silabus_id')->references('id')->on('silabus')->onDelete('cascade');
            $table->index('silabus_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};
