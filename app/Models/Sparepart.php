<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    protected $table = 'sparepart';

    protected $primaryKey = 'idSparepart';

    protected $fillable = [
        'nama',
        'kategori',
        'stok',
        'harga'
    ];

    public function detailServis()
    {
        return $this->hasMany(DetailServis::class, 'idSparepart', 'idSparepart');
    }
}