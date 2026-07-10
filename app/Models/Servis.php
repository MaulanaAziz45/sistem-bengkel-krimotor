<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servis extends Model
{
    protected $table = 'servis';

    protected $primaryKey = 'idServis';

    public $timestamps = true;

    protected $fillable = [
        'idKendaraan',
        'idMekanik',
        'tanggal',
        'keluhan',
        'biayaJasa',
        'totalBiaya',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'idKendaraan', 'idKendaraan');
    }

    public function mekanik()
    {
        return $this->belongsTo(Mekanik::class, 'idMekanik', 'idMekanik');
    }

    public function detailServis()
    {
        return $this->hasMany(DetailServis::class, 'idServis', 'idServis');
    }
}