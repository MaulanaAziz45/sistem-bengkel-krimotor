<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mekanik', function (Blueprint $table) {

            $table->id('idMekanik');

            $table->string('nama');
            $table->string('keahlian');
            $table->string('noHP');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mekanik');
    }
};