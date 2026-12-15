<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriAset extends Model
{
    protected $table = 'kategori_aset';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'deskripsi',
    ];
}
