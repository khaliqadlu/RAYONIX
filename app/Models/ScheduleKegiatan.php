<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleKegiatan extends Model
{
    protected $fillable = [
        'judul_kegiatan',
        'tanggal',
        'waktu',
        'tempat',
        'status',
    ];
}
