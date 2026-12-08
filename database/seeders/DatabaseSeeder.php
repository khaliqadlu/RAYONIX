<?php

namespace Database\Seeders;

use App\Models\Organigram;
use App\Models\SaldoRayon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun pengurus inti untuk login awal
        User::create([
            'username' => 'pembimbing',
            'password' => Hash::make('password'),
            'role' => 'ps',
        ]);

        User::create([
            'username' => 'bendahara',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
        ]);

        // 4 slot tetap organigram rayon (bisa diubah oleh PS)
        $jabatan = ['Ketua Rayon', 'Wakil Ketua', 'Sekretaris', 'Bendahara'];
        foreach ($jabatan as $item) {
            Organigram::create([
                'jabatan' => $item,
                'nama_siswa' => 'Belum Diisi',
                'rombel' => '-',
            ]);
        }

        // Saldo awal kas rayon
        SaldoRayon::create([
            'total_saldo' => 0,
        ]);
    }
}
