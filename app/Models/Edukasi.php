<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Edukasi extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'paket',
        'tanggal_kunjungan',
    ];
}
