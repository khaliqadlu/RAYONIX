@extends('layouts.app')

@section('title', 'Beranda — RAYONIX Rayon Cisarua 4')

@section('content')
<!-- Hero Banner Deep Navy (#132238) + Foto Rayon -->
<section class="relative bg-[#132238] text-white overflow-hidden">
    <img src="{{ asset('images/hero-rayon.jpg') }}" alt="Foto Rayon Cisarua 4" class="absolute inset-0 w-full h-full object-cover object-center opacity-40">
    <div class="absolute inset-0 bg-gradient-to-b from-[#0B1B36]/80 via-[#132238]/75 to-[#0B1B36]/85"></div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-24 text-center">
        <span class="inline-block text-[11px] font-semibold tracking-widest uppercase bg-blue-900/60 border border-blue-400/30 text-blue-200 px-4 py-1.5 rounded-full mb-5">
            Portal Resmi
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">
            Rayon Cisarua 4
        </h1>
        <p class="text-sm sm:text-base text-slate-300 max-w-xl mx-auto leading-relaxed mb-8">
            Sistem Portal Informasi &amp; Kegiatan Siswa Rayon Cisarua 4. Bersinergi mewujudkan kemandirian, kedisiplinan, dan prestasi akademik.
        </p>
        <a href="{{ route('siswa.index') }}" class="inline-flex items-center gap-2 bg-[#1D4ED8] hover:bg-blue-700 text-white font-semibold text-sm px-6 py-3 rounded-xl shadow-md transition">
            <span>Lihat Profil Siswa</span>
            <span>&rarr;</span>
        </a>
    </div>
</section>

<!-- Bagian Struktur Organisasi -->
<section id="organigram" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <p class="text-[11px] font-bold tracking-widest text-[#1D4ED8] uppercase mb-1">Kepengurusan Aktif</p>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Struktur Organisasi</h2>
    </div>

    <div class="flex flex-col items-center">
        <!-- Slot 1: Ketua Rayon -->
        @if ($ketua)
        <div class="w-60 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 text-center relative">
            <div class="w-11 h-11 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-900 text-sm">{{ $ketua->nama_siswa }}</h3>
            <p class="text-[10px] font-bold tracking-wider text-[#1D4ED8] uppercase mt-1">{{ $ketua->jabatan }}</p>
            <p class="text-xs text-slate-500 mt-0.5">{{ $ketua->rombel }}</p>

            @if (auth()->check() && auth()->user()->role === 'ps')
            <button type="button" onclick="document.getElementById('modal-org-{{ $ketua->id }}').showModal()" class="mt-3 text-[11px] font-semibold text-[#1D4ED8] bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-lg transition">
                Edit Pengurus
            </button>
            @endif
        </div>
        @endif

        <!-- Garis Penghubung Vertikal -->
        <div class="w-0.5 h-8 bg-slate-300"></div>

        <!-- Slot 2: Wakil Ketua -->
        @if ($wakil)
        <div class="w-60 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 text-center relative">
            <div class="w-11 h-11 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-900 text-sm">{{ $wakil->nama_siswa }}</h3>
            <p class="text-[10px] font-bold tracking-wider text-[#1D4ED8] uppercase mt-1">{{ $wakil->jabatan }}</p>
            <p class="text-xs text-slate-500 mt-0.5">{{ $wakil->rombel }}</p>

            @if (auth()->check() && auth()->user()->role === 'ps')
            <button type="button" onclick="document.getElementById('modal-org-{{ $wakil->id }}').showModal()" class="mt-3 text-[11px] font-semibold text-[#1D4ED8] bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-lg transition">
                Edit Pengurus
            </button>
            @endif
        </div>
        @endif

        <!-- Garis Cabang ke Sekretaris & Bendahara -->
        <div class="w-0.5 h-6 bg-slate-300"></div>
        <div class="hidden sm:block w-64 h-0.5 bg-slate-300"></div>

        <!-- Slot 3 & 4: Sekretaris dan Bendahara -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8 mt-0 sm:mt-0">
            @foreach ([$sekretaris, $bendahara] as $slot)
            @if ($slot)
            <div class="flex flex-col items-center">
                <div class="hidden sm:block w-0.5 h-6 bg-slate-300"></div>
                <div class="w-60 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 text-center mt-4 sm:mt-0">
                    <div class="w-11 h-11 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">{{ $slot->nama_siswa }}</h3>
                    <p class="text-[10px] font-bold tracking-wider text-[#1D4ED8] uppercase mt-1">{{ $slot->jabatan }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $slot->rombel }}</p>

                    @if (auth()->check() && auth()->user()->role === 'ps')
                    <button type="button" onclick="document.getElementById('modal-org-{{ $slot->id }}').showModal()" class="mt-3 text-[11px] font-semibold text-[#1D4ED8] bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-lg transition">
                        Edit Pengurus
                    </button>
                    @endif
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>

    <!-- Modal Edit Organigram (Khusus PS) -->
    @if (auth()->check() && auth()->user()->role === 'ps')
    @foreach ($organigrams as $item)
    <dialog id="modal-org-{{ $item->id }}" class="rounded-2xl p-0 w-full max-w-md shadow-xl border border-slate-200">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-900 text-base">Edit {{ $item->jabatan }}</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form action="{{ route('organigram.update', $item->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pengurus</label>
                    <input type="text" name="nama_siswa" value="{{ $item->nama_siswa }}" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rombel</label>
                    <input type="text" name="rombel" value="{{ $item->rombel }}" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#1D4ED8] hover:bg-blue-800 rounded-xl">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </dialog>
    @endforeach
    @endif
</section>

<!-- Bagian Pembimbing Siswa -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="mb-6">
        <p class="text-[11px] font-bold tracking-widest text-[#1D4ED8] uppercase mb-1">Sosok Pembimbing</p>
        <h2 class="text-2xl font-extrabold text-slate-900">Pembimbing Siswa</h2>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex flex-col md:flex-row items-center md:items-start gap-8">
        <!-- Foto Pembimbing -->
        <div class="w-48 h-56 rounded-2xl bg-slate-100 shrink-0 border border-slate-200 overflow-hidden">
            <img src="{{ asset('images/pembimbing.jpg') }}" alt="Mr. Endang Setiawan S.Pd" class="w-full h-full object-cover object-top">
        </div>

        <!-- Profil Pembimbing -->
        <div class="flex-1">
            <h3 class="text-xl font-bold text-slate-900">Mr. Endang Setiawan S.Pd</h3>
            <p class="text-xs font-semibold text-[#1D4ED8] mt-0.5">Pembimbing Siswa Rayon Cisarua 4</p>
            <p class="text-xs text-slate-500 mt-1">NIP. 19820412 201001 1 005</p>

            <div class="mt-4 bg-slate-100/80 border border-slate-200/70 rounded-xl p-4">
                <p class="text-xs sm:text-sm italic text-slate-700 leading-relaxed">
                    &ldquo;Rayon Cisarua 4 bukan hanya wadah koordinasi siswa, tetapi ruang pembinaan karakter yang tangguh, menjunjung tinggi sopan santun, serta mendorong kolaborasi positif antar-jurusan di lingkungan sekolah.&rdquo;
                </p>
                <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mt-2">&mdash; Pesan Motivasi Utama</p>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-6 text-xs text-slate-600">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>endangsetiawan@smkwikrama.sch.id</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>+62 857-1234-5678</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection