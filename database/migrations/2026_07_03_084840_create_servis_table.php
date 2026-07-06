<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis', function (Blueprint $table) {

            $table->id('idServis');

            $table->unsignedBigInteger('idKendaraan');
            $table->unsignedBigInteger('idMekanik');

            $table->date('tanggal');
            $table->string('keluhan');
            $table->double('biayaJasa');
            $table->double('totalBiaya')->default(0);

            $table->timestamps();

            $table->foreign('idKendaraan')
                  ->references('idKendaraan')
                  ->on('kendaraan')
                  ->onDelete('cascade');

            $table->foreign('idMekanik')
                  ->references('idMekanik')
                  ->on('mekanik')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};