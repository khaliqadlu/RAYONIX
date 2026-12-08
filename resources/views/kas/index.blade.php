@extends('layouts.app')

@section('title', 'Uang Kas Rayon — RAYONIX')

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
    $labelBulanIni = ($namaBulanIndo[now()->month] ?? now()->format('F')) . ' ' . now()->year;
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header -->
    <div class="mb-8">
        <p class="text-[11px] font-bold tracking-widest text-[#1D4ED8] uppercase mb-1">Keuangan Rayon</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Uang Kas Rayon</h1>
    </div>

    <!-- 3 Kartu Ringkasan Angka (Tanpa Grafik) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">Total Saldo Kas</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                Rp {{ number_format($totalSaldo, 0, ',', '.') }}
            </p>
            <p class="text-xs text-slate-400 mt-2">Saldo keseluruhan terkini</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">Pemasukan Bulan Ini</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}
            </p>
            <p class="text-xs text-slate-500 mt-2 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-[#1D4ED8]"></span>
                <span>Bulan berjalan</span>
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">Pengeluaran Bulan Ini</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}
            </p>
            <p class="text-xs text-slate-500 mt-2 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                <span>Bulan berjalan</span>
            </p>
        </div>
    </div>

    <!-- Action Bar (Khusus PS & Bendahara) -->
    @if (auth()->check() && in_array(auth()->user()->role, ['ps', 'bendahara']))
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" onclick="document.getElementById('modal-kas-masuk').showModal()" class="inline-flex items-center gap-1.5 bg-[#1D4ED8] hover:bg-blue-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    <span>+ Catat Pemasukan</span>
                </button>
                <button type="button" onclick="document.getElementById('modal-kas-keluar').showModal()" class="inline-flex items-center gap-1.5 bg-white hover:bg-red-50 text-red-600 border border-red-200 text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    <span>&minus; Catat Pengeluaran</span>
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('kas.history') }}" class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    <span>History Kas</span>
                </a>
                <a href="{{ route('kas.export') }}" class="inline-flex items-center gap-1.5 bg-white hover:bg-blue-50 text-[#1D4ED8] border border-blue-200 text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    <span>Export Excel</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Tabel Transaksi Bulan Berjalan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-slate-900 text-sm sm:text-base">Transaksi Bulan Ini ({{ $labelBulanIni }})</h2>
            <span class="text-xs text-slate-400 font-medium">{{ $transaksiBulanIni->count() }} Transaksi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                        <th class="py-3 px-6">No</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4 text-right">Nominal</th>
                        <th class="py-3 px-6">Di-input Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($transaksiBulanIni as $index => $kas)
                        @php
                            $tgl = \Carbon\Carbon::parse($kas->tanggal);
                            $tglTeks = $tgl->format('d') . ' ' . ($bulanSingkatIndo[(int) $tgl->format('n')] ?? $tgl->format('M')) . ' ' . $tgl->format('Y');
                        @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-6 text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $tglTeks }}</td>
                            <td class="py-3.5 px-4 font-medium text-slate-800">{{ $kas->keterangan }}</td>
                            <td class="py-3.5 px-4">
                                @if ($kas->jenis === 'masuk')
                                    <span class="inline-block bg-blue-50 text-[#1D4ED8] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Masuk</span>
                                @else
                                    <span class="inline-block bg-red-50 text-red-600 font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Keluar</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold whitespace-nowrap {{ $kas->jenis === 'masuk' ? 'text-slate-900' : 'text-red-600' }}">
                                Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-6 text-slate-600 whitespace-nowrap">{{ $kas->diinput_oleh }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada transaksi kas pada bulan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if (auth()->check() && in_array(auth()->user()->role, ['ps', 'bendahara']))
    <!-- Modal Catat Pemasukan -->
    <dialog id="modal-kas-masuk" class="rounded-2xl p-0 w-full max-w-md shadow-xl border border-slate-200">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-900 text-base">Catat Pemasukan Kas</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form action="{{ route('kas.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="jenis" value="masuk">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                    <input type="text" name="keterangan" placeholder="contoh: Iuran Kas Mingguan Anggota Rayon" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" min="1" placeholder="contoh: 250000" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#1D4ED8] hover:bg-blue-800 rounded-xl">Simpan Pemasukan</button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- Modal Catat Pengeluaran -->
    <dialog id="modal-kas-keluar" class="rounded-2xl p-0 w-full max-w-md shadow-xl border border-slate-200">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-red-600 text-base">Catat Pengeluaran Kas</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form action="{{ route('kas.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="jenis" value="keluar">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                    <input type="text" name="keterangan" placeholder="contoh: Pembelian Sapu, Pel & Pewangi" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" min="1" placeholder="contoh: 95000" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl">Simpan Pengeluaran</button>
                </div>
            </form>
        </div>
    </dialog>
@endif
@endsection

