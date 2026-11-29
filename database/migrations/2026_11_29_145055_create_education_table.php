<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // P13 Latihan 1: data pendidikan untuk halaman /education (di-cache).
    // Nama tabel "education" mengikuti aturan Laravel (education tidak dijamakkan).
    public function up(): void
    {
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->string('institution', 150);           // nama sekolah / kampus
            $table->string('major', 150)->nullable();     // jurusan / program studi
            $table->unsignedSmallInteger('start_year');
            $table->unsignedSmallInteger('end_year')->nullable();   // null = sekarang
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
