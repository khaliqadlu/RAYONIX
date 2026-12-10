@extends('layouts.app')

@section('title', 'Jadwal Piket & Schedule Rayon — RAYONIX')

@section('content')
@php
$bulanSingkat = [
1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
5 => 'MEI', 6 => 'JUN', 7 => 'JUL', 8 => 'AGU',
9 => 'SEP', 10 => 'OKT', 11 => 'NOV', 12 => 'DES',
];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header -->
    <div class="mb-8">
        <p class="text-[11px] font-bold tracking-widest text-[#1D4ED8] uppercase mb-1">Kebersihan &amp; Tata Tertib</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Jadwal Piket &amp; Schedule Rayon</h1>
    </div>

    <!-- Section 1: Jadwal Piket Harian (Grid 5 Kolom) -->
    <section class="mb-12">
        <div class="flex items-center justify-between gap-4 mb-5">
            <h2 class="text-lg font-bold text-slate-900">Jadwal Piket Harian</h2>
            @if (auth()->check() && auth()->user()->role === 'ps')
            <button type="button" onclick="document.getElementById('modal-tambah-piket').showModal()" class="text-xs font-semibold bg-[#1D4ED8] hover:bg-blue-800 text-white px-4 py-2 rounded-xl shadow-sm transition">
                + Tambah Piket
            </button>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach ($hariList as $hari)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                <div class="bg-[#0B1B36] text-white text-center py-3 font-bold text-xs tracking-wide">
                    {{ $hari }}
                </div>
                <div class="p-4 space-y-2.5 flex-1">
                    @forelse ($jadwalPiket->get($hari, collect()) as $item)
                    <div class="flex items-center justify-between gap-2 text-xs text-slate-700 py-1">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-800 truncate">{{ $item->siswa->nama ?? '-' }}</p>
                                @if ($item->siswa && $item->siswa->rombel)
                                    <p class="text-[10px] text-slate-400 truncate">{{ $item->siswa->rombel }}</p>
                                @endif
                            </div>
                        </div>
                        @if (auth()->check() && auth()->user()->role === 'ps')
                        <form action="{{ route('piket.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $item->siswa->nama ?? 'siswa ini' }} dari piket hari {{ $hari }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-600 font-bold text-sm leading-none px-1" title="Hapus">&times;</button>
                        </form>
                        @endif
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 italic text-center py-4">Belum ada petugas</p>
                    @endforelse
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Section 2: Agenda Rayon Terdekat -->
    <section>
        <div class="flex items-center justify-between gap-4 mb-5">
            <h2 class="text-lg font-bold text-slate-900">Agenda Rayon Terdekat</h2>
            @if (auth()->check() && auth()->user()->role === 'ps')
            <button type="button" onclick="document.getElementById('modal-tambah-agenda').showModal()" class="text-xs font-semibold bg-[#1D4ED8] hover:bg-blue-800 text-white px-4 py-2 rounded-xl shadow-sm transition">
                + Tambah Agenda
            </button>
            @endif
        </div>

        <div class="space-y-4">
            @forelse ($agendas as $agenda)
            @php
            $tgl = \Carbon\Carbon::parse($agenda->tanggal);
            $hariAngka = $tgl->format('d');
            $bulanTeks = $bulanSingkat[(int) $tgl->format('n')] ?? strtoupper($tgl->format('M'));
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-50 text-[#1D4ED8] font-bold text-xs px-3.5 py-2.5 rounded-xl text-center shrink-0 min-w-[72px]">
                        {{ $hariAngka }} {{ $bulanTeks }}
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm sm:text-base">{{ $agenda->judul_kegiatan }}</h3>
                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 mt-1">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $agenda->waktu }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $agenda->tempat }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-end sm:self-center">
                    <span class="text-xs font-semibold px-3.5 py-1.5 rounded-full {{ $agenda->status === 'Mendatang' ? 'bg-slate-100 text-slate-700' : 'bg-emerald-50 text-emerald-700' }}">
                        {{ $agenda->status }}
                    </span>

                    @if (auth()->check() && auth()->user()->role === 'ps')
                    <form action="{{ route('agenda.update', $agenda->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="{{ $agenda->status === 'Mendatang' ? 'Selesai' : 'Mendatang' }}">
                        <button type="submit" class="text-[11px] font-semibold text-[#1D4ED8] bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">
                            {{ $agenda->status === 'Mendatang' ? 'Tandai Selesai' : 'Buka Lagi' }}
                        </button>
                    </form>

                    <form action="{{ route('agenda.destroy', $agenda->id) }}" method="POST" onsubmit="return confirm('Hapus agenda kegiatan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[11px] font-semibold text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition">
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                <p class="text-xs text-slate-500">Belum ada agenda kegiatan rayon yang dijadwalkan.</p>
            </div>
            @endforelse
        </div>
    </section>
</div>

@if (auth()->check() && auth()->user()->role === 'ps')
<!-- Modal Tambah Piket -->
<dialog id="modal-tambah-piket" class="rounded-2xl p-0 w-full max-w-md shadow-xl border border-slate-200">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-900 text-base">Tambah Petugas Piket</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form action="{{ route('piket.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Hari Piket</label>
                <select name="hari" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($hariList as $h)
                    <option value="{{ $h }}">{{ $h }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Siswa Piket (Bisa Lebih dari Satu)</label>
                @if ($siswas->isEmpty())
                    <p class="text-xs text-slate-400 bg-slate-50 border border-slate-200 rounded-xl p-3">Belum ada data siswa yang terdaftar.</p>
                @else
                    <div class="max-h-56 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100 bg-slate-50/50">
                        @foreach ($siswas as $s)
                            <label class="flex items-center justify-between gap-3 px-3.5 py-2.5 text-xs hover:bg-blue-50/60 cursor-pointer">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <input type="checkbox" name="siswa_id[]" value="{{ $s->id }}" class="rounded border-slate-300 text-[#1D4ED8] focus:ring-blue-500">
                                    <span class="font-semibold text-slate-800 truncate">{{ $s->nama }}</span>
                                </span>
                                <span class="text-[11px] text-slate-500 shrink-0">{{ $s->rombel ?: 'Belum ada rombel' }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#1D4ED8] hover:bg-blue-800 rounded-xl" {{ $siswas->isEmpty() ? 'disabled' : '' }}>Simpan Piket</button>
            </div>
        </form>
    </div>
</dialog>

<!-- Modal Tambah Agenda -->
<dialog id="modal-tambah-agenda" class="rounded-2xl p-0 w-full max-w-md shadow-xl border border-slate-200">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-900 text-base">Tambah Agenda Rayon</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form action="{{ route('agenda.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Kegiatan</label>
                <input type="text" name="judul_kegiatan" placeholder="contoh: Kumpul Rayon & Evaluasi Mingguan" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Waktu</label>
                    <input type="text" name="waktu" placeholder="15:00 - 16:50 WIB" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tempat / Lokasi</label>
                <input type="text" name="tempat" placeholder="Ruang Rayon Cisarua 4" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                <select name="status" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Mendatang">Mendatang</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#1D4ED8] hover:bg-blue-800 rounded-xl">Simpan Agenda</button>
            </div>
        </form>
    </div>
</dialog>
@endif
@endsection