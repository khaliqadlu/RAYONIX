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
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function portofolio()
    {
        return $this->hasMany(Portofolio::class);
    }
}
