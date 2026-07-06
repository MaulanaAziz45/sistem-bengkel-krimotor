<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_servis', function (Blueprint $table) {

            $table->id('idDetail');

            $table->unsignedBigInteger('idServis');
            $table->unsignedBigInteger('idSparepart');

            $table->integer('qty');

            // Sesuai UML
            $table->double('biayaJasa');
            $table->double('subtotal');

            $table->timestamps();

            $table->foreign('idServis')
                  ->references('idServis')
                  ->on('servis')
                  ->onDelete('cascade');

            $table->foreign('idSparepart')
                  ->references('idSparepart')
                  ->on('sparepart')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_servis');
    }
};