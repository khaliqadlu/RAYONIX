@extends('layouts.app')

@section('title', 'Profil Siswa — RAYONIX')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header & Search -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-[11px] font-bold tracking-widest text-[#1D4ED8] uppercase mb-1">Direktori Anggota</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Profil Siswa Rayon Cisarua 4</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Klik salah satu siswa untuk melihat detail kontak, lokasi rumah, dan portofolio karya.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if (auth()->check() && auth()->user()->role === 'siswa')
                <a href="{{ route('siswa.edit') }}" class="inline-flex items-center gap-2 bg-[#1D4ED8] hover:bg-blue-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    <span>+ Lengkapi Profil &amp; Portofolio</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Form Pencarian -->
    <form action="{{ route('siswa.index') }}" method="GET" class="mb-8 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari berdasarkan nama siswa, NIS, atau rombel..."
                class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <button type="submit" class="bg-[#0B1B36] hover:bg-slate-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition">
            Cari Siswa
        </button>
        @if ($search)
            <a href="{{ route('siswa.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold px-4 py-2.5 rounded-xl text-center transition">
                Reset
            </a>
        @endif
    </form>

    <!-- Grid Kartu Siswa -->
    @if ($siswas->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <p class="text-sm font-semibold text-slate-700">Data siswa tidak ditemukan.</p>
            <p class="text-xs text-slate-400 mt-1">Coba kata kunci pencarian lain atau daftar akun siswa baru.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($siswas as $siswa)
                @php
                    $waNumber = $siswa->no_hp ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $siswa->no_hp)) : null;
                @endphp

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                    <div class="flex items-start gap-4">
                        <div class="relative shrink-0">
                            @if ($siswa->foto)
                                <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama }}" class="w-14 h-14 rounded-full object-cover border border-slate-200">
                            @else
                                <div class="w-14 h-14 rounded-full bg-blue-100 text-[#1D4ED8] flex items-center justify-center font-bold text-lg border border-blue-200">
                                    {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                                </div>
                            @endif
                            <span class="w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full absolute bottom-0 right-0"></span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-900 text-base truncate">{{ $siswa->nama }}</h3>
                            <p class="text-xs text-slate-500">NIS: {{ $siswa->nis }}</p>
                            <span class="inline-block mt-1.5 text-[11px] font-semibold bg-blue-50 text-[#1D4ED8] px-2.5 py-0.5 rounded-full">
                                {{ $siswa->rombel ?: 'Rombel belum diisi' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-xs text-slate-500">{{ $siswa->portofolio->count() }} Karya Portofolio</span>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="document.getElementById('modal-siswa-{{ $siswa->id }}').showModal()" class="text-xs font-semibold bg-[#1D4ED8] hover:bg-blue-800 text-white px-3.5 py-1.5 rounded-lg transition">
                                Lihat Detail
                            </button>
                            <a href="{{ route('siswa.show', $siswa->id) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition">
                                Halaman
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail Profil Siswa (Sesuai Desain Gambar 5) -->
                <dialog id="modal-siswa-{{ $siswa->id }}" class="rounded-2xl p-0 w-full max-w-4xl shadow-2xl border border-slate-200 overflow-hidden">
                    <div class="bg-white grid grid-cols-1 md:grid-cols-12">
                        <!-- Kolom Kiri: Biodata & Kontak -->
                        <div class="md:col-span-5 p-6 sm:p-7 border-b md:border-b-0 md:border-r border-slate-100 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-col items-center text-center">
                                    <div class="relative mb-3">
                                        @if ($siswa->foto)
                                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama }}" class="w-24 h-24 rounded-full object-cover border-2 border-slate-200">
                                        @else
                                            <div class="w-24 h-24 rounded-full bg-blue-100 text-[#1D4ED8] flex items-center justify-center font-extrabold text-3xl border-2 border-blue-200">
                                                {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="w-4 h-4 bg-emerald-500 border-2 border-white rounded-full absolute bottom-1 right-1"></span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900">{{ $siswa->nama }}</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">NIS: {{ $siswa->nis }}</p>
                                    <span class="mt-2 inline-block text-[11px] font-bold bg-blue-50 text-[#1D4ED8] px-3 py-1 rounded-full">
                                        {{ $siswa->rombel ?: 'Belum ada rombel' }}
                                    </span>
                                </div>

                                @auth
                                <div class="mt-6 bg-slate-50 border border-slate-200/70 rounded-2xl p-4 space-y-4 text-xs">
                                    <div>
                                        <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-1">Alamat Rumah</p>
                                        <p class="text-slate-700 font-medium flex items-start gap-1.5">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span>{{ $siswa->alamat ?: 'Alamat belum dilengkapi' }}</span>
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-1">Tautan Lokasi</p>
                                        @if ($siswa->link_maps)
                                            <a href="{{ $siswa->link_maps }}" target="_blank" rel="noopener noreferrer" class="text-[#1D4ED8] font-semibold hover:underline inline-flex items-center gap-1">
                                                <span>Buka Lokasi di Google Maps</span>
                                                <span>&#8599;</span>
                                            </a>
                                        @else
                                            <span class="text-slate-400 italic">Tautan Google Maps belum tersedia</span>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-1">No HP / WhatsApp</p>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-slate-800 font-semibold">{{ $siswa->no_hp ?: '-' }}</span>
                                            @if ($waNumber)
                                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-semibold px-2.5 py-1 rounded-lg transition">
                                                    Hubungi
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="mt-6 bg-slate-50 border border-dashed border-slate-300 rounded-2xl p-4 text-xs">
                                    <p class="font-semibold text-slate-700 mb-1">Detail kontak disembunyikan</p>
                                    <p class="text-slate-500 leading-relaxed">Masuk ke akun RAYONIX untuk melihat alamat, nomor WhatsApp, dan tautan lokasi siswa ini.</p>
                                </div>
                                @endauth
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-400">Status Anggota Rayon</span>
                                <span class="font-bold text-[#1D4ED8]">AKTIF &mdash; CISARUA 4</span>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Portofolio Siswa -->
                        <div class="md:col-span-7 p-6 sm:p-7 flex flex-col justify-between bg-white">
                            <div>
                                <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-100">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1D4ED8] flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 text-base">Portofolio Siswa</h4>
                                            <p class="text-xs text-slate-400">Hasil karya &amp; implementasi proyek teknologi</p>
                                        </div>
                                    </div>
                                    <button type="button" onclick="this.closest('dialog').close()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center text-lg leading-none">&times;</button>
                                </div>

                                <div class="mt-5 space-y-4 max-h-96 overflow-y-auto pr-1">
                                    @forelse ($siswa->portofolio as $karya)
                                        <div class="border border-slate-200/80 rounded-xl p-4 hover:border-blue-200 transition">
                                            <div class="flex items-center justify-between gap-2 mb-2">
                                                <h5 class="font-bold text-slate-900 text-sm">{{ $karya->judul_karya }}</h5>
                                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $karya->kategori === 'UI/UX' ? 'bg-purple-50 text-purple-700' : 'bg-emerald-50 text-emerald-700' }}">
                                                    {{ $karya->kategori }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-500 leading-relaxed mb-3">{{ $karya->deskripsi }}</p>
                                            <div class="flex items-center justify-between text-xs">
                                                @if ($karya->link_karya)
                                                    <a href="{{ $karya->link_karya }}" target="_blank" rel="noopener noreferrer" class="text-[#1D4ED8] font-semibold hover:underline">
                                                        Buka Repository / Link Karya &#8599;
                                                    </a>
                                                @else
                                                    <span class="text-slate-400">Tidak ada tautan eksternal</span>
                                                @endif
                                                <span class="text-[11px] text-slate-400">{{ $karya->created_at ? $karya->created_at->format('Y') : '2026' }}</span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="bg-slate-50 border border-dashed border-slate-200 rounded-xl p-8 text-center">
                                            <p class="text-xs font-semibold text-slate-500">Siswa ini belum menambahkan karya portofolio.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-slate-400">
                                <span class="flex items-center gap-1.5 text-emerald-600 font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Portofolio Terverifikasi Pembimbing Rayon
                                </span>
                                <span>Terakhir diperbarui: {{ $siswa->updated_at ? $siswa->updated_at->format('d M Y') : '-' }}</span>
                            </div>
                        </div>
                    </div>
                </dialog>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $siswas->links() }}
        </div>
    @endif
</div>
@endsection

