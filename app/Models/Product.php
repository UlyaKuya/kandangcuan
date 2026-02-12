<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductPhoto;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'stok'
    ];

    public function photos()
    {
        return $this->hasMany(ProductPhoto::class);
    }
}
