@extends('layouts.app')

@section('title', 'Lengkapi Profil & Portofolio Siswa — RAYONIX')

@section('content')
@php
    $profilLengkap = $siswa->rombel && $siswa->no_hp && $siswa->alamat;

    // Daftar jumlah rombel per jurusan (tingkat X, XI, XII)
    $jurusanList = [
        'PPLG' => ['X' => 4, 'XI' => 5, 'XII' => 5],
        'TJKT' => ['X' => 4, 'XI' => 3, 'XII' => 3],
        'DKV'  => ['X' => 3, 'XI' => 3, 'XII' => 3],
        'MPLB' => ['X' => 2, 'XI' => 1, 'XII' => 2],
        'PMN'  => ['X' => 2, 'XI' => 2, 'XII' => 2],
        'KLN'  => ['X' => 2, 'XI' => 2, 'XII' => 2],
        'HTL'  => ['X' => 1, 'XI' => 2, 'XII' => 1],
    ];

    $semuaRombel = [];
    foreach ($jurusanList as $jurusan => $tingkatan) {
        foreach ($tingkatan as $tingkat => $jumlah) {
            for ($i = 1; $i <= $jumlah; $i++) {
                $semuaRombel[$jurusan][] = "$jurusan $tingkat-$i";
            }
        }
    }
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-xs mb-2">
            <span class="bg-blue-100 text-[#1D4ED8] font-bold px-2.5 py-0.5 rounded-full text-[10px] uppercase tracking-wider">Akun Siswa</span>
            <span class="text-slate-400">&bull;</span>
            <span class="text-slate-500">Tahun Ajaran 2025/2026</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Lengkapi Profil &amp; Portofolio Siswa</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Isi data diri Anda agar nama, kontak, dan karya Anda dapat diverifikasi oleh Pembimbing Siswa dan tampil di direktori rayon Cisarua 4.
        </p>
    </div>

    <!-- Banner Status -->
    <div class="bg-blue-50/80 border border-blue-200 rounded-2xl p-4 sm:p-5 mb-8 flex items-start justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-[#1D4ED8] text-white flex items-center justify-center shrink-0 text-sm font-bold">i</div>
            <div>
                <h2 class="text-sm font-bold text-slate-900">
                    {{ $profilLengkap ? 'Biodata Profil Anda Sudah Lengkap' : 'Profil Anda Belum Lengkap' }}
                </h2>
                <p class="text-xs text-slate-600 mt-0.5">
                    Silakan lengkapi biodata diri dan portofolio karya Anda. Data ini diperlukan untuk pencatatan presensi, pembagian jadwal piket rayon, dan validasi kompetensi kejuruan.
                </p>
            </div>
        </div>
        <span class="shrink-0 text-[11px] font-bold px-3 py-1 rounded-full {{ $profilLengkap ? 'bg-emerald-100 text-emerald-700' : 'bg-white text-[#1D4ED8] border border-blue-200' }}">
            {{ $profilLengkap ? 'Lengkap' : 'Wajib Diisi' }}
        </span>
    </div>

    <!-- 2 Kolom Utama -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri: Biodata Diri -->
        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#1D4ED8] flex items-center justify-center text-xs font-bold">1</span>
                    <span>Biodata Diri</span>
                </h3>
                <span class="text-[11px] font-semibold text-slate-400">LANGKAH 1/2</span>
            </div>

            <form action="{{ route('siswa.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Upload Pas Foto -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Profil Formal</label>
                    <div class="bg-slate-50 border border-dashed border-slate-300 rounded-xl p-5 text-center">
                        @if ($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Pas Foto" class="w-20 h-20 rounded-full object-cover mx-auto mb-3 border border-slate-200">
                        @else
                            <div class="w-11 h-11 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                        @endif
                        <p class="text-xs font-bold text-slate-800">Unggah Pas Foto Siswa</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 mb-3">Format JPG/PNG, ukuran maks. 2MB (Background Biru/Merah disarankan)</p>
                        <input type="file" name="foto" accept="image/png,image/jpeg,image/jpg" class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-white file:text-slate-700 hover:file:bg-slate-100">
                    </div>
                </div>

                <div>
                    <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Siswa</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $siswa->nama) }}" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-semibold text-slate-700">Nomor Induk Siswa (NIS)</label>
                        <span class="text-[10px] font-semibold bg-blue-50 text-[#1D4ED8] px-2 py-0.5 rounded-md">Terdaftar</span>
                    </div>
                    <input type="text" value="{{ $siswa->nis }}" readonly class="w-full px-3.5 py-2.5 text-sm bg-slate-100 text-slate-500 border border-slate-200 rounded-xl cursor-not-allowed">
                </div>

                <div>
                    <label for="rombel" class="block text-xs font-semibold text-slate-700 mb-1">Rombel (Rombongan Belajar)</label>
                    <select id="rombel" name="rombel" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                        <option value="">Pilih Rombel...</option>
                        @foreach ($semuaRombel as $jurusan => $daftar)
                            <optgroup label="{{ $jurusan }}">
                                @foreach ($daftar as $r)
                                    <option value="{{ $r }}" {{ old('rombel', $siswa->rombel) === $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                        @if ($siswa->rombel && !collect($semuaRombel)->flatten()->contains($siswa->rombel))
                            <option value="{{ $siswa->rombel }}" selected>{{ $siswa->rombel }}</option>
                        @endif
                    </select>
                </div>

                <div>
                    <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" placeholder="contoh: 6281234567890" required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    <p class="text-[11px] text-slate-400 mt-1">Digunakan untuk konfirmasi kehadiran piket dan grup koordinasi rayon.</p>
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Domisili Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="3" placeholder="Nama jalan, RT/RW, kelurahan, kecamatan, kabupaten/kota..." required class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">{{ old('alamat', $siswa->alamat) }}</textarea>
                </div>

                <!-- Peta Interaktif Leaflet.js -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800">Titik Koordinat Rumah (Peta)</label>
                            <p class="text-[11px] text-slate-400">Klik peta atau geser pin untuk menandai lokasi rumah.</p>
                        </div>
                        <button type="button" onclick="ambilLokasiSaya()" class="inline-flex items-center gap-1.5 bg-blue-50 hover:bg-blue-100 text-[#1D4ED8] border border-blue-200 text-xs font-semibold px-3 py-1.5 rounded-xl transition shrink-0">
                            <span>Gunakan Lokasi Saya Saat Ini</span>
                        </button>
                    </div>

                    <div id="map-edit" class="w-full h-64 rounded-xl border border-slate-200 z-10"></div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="latitude" class="block text-[11px] font-semibold text-slate-600 mb-1">Latitude</label>
                            <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $siswa->latitude) }}" readonly placeholder="-6.645000" class="w-full px-3 py-2 text-xs bg-white text-slate-600 border border-slate-200 rounded-xl">
                        </div>
                        <div>
                            <label for="longitude" class="block text-[11px] font-semibold text-slate-600 mb-1">Longitude</label>
                            <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $siswa->longitude) }}" readonly placeholder="106.843000" class="w-full px-3 py-2 text-xs bg-white text-slate-600 border border-slate-200 rounded-xl">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="link_maps" class="block text-xs font-semibold text-slate-700 mb-1">Tautan Titik Lokasi Rumah (Google Maps)</label>
                    <input type="url" id="link_maps" name="link_maps" value="{{ old('link_maps', $siswa->link_maps) }}" placeholder="https://maps.app.goo.gl/..." class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    <p class="text-[11px] text-slate-400 mt-1">Petunjuk: Buka Google Maps &gt; Cari rumah Anda &gt; Bagikan / Salin Tautan.</p>
                </div>

                <button type="submit" class="w-full bg-[#1D4ED8] hover:bg-blue-800 text-white font-semibold text-sm py-2.5 rounded-xl transition shadow-sm">
                    Simpan Biodata Diri
                </button>
            </form>
        </div>

        <!-- Kolom Kanan: Portofolio Karya -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <h3 class="font-bold text-slate-900 text-sm">Portofolio &amp; Sertifikat</h3>
                    <span class="text-[11px] font-semibold bg-blue-50 text-[#1D4ED8] px-3 py-1 rounded-lg">
                        {{ $siswa->portofolio->count() }} Data Tersimpan
                    </span>
                </div>

                @if ($siswa->portofolio->isEmpty())
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-xl p-6 text-center mb-6">
                        <p class="text-sm font-bold text-slate-800">Belum Ada Karya atau Sertifikat</p>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Tambahkan karya proyek, desain, konten, atau sertifikat lomba/pelatihan yang pernah Anda raih.
                        </p>
                        <div class="flex items-center justify-center gap-2 mt-3 flex-wrap">
                            <span class="text-[10px] bg-white border border-slate-200 text-slate-500 px-2.5 py-1 rounded-md">Sertifikat Lomba</span>
                            <span class="text-[10px] bg-white border border-slate-200 text-slate-500 px-2.5 py-1 rounded-md">Web / Mobile App</span>
                            <span class="text-[10px] bg-white border border-slate-200 text-slate-500 px-2.5 py-1 rounded-md">Desain / UI/UX</span>
                        </div>
                    </div>
                @else
                    <div class="space-y-3 mb-6">
                        @foreach ($siswa->portofolio as $karya)
                            <div class="border border-slate-200 rounded-xl p-4 flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-sm text-slate-900">{{ $karya->judul_karya }}</h4>
                                        <span class="text-[10px] font-bold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full">{{ $karya->kategori }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">{{ $karya->deskripsi }}</p>
                                    @if ($karya->link_karya)
                                        <a href="{{ $karya->link_karya }}" target="_blank" class="inline-block text-xs font-semibold text-[#1D4ED8] hover:underline mt-1.5">
                                            Lihat Tautan Karya &#8599;
                                        </a>
                                    @endif
                                </div>
                                <form action="{{ route('portofolio.destroy', $karya->id) }}" method="POST" onsubmit="return confirm('Hapus karya portofolio ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-semibold px-2 py-1 rounded-lg hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Formulir Tambah Karya / Sertifikat -->
                <div class="bg-slate-50/70 border border-slate-200/80 rounded-xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#1D4ED8]"></span>
                            <span>Tambah Karya / Sertifikat Baru</span>
                        </h4>
                        <span class="text-[11px] text-slate-400">Item #{{ $siswa->portofolio->count() + 1 }}</span>
                    </div>

                    <form action="{{ route('portofolio.store') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <div>
                            <label for="judul_karya" class="block text-xs font-semibold text-slate-700 mb-1">Judul Karya / Nama Sertifikat</label>
                            <input type="text" id="judul_karya" name="judul_karya" placeholder="contoh: Juara 1 Lomba Desain / WarTol" required class="w-full px-3.5 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                            <select id="kategori" name="kategori" required class="w-full px-3.5 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Kategori...</option>
                                <option value="Sertifikat Lomba">Sertifikat Lomba</option>
                                <option value="Sertifikat Pelatihan">Sertifikat Pelatihan / Kursus</option>
                                <option value="Karya Desain">Karya Desain / Poster</option>
                                <option value="Web App">Web App</option>
                                <option value="UI/UX">UI/UX</option>
                                <option value="Mobile App">Mobile App</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                            <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan detail karya atau pencapaian sertifikat Anda..." required class="w-full px-3.5 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>

                        <div>
                            <label for="link_karya" class="block text-xs font-semibold text-slate-700 mb-1">Tautan Karya / Sertifikat (Opsional)</label>
                            <input type="url" id="link_karya" name="link_karya" placeholder="https://... (boleh dikosongkan jika tidak ada)" class="w-full px-3.5 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <button type="submit" class="w-full bg-[#1D4ED8] hover:bg-blue-800 text-white font-semibold text-sm py-2.5 rounded-xl transition shadow-sm">
                            Simpan Data Ini
                        </button>
                    </form>
                </div>

                <p class="text-[11px] text-slate-400 mt-4 flex items-center gap-1.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Setiap karya yang disimpan akan otomatis terdaftar pada katalog portofolio rayon dan ditinjau oleh instruktur kejuruan.</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Bar Bawah -->
    <div class="mt-8 bg-white rounded-2xl border border-slate-200/80 px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-xs text-slate-500">Data Anda disimpan dengan aman di server SMK Wikrama Bogor</p>
        <div class="flex items-center gap-3">
            <a href="{{ route('siswa.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 border border-slate-200 px-4 py-2 rounded-xl transition">
                Lewati Sementara
            </a>
            <a href="{{ route('siswa.show', $siswa->id) }}" class="text-xs font-semibold bg-[#1D4ED8] hover:bg-blue-800 text-white px-4 py-2 rounded-xl transition">
                Lihat Profil Saya
            </a>
        </div>
    </div>
</div>

<!-- Leaflet.js CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const defaultLat = {{ old('latitude', $siswa->latitude) ?: -6.645 }};
    const defaultLng = {{ old('longitude', $siswa->longitude) ?: 106.843 }};

    const mapEdit = L.map('map-edit').setView([defaultLat, defaultLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapEdit);

    const markerEdit = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(mapEdit);

    function setKoordinat(lat, lng) {
        document.getElementById('latitude').value = Number(lat).toFixed(8);
        document.getElementById('longitude').value = Number(lng).toFixed(8);
    }

    markerEdit.on('dragend', function (e) {
        const pos = e.target.getLatLng();
        setKoordinat(pos.lat, pos.lng);
    });

    mapEdit.on('click', function (e) {
        markerEdit.setLatLng(e.latlng);
        setKoordinat(e.latlng.lat, e.latlng.lng);
    });

    function ambilLokasiSaya() {
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung fitur lokasi GPS.');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                mapEdit.setView([lat, lng], 17);
                markerEdit.setLatLng([lat, lng]);
                setKoordinat(lat, lng);
            },
            function () {
                alert('Gagal mengambil lokasi. Pastikan izin lokasi di browser sudah aktif.');
            }
        );
    }
</script>
@endsection

