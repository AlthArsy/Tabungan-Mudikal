<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rekening', function (Blueprint $table) {
            $table->id('id_rekening');
            $table->foreignId('id_siswa')->unique()->constrained('siswa', 'id_siswa')->onDelete('cascade');
            $table->string('username', 255);
            $table->string('email', 255);
            $table->string('password', 255);
            $table->string('saldo')->default('0');
            $table->date('tahun_daftar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekening');
    }
};
