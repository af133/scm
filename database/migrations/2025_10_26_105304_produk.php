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
       Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->string('nama_produk', 100);
            $table->integer('stok')->default(0);
            $table->decimal('harga', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->integer('promo')->nullable();
            $table->string('gambar')->nullable(); 
            $table->enum('status_konfirmasi', ['pending', 'disetujui'])->default('pending');
            $table->unsignedBigInteger('id_supply')->nullable(); 
            $table->foreign('id_supply')->references('id_supply')->on('supply')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
