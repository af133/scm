<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gaji_pegawai', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pegawai');
            $table->decimal('jumlah_gaji', 15, 2);
            $table->date('tanggal_input');
            $table->timestamps();

            // Jika kamu punya relasi dengan tabel pegawai/user
            // ubah sesuai nama tabelnya
            $table->foreign('id_pegawai')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji_pegawai');
    }
};
