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
        Schema::create('detail_servis', function (Blueprint $table) {

            $table->id('idDetail');

            // Relasi ke transaksi servis
            $table->unsignedBigInteger('idServis');

            // Bisa memilih jasa
            $table->unsignedBigInteger('idJasa')->nullable();

            // Bisa memilih sparepart
            $table->unsignedBigInteger('idSparepart')->nullable();

            // Jumlah barang
            $table->integer('qty')->default(1);

            // Harga item
            $table->double('harga');

            // Total item
            $table->double('subtotal');

            $table->timestamps();

            $table->foreign('idServis')
                ->references('idServis')
                ->on('servis')
                ->onDelete('cascade');

            $table->foreign('idJasa')
                ->references('id')
                ->on('jasas')
                ->onDelete('cascade');

            $table->foreign('idSparepart')
                ->references('idSparepart')
                ->on('sparepart')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_servis');
    }
};