@extends('layouts.app')

@section('title', $siswa->nama . ' — Profil Siswa RAYONIX')

@section('content')
@php
    $waNumber = $siswa->no_hp ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $siswa->no_hp)) : null;
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('siswa.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900">
            <span>&larr;</span>
            <span>Kembali ke Direktori Siswa</span>
        </a>

        @if (auth()->check() && auth()->user()->role === 'siswa' && auth()->id() === $siswa->user_id)
            <a href="{{ route('siswa.edit') }}" class="text-xs font-semibold bg-[#1D4ED8] hover:bg-blue-800 text-white px-4 py-2 rounded-xl transition">
                Edit Profil &amp; Portofolio
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <!-- Kolom Kiri -->
        <div class="md:col-span-5 p-6 sm:p-8 border-b md:border-b-0 md:border-r border-slate-100 flex flex-col justify-between">
            <div>
                <div class="flex flex-col items-center text-center">
                    <div class="relative mb-3">
                        @if ($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama }}" class="w-28 h-28 rounded-full object-cover border-2 border-slate-200">
                        @else
                            <div class="w-28 h-28 rounded-full bg-blue-100 text-[#1D4ED8] flex items-center justify-center font-extrabold text-3xl border-2 border-blue-200">
                                {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                            </div>
                        @endif
                        <span class="w-4 h-4 bg-emerald-500 border-2 border-white rounded-full absolute bottom-1 right-1"></span>
                    </div>
                    <h1 class="text-xl font-bold text-slate-900">{{ $siswa->nama }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">NIS: {{ $siswa->nis }}</p>
                    <span class="mt-2 inline-block text-[11px] font-bold bg-blue-50 text-[#1D4ED8] px-3 py-1 rounded-full">
                        {{ $siswa->rombel ?: 'Rombel belum diisi' }}
                    </span>
                </div>

                @auth
                <div class="mt-6 bg-slate-50 border border-slate-200/70 rounded-2xl p-4 space-y-4 text-xs">
                    <div>
                        <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-1">Alamat Rumah</p>
                        <p class="text-slate-700 font-medium">{{ $siswa->alamat ?: 'Alamat belum dilengkapi' }}</p>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-1">Lokasi Rumah</p>
                        @if ($siswa->latitude && $siswa->longitude)
                            <div id="map-show" class="w-full h-44 rounded-xl border border-slate-200 mb-2 z-10"></div>
                            <a href="https://www.google.com/maps?q={{ $siswa->latitude }},{{ $siswa->longitude }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-[#1D4ED8] border border-blue-200 font-semibold px-3 py-1.5 rounded-lg transition">
                                <span>Buka di Google Maps</span>
                                <span>&#8599;</span>
                            </a>
                        @elseif ($siswa->link_maps)
                            <a href="{{ $siswa->link_maps }}" target="_blank" rel="noopener noreferrer" class="text-[#1D4ED8] font-semibold hover:underline inline-flex items-center gap-1">
                                <span>Buka Lokasi di Google Maps</span>
                                <span>&#8599;</span>
                            </a>
                        @else
                            <span class="text-slate-400 italic">Koordinat lokasi belum diisi</span>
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

        <!-- Kolom Kanan: Portofolio -->
        <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1D4ED8] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900 text-base">Portofolio Siswa</h2>
                        <p class="text-xs text-slate-400">Hasil karya &amp; implementasi proyek teknologi</p>
                    </div>
                </div>

                <div class="mt-5 space-y-4">
                    @forelse ($siswa->portofolio as $karya)
                        <div class="border border-slate-200/80 rounded-xl p-4">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <h3 class="font-bold text-slate-900 text-sm">{{ $karya->judul_karya }}</h3>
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

            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <span class="text-emerald-600 font-medium">Portofolio Terverifikasi Pembimbing Rayon</span>
                <span>Terakhir diperbarui: {{ $siswa->updated_at ? $siswa->updated_at->format('d M Y') : '-' }}</span>
            </div>
        </div>
    </div>
</div>

@if (auth()->check() && $siswa->latitude && $siswa->longitude)
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const latShow = {{ $siswa->latitude }};
        const lngShow = {{ $siswa->longitude }};
        const mapShow = L.map('map-show', {
            dragging: false,
            scrollWheelZoom: false
        }).setView([latShow, lngShow], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(mapShow);

        L.marker([latShow, lngShow]).addTo(mapShow)
            .bindPopup('{{ addslashes($siswa->nama) }}')
            .openPopup();
    </script>
@endif
@endsection

