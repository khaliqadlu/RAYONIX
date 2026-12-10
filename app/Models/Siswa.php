<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'nama',
        'rombel',
        'no_hp',
        'alamat',
        'link_maps',
        'latitude',
        'longitude',
        'foto',
    ];

    public function getNamaLengkapAttribute(): string
    {
        return $this->nama;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function portofolio()
    {
        return $this->hasMany(Portofolio::class);
    }

    public function kasRayon()
    {
        return $this->hasMany(KasRayon::class);
    }

    public function jadwalPiket()
    {
        return $this->hasMany(JadwalPiket::class);
    }
}
