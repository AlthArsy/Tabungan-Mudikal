<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->string('nis', 10)->unique();
            $table->string('nama');
            $table->string('jurusan');
            // $table->string()
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};