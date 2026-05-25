<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekammedis extends Model
{
    protected $fillable = [
        'keluhan',
        'diagnosa',
        'pasien_id',
    ];

    public function pasien()
    {
        return $this->hasOne(Pasien::class);
    }
}
