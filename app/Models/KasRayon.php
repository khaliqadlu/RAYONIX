<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasRayon extends Model
{
    protected $fillable = [
        'tanggal',
        'keterangan',
        'jenis',
        'nominal',
        'diinput_oleh',
    ];
}
