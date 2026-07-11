<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'idPelanggan';

    protected $fillable = [
        'nama',
        'alamat',
        'noHP',
        'jenis_kerusakan',
        'yang_diperbaiki',
        'harga'
    ];

    public function kendaraan()
    {
        return $this->hasMany(Kendaraan::class, 'idPelanggan', 'idPelanggan');
    }

    public function servis()
    {
        return $this->hasManyThrough(
            Servis::class,
            Kendaraan::class,
            'idPelanggan',
            'idKendaraan',
            'idPelanggan',
            'idKendaraan'
        );
    }
}