<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mekanik extends Model
{
    protected $table = 'mekanik';

    protected $primaryKey = 'idMekanik';

    protected $fillable = [
        'nama',
        'keahlian',
        'noHP'
    ];

    public function servis()
    {
        return $this->hasMany(Servis::class, 'idMekanik', 'idMekanik');
    }
}