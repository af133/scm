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
    {Schema::create('forecasting', function (Blueprint $table) {
    $table->id('id_forecasting');
    $table->date('tanggal_prediksi');
    $table->unsignedBigInteger('id_produk');
    $table->float('jumlah_prediksi');
    $table->timestamps();
    $table->foreign('id_produk')
          ->references('id_produk')
          ->on('produk')
          ->onDelete('cascade');
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecasting');
    }
};
