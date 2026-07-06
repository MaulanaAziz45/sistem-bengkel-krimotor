<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id('idKendaraan');

            $table->unsignedBigInteger('idPelanggan');

            $table->string('noPolisi');
            $table->string('merk');
            $table->string('tipe');
            $table->integer('tahun');

            $table->timestamps();

            $table->foreign('idPelanggan')
                  ->references('idPelanggan')
                  ->on('pelanggan')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};