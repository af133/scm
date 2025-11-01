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
        Schema::create('fitur_prediksi_po', function (Blueprint $table) {
            $table->id('id_fitur');
            $table->date('tanggal');
            $table->unsignedBigInteger('id_produk');
            $table->float('lag_1')->nullable();
            $table->float('lag_3')->nullable();
            $table->float('lag_7')->nullable();
            $table->float('lag_14')->nullable();
            $table->float('rolling_mean_7')->nullable();
            $table->float('rolling_std_7')->nullable();
            $table->float('rolling_mean_14')->nullable();
            $table->float('rolling_std_14')->nullable();
            $table->timestamps();
            $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
