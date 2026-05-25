<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'spesialis',
    ];

    public function pasien()
    {
        return $this->hasMany(Pasien::class);
    }

}

