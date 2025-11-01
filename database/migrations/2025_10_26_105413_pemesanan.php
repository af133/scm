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
         Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->string('nama_pelanggan', 100);
            $table->string('no_telp', 100);
            $table->string('alamat', 100);
            $table->timestamp('tanggal_pemesanan')->useCurrent();
            $table->enum('status_pemesanan', ['menunggu', 'diproses', 'dikirim', 'selesai'])->default('menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
