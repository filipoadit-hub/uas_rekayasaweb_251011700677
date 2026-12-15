<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perawatan extends Model
{
    protected $table = 'perawatan';

    protected $fillable = [
        'aset_id',
        'user_id',
        'tanggal_perawatan',
        'kondisi_sebelum',
        'kondisi_sesudah',
        'tindakan',
        'biaya',
    ];
}
