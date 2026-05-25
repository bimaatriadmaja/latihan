<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'jk',
        'is_bpjs',
        'usia',
        'dokter_id',
    ];

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }
    
    public function rekammedis()
    {
        return $this->hasOne(Rekammedis::class);
    }
}

