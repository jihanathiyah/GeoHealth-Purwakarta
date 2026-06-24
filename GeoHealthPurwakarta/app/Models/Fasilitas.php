<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'jenis_id',
        'kecamatan_id',
        'alamat',
        'telepon',
        'latitude',
        'longitude',
        'foto'
    ];

    public function jenis()
    {
        return $this->belongsTo(JenisFasilitas::class, 'jenis_id');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }
}
