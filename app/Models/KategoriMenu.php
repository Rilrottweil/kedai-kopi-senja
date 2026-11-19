<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriMenu extends Model
{
    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
    ];
}
