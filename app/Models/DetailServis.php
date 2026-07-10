<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailServis extends Model
{
    protected $table = 'detail_servis';

    protected $primaryKey = 'idDetail';

    protected $fillable = [
        'idServis',
        'idJasa',
        'idSparepart',
        'qty',
        'harga',
        'subtotal',
    ];

    public function servis()
    {
        return $this->belongsTo(Servis::class, 'idServis', 'idServis');
    }

    public function jasa()
    {
        return $this->belongsTo(Jasa::class, 'idJasa');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'idSparepart', 'idSparepart');
    }
}