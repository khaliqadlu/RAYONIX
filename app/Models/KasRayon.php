<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasRayon extends Model
{
    protected $fillable = [
        'siswa_id',
        'tanggal',
        'bulan_tagihan',
        'keterangan',
        'jenis',
        'nominal',
        'saldo_awal',
        'saldo_akhir',
        'bukti_struk',
        'diinput_oleh',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
