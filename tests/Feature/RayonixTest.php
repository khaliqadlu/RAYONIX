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

        $this->get('/profil-saya')->assertRedirect('/login');
        $this->get('/kas/history')->assertRedirect('/login');
    }

    public function test_register_boleh_spasi_koordinat_peta_dan_validasi_bahasa_indonesia(): void
    {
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

        // Update biodata + koordinat Leaflet + foto
        $foto = UploadedFile::fake()->image('pasfoto.jpg');
        $this->put('/profil-saya', [
            'nama' => 'Khaliq Adlu',
            'rombel' => 'PPLG XI-4',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Cisarua No. 99',
            'link_maps' => 'https://maps.google.com/?q=Cisarua',
            'latitude' => '-6.64512345',
            'longitude' => '106.84312345',
            'foto' => $foto,
        ])->assertRedirect('/profil-saya');

        $siswa->refresh();
        $this->assertEquals('PPLG XI-4', $siswa->rombel);
        $this->assertEquals('-6.64512345', $siswa->latitude);
        $this->assertEquals('106.84312345', $siswa->longitude);
        $this->assertNotNull($siswa->foto);
        Storage::disk('public')->assertExists($siswa->foto);

        // Halaman detail menampilkan koordinat peta & tombol Google Maps
        $this->get('/siswa/'.$siswa->id)
            ->assertOk()
            ->assertSee('https://www.google.com/maps?q=-6.64512345,106.84312345');

        // Tambah & hapus portofolio
        $this->post('/portofolio', [
            'judul_karya' => 'Aplikasi Absensi',
            'kategori' => 'Web App',
            'deskripsi' => 'Sistem absensi rayon sederhana',
            'link_karya' => 'https://github.com/khaliq/absensi',
        ])->assertRedirect('/profil-saya');

        $karya = Portofolio::where('siswa_id', $siswa->id)->first();
        $this->assertNotNull($karya);
        $this->delete('/portofolio/'.$karya->id)->assertRedirect('/profil-saya');
        $this->assertDatabaseMissing('portofolios', ['id' => $karya->id]);

        // Siswa tidak boleh akses kas history / kas store
        $this->get('/kas/history')->assertStatus(403);
        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Test',
            'jenis' => 'masuk',
            'siswa_id' => $siswa->id,
            'bulan_tagihan' => now()->format('Y-m'),
            'nominal' => 10000,
        ])->assertStatus(403);
    }

    public function test_ps_kelola_organigram_jadwal_piket_multiselect_dan_agenda(): void
    {
        $this->seed();

        $siswa1 = Siswa::create(['nis' => '12511001', 'nama' => 'Ahmad Rizki', 'rombel' => 'PPLG XI-1']);
        $siswa2 = Siswa::create(['nis' => '12511002', 'nama' => 'Dimas Pratama', 'rombel' => 'TJKT XI-2']);

        $this->post('/login', [
            'username' => 'pembimbing',
            'password' => 'password',
        ])->assertRedirect('/');

        $ketua = Organigram::where('jabatan', 'Ketua Rayon')->first();
        $this->put('/organigram/'.$ketua->id, [
            'nama_siswa' => 'Budi Santoso',
            'rombel' => 'PPLG XII-1',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('organigrams', [
            'id' => $ketua->id,
            'nama_siswa' => 'Budi Santoso',
            'rombel' => 'PPLG XII-1',
        ]);

        // Multi-select tambah piket
        $this->post('/jadwal-piket', [
            'hari' => 'Senin',
            'siswa_id' => [$siswa1->id, $siswa2->id],
        ])->assertRedirect('/jadwal');

        $this->assertDatabaseCount('jadwal_pikets', 2);

        // Cegah duplikat siswa yang sama di hari yang sama
        $this->post('/jadwal-piket', [
            'hari' => 'Senin',
            'siswa_id' => [$siswa1->id],
        ])->assertRedirect('/jadwal')->assertSessionHas('error');

        $this->assertDatabaseCount('jadwal_pikets', 2);

        $this->get('/jadwal')->assertOk()->assertSee('Ahmad Rizki')->assertSee('Dimas Pratama');

        $piket = JadwalPiket::where('siswa_id', $siswa1->id)->first();
        $this->delete('/jadwal-piket/'.$piket->id)->assertRedirect('/jadwal');
        $this->assertDatabaseMissing('jadwal_pikets', ['id' => $piket->id]);

        // Agenda
        $this->post('/agenda', [
            'judul_kegiatan' => 'Rapat Evaluasi Akhir Bulan',
            'tanggal' => '2026-12-28',
            'waktu' => '19:30 - 21:00 WIB',
            'tempat' => 'Ruang Rayon Cisarua 4',
            'status' => 'Mendatang',
        ])->assertRedirect('/jadwal');

        $agenda = ScheduleKegiatan::where('judul_kegiatan', 'Rapat Evaluasi Akhir Bulan')->first();
        $this->assertNotNull($agenda);

        $this->put('/agenda/'.$agenda->id, ['status' => 'Selesai'])->assertRedirect('/jadwal');
        $this->assertEquals('Selesai', $agenda->fresh()->status);

        $this->delete('/agenda/'.$agenda->id)->assertRedirect('/jadwal');
        $this->assertDatabaseMissing('schedule_kegiatans', ['id' => $agenda->id]);
    }

    public function test_bendahara_catat_kas_petty_cash_per_siswa_struk_dan_export_excel(): void
    {
        $this->seed();
        Storage::fake('public');

        $siswa1 = Siswa::create(['nis' => '12511001', 'nama' => 'Ahmad Rizki', 'rombel' => 'PPLG XI-1']);
        $siswa2 = Siswa::create(['nis' => '12511002', 'nama' => 'Budi Santoso', 'rombel' => 'PPLG XI-2']);

        $bulanTagihan = now()->format('Y-m');

        $this->post('/login', [
            'username' => 'bendahara',
            'password' => 'password',
        ])->assertRedirect('/');

        // Catat pemasukan siswa 1
        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'masuk',
            'siswa_id' => $siswa1->id,
            'bulan_tagihan' => $bulanTagihan,
            'keterangan' => 'Iuran Bulanan',
            'nominal' => 150000,
        ])->assertRedirect('/kas');

        $kasMasuk = KasRayon::where('siswa_id', $siswa1->id)->first();
        $this->assertEquals(0, $kasMasuk->saldo_awal);
        $this->assertEquals(150000, $kasMasuk->saldo_akhir);
        $this->assertEquals(150000, SaldoRayon::first()->total_saldo);

        // Cegah pembayaran ganda di bulan yang sama
        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'masuk',
            'siswa_id' => $siswa1->id,
            'bulan_tagihan' => $bulanTagihan,
            'nominal' => 150000,
        ])->assertSessionHasErrors('siswa_id');

        // Catat pengeluaran dengan bukti struk
        $struk = UploadedFile::fake()->image('struk.jpg');
        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'keluar',
            'keterangan' => 'Beli Spidol',
            'nominal' => 50000,
            'bukti_struk' => $struk,
        ])->assertRedirect('/kas');

        $kasKeluar = KasRayon::where('keterangan', 'Beli Spidol')->first();
        $this->assertEquals(150000, $kasKeluar->saldo_awal);
        $this->assertEquals(100000, $kasKeluar->saldo_akhir);
        $this->assertNotNull($kasKeluar->bukti_struk);
        Storage::disk('public')->assertExists($kasKeluar->bukti_struk);
        $this->assertEquals(100000, SaldoRayon::first()->total_saldo);

        // Cek status sudah bayar & belum bayar di /kas
        $this->get('/kas')
            ->assertOk()
            ->assertSee('Sudah Bayar: 1')
            ->assertSee('Belum Bayar: 1')
            ->assertSee('Lihat Struk');

        // History & filter
        $this->get('/kas/history?bulan='.now()->month.'&tahun='.now()->year)
            ->assertStatus(200)
            ->assertSee('Iuran Bulanan')
            ->assertSee('Beli Spidol');

        // Export Excel
        $exportResponse = $this->get('/kas/export');
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString(
            'laporan-kas-rayon-cisarua-4.xlsx',
            $exportResponse->headers->get('content-disposition')
        );

        // Hapus pengeluaran & cek saldo kembali bertambah serta file struk ikut terhapus
        $pathStruk = $kasKeluar->bukti_struk;
        $this->delete('/kas/'.$kasKeluar->id)->assertRedirect('/kas/history');
        $this->assertEquals(150000, SaldoRayon::first()->total_saldo);
        Storage::disk('public')->assertMissing($pathStruk);
    }

    public function test_detail_kontak_siswa_hanya_terlihat_oleh_pengguna_login(): void
    {
        $this->seed();

        $siswa = Siswa::create([
            'nis' => '12511099',
            'nama' => 'Siti Aminah',
            'rombel' => 'PPLG XI-1',
            'no_hp' => '081200001111',
            'alamat' => 'Jl. Rahasia No. 1',
            'link_maps' => 'https://maps.google.com/?q=Rahasia',
        ]);

        $this->get('/siswa')
            ->assertOk()
            ->assertSee('Detail kontak disembunyikan')
            ->assertDontSee('081200001111')
            ->assertDontSee('Jl. Rahasia No. 1');

        $this->get('/siswa/'.$siswa->id)
            ->assertOk()
            ->assertSee('Detail kontak disembunyikan')
            ->assertDontSee('081200001111')
            ->assertDontSee('Jl. Rahasia No. 1');

        $this->actingAs(User::where('username', 'pembimbing')->first());

        $this->get('/siswa/'.$siswa->id)
            ->assertOk()
            ->assertSee('081200001111')
            ->assertSee('Jl. Rahasia No. 1');
    }

    public function test_kas_menolak_transaksi_yang_membuat_saldo_minus(): void
    {
        $this->seed();
        $siswa = Siswa::create(['nis' => '12511088', 'nama' => 'Dewi Lestari', 'rombel' => 'DKV XI-1']);
        $this->actingAs(User::where('username', 'bendahara')->first());

        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Beli Barang',
            'jenis' => 'keluar',
            'nominal' => 1000,
        ])->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('kas_rayons', 0);
        $this->assertEquals(0, SaldoRayon::first()->total_saldo);

        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Iuran Masuk',
            'jenis' => 'masuk',
            'siswa_id' => $siswa->id,
            'bulan_tagihan' => now()->format('Y-m'),
            'nominal' => 100000,
        ])->assertRedirect('/kas');

        $this->post('/kas', [
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Beli Perlengkapan',
            'jenis' => 'keluar',
            'nominal' => 80000,
        ])->assertRedirect('/kas');

        $this->assertEquals(20000, SaldoRayon::first()->total_saldo);

        $pemasukan = KasRayon::where('keterangan', 'Iuran Masuk')->first();
        $this->delete('/kas/'.$pemasukan->id)
            ->assertRedirect('/kas/history')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kas_rayons', ['id' => $pemasukan->id]);
        $this->assertEquals(20000, SaldoRayon::first()->total_saldo);
    }
}
