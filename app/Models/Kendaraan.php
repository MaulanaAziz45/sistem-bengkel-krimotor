<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';

    protected $primaryKey = 'idKendaraan';

    protected $fillable = [
        'idPelanggan',
        'noPolisi',
        'merk',
        'tipe',
        'tahun'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'idPelanggan', 'idPelanggan');
    }

    public function servis()
    {
        return $this->hasMany(Servis::class, 'idKendaraan', 'idKendaraan');
    }
}