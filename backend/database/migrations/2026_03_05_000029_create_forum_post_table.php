<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum_post', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kelas_id');
            $table->string('user_id', 20);
            $table->string('user_type', 20);
            $table->text('konten');
            $table->dateTime('created_at');

            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
            $table->index('kelas_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_post');
    }
};
