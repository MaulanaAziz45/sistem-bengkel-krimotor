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
        'noHP'
    ];

    public function kendaraan()
    {
        return $this->hasMany(Kendaraan::class, 'idPelanggan', 'idPelanggan');
    }
}