<?php

namespace Tests\Feature;

use App\Models\JadwalPiket;
use App\Models\KasRayon;
use App\Models\Organigram;
use App\Models\Portofolio;
use App\Models\SaldoRayon;
use App\Models\ScheduleKegiatan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RayonixTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_bersih_dan_halaman_guest_berjalan_normal(): void
    {
        $this->seed();

        // Hanya akun inti (ps + bendahara), 4 slot organigram, dan saldo awal 0
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('siswas', 0);
        $this->assertDatabaseCount('portofolios', 0);
        $this->assertDatabaseCount('organigrams', 4);
        $this->assertDatabaseCount('jadwal_pikets', 0);
        $this->assertDatabaseCount('schedule_kegiatans', 0);
        $this->assertDatabaseCount('saldo_rayons', 1);
        $this->assertDatabaseCount('kas_rayons', 0);
        $this->assertEquals(0, SaldoRayon::first()->total_saldo);

        $this->get('/')->assertStatus(200)->assertSee('Rayon Cisarua 4');
        $this->get('/login')->assertStatus(200)->assertSee('Masuk ke RAYONIX');
        $this->get('/register')->assertStatus(200)->assertSee('Daftar Akun Siswa');
        $this->get('/siswa')->assertStatus(200);
        $this->get('/jadwal')->assertStatus(200)->assertSee('Jadwal Piket & Schedule Rayon');
        $this->get('/kas')->assertStatus(200)->assertSee('Uang Kas Rayon');

        // Guest tidak boleh mengakses halaman privat
        $this->get('/profil-saya')->assertRedirect('/login');
        $this->get('/kas/history')->assertRedirect('/login');
    }

    public function test_register_boleh_spasi_dan_validasi_bahasa_indonesia(): void
    {
        // Uji pesan error bahasa Indonesia jika password kurang dari 8 karakter
        $fail = $this->post('/register', [
            'username' => 'Khaliq Adlu',
            'nis' => '12511017',
            'nama' => 'Khaliq Adlu',
            'password' => '123',
            'password_confirmation' => '123',
        ]);
        $fail->assertSessionHasErrors('password');
        $this->assertStringContainsString('minimal 8 karakter', session('errors')->first('password'));

        Storage::fake('public');

        // Registrasi dengan spasi pada username & nama
        $response = $this->post('/register', [
            'username' => 'Khaliq Adlu',
            'nis' => '12511017',
            'nama' => 'Khaliq Adlu',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/profil-saya');
        $this->assertAuthenticated();

        $user = User::where('username', 'Khaliq Adlu')->first();
        $this->assertNotNull($user);
        $this->assertEquals('siswa', $user->role);

        $siswa = Siswa::where('user_id', $user->id)->first();
        $this->assertNotNull($siswa);
        $this->assertEquals('12511017', $siswa->nis);

        // Update biodata + upload foto
        $foto = UploadedFile::fake()->image('pasfoto.jpg');
        $this->put('/profil-saya', [
            'nama' => 'Khaliq Adlu',
            'rombel' => 'PPLG XI-4',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Cisarua No. 99',
            'link_maps' => 'https://maps.google.com/?q=Cisarua',
            'foto' => $foto,
        ])->assertRedirect('/profil-saya');

        $siswa->refresh();
        $this->assertEquals('PPLG XI-4', $siswa->rombel);
        $this->assertNotNull($siswa->foto);
        Storage::disk('public')->assertExists($siswa->foto);

        // Tambah & hapus portofolio
        $this->post('/portofolio', [
            'judul_karya' => 'Aplikasi Absensi',
            'kategori' => 'Web App',
            'deskripsi' => 'Sistem absensi rayon sederhana',
            'link_karya' => 'https://github.com/khaliq/absensi',
        ])->assertRedirect('/profil-saya');

        $karya = Portofolio::where('siswa_id', $siswa->id)->first();
        $this->assertNotNull($karya);
        $this->delete('/portofolio/' . $karya->id)->assertRedirect('/profil-saya');
        $this->assertDatabaseMissing('portofolios', ['id' => $karya->id]);

        // Siswa tidak boleh akses kas history / kas store
        $this->get('/kas/history')->assertStatus(403);
        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Test',
            'jenis' => 'masuk',
            'nominal' => 10000,
        ])->assertStatus(403);
    }

    public function test_ps_kelola_organigram_jadwal_piket_dan_agenda(): void
    {
        $this->seed();

        $this->post('/login', [
            'username' => 'pembimbing',
            'password' => 'password',
        ])->assertRedirect('/');

        $ketua = Organigram::where('jabatan', 'Ketua Rayon')->first();
        $this->put('/organigram/' . $ketua->id, [
            'nama_siswa' => 'Budi Santoso',
            'rombel' => 'PPLG XII-1',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('organigrams', [
            'id' => $ketua->id,
            'nama_siswa' => 'Budi Santoso',
            'rombel' => 'PPLG XII-1',
        ]);

        // Tambah & hapus piket
        $this->post('/jadwal-piket', [
            'hari' => 'Senin',
            'nama_siswa' => 'Siswa Baru Piket',
        ])->assertRedirect('/jadwal');

        $piket = JadwalPiket::where('nama_siswa', 'Siswa Baru Piket')->first();
        $this->assertNotNull($piket);

        $this->delete('/jadwal-piket/' . $piket->id)->assertRedirect('/jadwal');
        $this->assertDatabaseMissing('jadwal_pikets', ['id' => $piket->id]);

        // Tambah, ubah status, & hapus agenda
        $this->post('/agenda', [
            'judul_kegiatan' => 'Rapat Evaluasi Akhir Bulan',
            'tanggal' => '2026-12-28',
            'waktu' => '19:30 - 21:00 WIB',
            'tempat' => 'Ruang Rayon Cisarua 4',
            'status' => 'Mendatang',
        ])->assertRedirect('/jadwal');

        $agenda = ScheduleKegiatan::where('judul_kegiatan', 'Rapat Evaluasi Akhir Bulan')->first();
        $this->assertNotNull($agenda);

        $this->put('/agenda/' . $agenda->id, [
            'status' => 'Selesai',
        ])->assertRedirect('/jadwal');
        $this->assertEquals('Selesai', $agenda->fresh()->status);

        $this->delete('/agenda/' . $agenda->id)->assertRedirect('/jadwal');
        $this->assertDatabaseMissing('schedule_kegiatans', ['id' => $agenda->id]);
    }

    public function test_bendahara_catat_kas_history_filter_hapus_dan_export_excel(): void
    {
        $this->seed();

        $saldoAwal = SaldoRayon::first()->total_saldo;

        $this->post('/login', [
            'username' => 'bendahara',
            'password' => 'password',
        ])->assertRedirect('/');

        // Catat pemasukan
        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Iuran Tambahan',
            'jenis' => 'masuk',
            'nominal' => 150000,
        ])->assertRedirect('/kas');

        $this->assertEquals($saldoAwal + 150000, SaldoRayon::first()->total_saldo);

        // Catat pengeluaran
        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Beli Spidol',
            'jenis' => 'keluar',
            'nominal' => 50000,
        ])->assertRedirect('/kas');

        $this->assertEquals($saldoAwal + 100000, SaldoRayon::first()->total_saldo);

        // History & filter
        $this->get('/kas/history?bulan=' . now()->month . '&tahun=' . now()->year)
            ->assertStatus(200)
            ->assertSee('Iuran Tambahan')
            ->assertSee('Beli Spidol');

        // Export Excel
        $exportResponse = $this->get('/kas/export');
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString(
            'laporan-kas-rayon-cisarua-4.xlsx',
            $exportResponse->headers->get('content-disposition')
        );

        // Hapus transaksi pengeluaran & cek saldo kembali bertambah
        $kasKeluar = KasRayon::where('keterangan', 'Beli Spidol')->first();
        $this->delete('/kas/' . $kasKeluar->id)->assertRedirect('/kas/history');
        $this->assertEquals($saldoAwal + 150000, SaldoRayon::first()->total_saldo);
    }
}
