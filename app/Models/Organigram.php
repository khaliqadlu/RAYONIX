<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organigram extends Model
{
    protected $fillable = [
        'jabatan',
        'nama_siswa',
        'rombel',
    ];
}
