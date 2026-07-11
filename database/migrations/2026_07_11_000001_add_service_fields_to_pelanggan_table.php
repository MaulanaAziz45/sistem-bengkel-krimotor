<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->string('jenis_kerusakan')->nullable()->after('nama');
            $table->string('yang_diperbaiki')->nullable()->after('jenis_kerusakan');
            $table->double('harga')->default(0)->after('yang_diperbaiki');
        });
    }

    public function down(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropColumn(['jenis_kerusakan', 'yang_diperbaiki', 'harga']);
        });
    }
};