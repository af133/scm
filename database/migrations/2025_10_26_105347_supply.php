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
         Schema::create('supply', function (Blueprint $table) {
            $table->id('id_supply');
            $table->unsignedBigInteger('id_pemasok')->nullable();
            $table->unsignedBigInteger('id_jenis_supply');
            $table->string('nama_supply');
            $table->integer('jumlah');
            $table->date('tanggal_supply');
            $table->string('gambar')->nullable();
            $table->enum('status_konfirmasi', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->timestamps();
            $table->foreign('id_pemasok')->references('id_pemasok')->on('pemasok')->onDelete('cascade');
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supply');
    }
};
