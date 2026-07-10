<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jasa extends Model
{
    protected $table = 'jasas';

    protected $fillable = [
        'nama_jasa',
        'kategori',
        'harga',
    ];

    public function detailServis()
    {
        return $this->hasMany(DetailServis::class, 'idJasa', 'id');
    }
}