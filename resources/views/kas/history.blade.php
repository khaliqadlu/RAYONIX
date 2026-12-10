@extends('layouts.app')

@section('title', 'History Kas Rayon — RAYONIX')

@section('content')
@php
    $namaBulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $bulanSingkatIndo = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $daftarTahun = [date('Y') + 1, date('Y'), date('Y') - 1, date('Y') - 2];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Kembali & Header -->
    <div class="mb-6">
        <a href="{{ route('kas.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 mb-4">
            <span>&larr;</span>
            <span>Kembali ke Uang Kas</span>
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold tracking-widest text-[#1D4ED8] uppercase mb-1">Arsip Keuangan Rayon</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">History Kas Rayon</h1>
            </div>
            <span class="self-start sm:self-center inline-flex items-center gap-1.5 bg-blue-50 text-[#1D4ED8] border border-blue-200 text-xs font-semibold px-3.5 py-1.5 rounded-full">
                Khusus PS &amp; Bendahara
            </span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 mb-6">
        <form action="{{ route('kas.history') }}" method="GET" class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 flex-1">
                <div>
                    <label for="bulan" class="block text-[11px] font-semibold text-slate-500 mb-1">Pilih Bulan</label>
                    <select id="bulan" name="bulan" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Bulan</option>
                        @foreach ($namaBulanIndo as $angka => $namaBulan)
                            <option value="{{ $angka }}" {{ (string) $bulan === (string) $angka ? 'selected' : '' }}>{{ $namaBulan }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tahun" class="block text-[11px] font-semibold text-slate-500 mb-1">Pilih Tahun</label>
                    <select id="tahun" name="tahun" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Tahun</option>
                        @foreach ($daftarTahun as $thn)
                            <option value="{{ $thn }}" {{ (string) $tahun === (string) $thn ? 'selected' : '' }}>{{ $thn }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="bg-[#1D4ED8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">
                        Filter
                    </button>
                    @if ($bulan || $tahun)
                        <a href="{{ route('kas.history') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            <a href="{{ route('kas.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="inline-flex items-center justify-center gap-2 bg-blue-50 hover:bg-blue-100 text-[#1D4ED8] border border-blue-200 text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                <span>Export Excel</span>
            </a>
        </form>
    </div>

    <!-- Tabel Riwayat -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <h2 class="font-bold text-slate-900 text-sm sm:text-base">Seluruh Riwayat Transaksi Kas</h2>
                <span class="bg-slate-100 text-slate-600 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                    {{ $transaksis->total() }} Transaksi
                </span>
            </div>
            <span class="text-xs text-slate-400">Diurutkan dari transaksi terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                        <th class="py-3 px-6">No</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Keterangan / Siswa</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4 text-right">Saldo Awal</th>
                        <th class="py-3 px-4 text-right">Nominal</th>
                        <th class="py-3 px-4 text-right">Saldo Akhir</th>
                        <th class="py-3 px-4 text-center">Bukti Struk</th>
                        <th class="py-3 px-4">Di-input Oleh</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($transaksis as $index => $kas)
                        @php
                            $tgl = \Carbon\Carbon::parse($kas->tanggal);
                            $tglTeks = $tgl->format('d') . ' ' . ($bulanSingkatIndo[(int) $tgl->format('n')] ?? $tgl->format('M')) . ' ' . $tgl->format('Y');
                        @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-6 text-slate-500">{{ $transaksis->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $tglTeks }}</td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-800">{{ $kas->keterangan }}</p>
                                @if ($kas->siswa)
                                    <p class="text-[11px] text-[#1D4ED8] mt-0.5">
                                        Pembayar: {{ $kas->siswa->nama }} {{ $kas->bulan_tagihan ? '(' . $kas->bulan_tagihan . ')' : '' }}
                                    </p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($kas->jenis === 'masuk')
                                    <span class="inline-flex items-center gap-1 bg-blue-50 text-[#1D4ED8] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">
                                        <span>&bull;</span> Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-red-50 text-red-600 font-semibold text-[11px] px-2.5 py-0.5 rounded-full">
                                        <span>&bull;</span> Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right text-slate-500 whitespace-nowrap">
                                Rp {{ number_format($kas->saldo_awal, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold whitespace-nowrap {{ $kas->jenis === 'masuk' ? 'text-[#1D4ED8]' : 'text-red-600' }}">
                                {{ $kas->jenis === 'masuk' ? '+' : '-' }} Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-semibold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($kas->saldo_akhir, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if ($kas->bukti_struk)
                                    <a href="{{ asset('storage/' . $kas->bukti_struk) }}" target="_blank" class="text-[11px] font-semibold text-[#1D4ED8] hover:underline">
                                        Lihat Struk
                                    </a>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $kas->diinput_oleh }}</td>
                            <td class="py-3.5 px-6 text-center">
                                <form action="{{ route('kas.destroy', $kas->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini dan sesuaikan total saldo kas?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50 transition" title="Hapus Transaksi">
                                        <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400">Tidak ada riwayat transaksi yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksis->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $transaksis->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
