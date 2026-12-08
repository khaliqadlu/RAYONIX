<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    protected $fillable = [
        'siswa_id',
        'judul_karya',
        'kategori',
        'deskripsi',
        'link_karya',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
