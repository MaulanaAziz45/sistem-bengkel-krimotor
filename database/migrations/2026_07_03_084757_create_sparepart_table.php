<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparepart', function (Blueprint $table) {

            $table->id('idSparepart');

            $table->string('nama');
            $table->string('kategori');
            $table->integer('stok');
            $table->double('harga');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart');
    }
};