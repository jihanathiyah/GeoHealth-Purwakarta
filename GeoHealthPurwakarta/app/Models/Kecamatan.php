<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $table='kecamatan';

    protected $fillable=[
        'nama',
        'geom'
    ];

    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class,'kecamatan_id');
    }
}
