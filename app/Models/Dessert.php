<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    protected $fillable = [
        'nama_dessert',
        'gambar',
        'komposisi',
        'harga',
        'kategori',
    ];
}