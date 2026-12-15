<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    protected $table = 'aset';

    protected $fillable = [
        'kode_aset',
        'nama_aset',
        'kategori_aset_id',
        'lokasi_id',
        'merk',
        'tahun_perolehan',
        'kondisi',
        'status',
        'foto',
        'keterangan',
    ];
}
