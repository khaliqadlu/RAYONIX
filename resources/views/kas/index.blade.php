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
        <p class="text-[11px] font-bold tracking-widest text-[#1D4ED8] uppercase mb-1">Keuangan Rayon &bull; Petty Cash</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Uang Kas Rayon</h1>
    </div>

    <!-- 3 Kartu Ringkasan Angka (Tanpa Grafik) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">Total Saldo Petty Cash</p>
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

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl px-4 py-3 space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Action Bar (Khusus PS & Bendahara) -->
    @if (auth()->check() && in_array(auth()->user()->role, ['ps', 'bendahara']))
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" onclick="bukaModalKas('masuk')" class="inline-flex items-center gap-1.5 bg-[#1D4ED8] hover:bg-blue-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    <span>+ Catat Pemasukan</span>
                </button>
                <button type="button" onclick="bukaModalKas('keluar')" class="inline-flex items-center gap-1.5 bg-white hover:bg-red-50 text-red-600 border border-red-200 text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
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

    <!-- Status Pembayaran Kas Per Siswa -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-900 text-sm sm:text-base">Status Pembayaran Kas Per Siswa</h2>
                <div class="flex flex-wrap items-center gap-2 mt-1 text-xs">
                    <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 font-semibold px-2.5 py-0.5 rounded-full">
                        Sudah Bayar: {{ $siswaSudahBayar->count() }}
                    </span>
                    <span class="inline-flex items-center gap-1 bg-red-50 text-red-600 font-semibold px-2.5 py-0.5 rounded-full">
                        Belum Bayar: {{ $siswaBelumBayar->count() }}
                    </span>
                </div>
            </div>

            <form action="{{ route('kas.index') }}" method="GET" class="flex items-center gap-2">
                <label for="filter-bulan-tagihan" class="text-xs font-semibold text-slate-500">Bulan Tagihan:</label>
                <input type="month" id="filter-bulan-tagihan" name="bulan_tagihan" value="{{ $bulanTagihan }}" class="px-3 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-[#0B1B36] hover:bg-slate-800 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition">
                    Cek
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                        <th class="py-3 px-6">No</th>
                        <th class="py-3 px-4">NIS</th>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">Rombel</th>
                        <th class="py-3 px-6 text-center">Status ({{ $bulanTagihan }})</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($semuaSiswa as $index => $siswa)
                        @php $lunas = in_array($siswa->id, $sudahBayarIds); @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3 px-6 text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $siswa->nis }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800">{{ $siswa->nama }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ $siswa->rombel ?: '-' }}</td>
                            <td class="py-3 px-6 text-center">
                                @if ($lunas)
                                    <span class="inline-block bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold text-[11px] px-3 py-0.5 rounded-full">
                                        Sudah Bayar
                                    </span>
                                @else
                                    <span class="inline-block bg-red-50 text-red-600 border border-red-200 font-semibold text-[11px] px-3 py-0.5 rounded-full">
                                        Belum Bayar
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada data siswa terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
                        <th class="py-3 px-4">Keterangan / Siswa</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4 text-right">Saldo Awal</th>
                        <th class="py-3 px-4 text-right">Nominal</th>
                        <th class="py-3 px-4 text-right">Saldo Akhir</th>
                        <th class="py-3 px-4 text-center">Bukti Struk</th>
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
                                    <span class="inline-block bg-blue-50 text-[#1D4ED8] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Pemasukan</span>
                                @else
                                    <span class="inline-block bg-red-50 text-red-600 font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Pengeluaran</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right text-slate-500 whitespace-nowrap">
                                Rp {{ number_format($kas->saldo_awal, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold whitespace-nowrap {{ $kas->jenis === 'masuk' ? 'text-slate-900' : 'text-red-600' }}">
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
                            <td class="py-3.5 px-6 text-slate-600 whitespace-nowrap">{{ $kas->diinput_oleh }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400">Belum ada transaksi kas pada bulan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if (auth()->check() && in_array(auth()->user()->role, ['ps', 'bendahara']))
    <!-- Modal Input Kas (Toggle Pemasukan / Pengeluaran) -->
    <dialog id="modal-kas" class="rounded-2xl p-0 w-full max-w-md shadow-xl border border-slate-200">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 id="modal-kas-judul" class="font-bold text-slate-900 text-base">Catat Transaksi Kas</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form action="{{ route('kas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="kas-jenis" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Transaksi</label>
                    <select id="kas-jenis" name="jenis" onchange="toggleKasFields()" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="masuk">Pemasukan (Iuran Siswa)</option>
                        <option value="keluar">Pengeluaran (Petty Cash)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Field Khusus Pemasukan -->
                <div id="field-pemasukan" class="space-y-4">
                    <div>
                        <label for="kas-siswa-id" class="block text-xs font-semibold text-slate-700 mb-1">Pilih Siswa</label>
                        <select id="kas-siswa-id" name="siswa_id" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($semuaSiswa as $s)
                                <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->rombel ?: 'Belum ada rombel' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="kas-bulan-tagihan" class="block text-xs font-semibold text-slate-700 mb-1">Bulan Tagihan</label>
                        <input type="month" id="kas-bulan-tagihan" name="bulan_tagihan" value="{{ $bulanTagihan }}" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label for="kas-keterangan" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                    <input type="text" id="kas-keterangan" name="keterangan" placeholder="contoh: Iuran Kas / Pembelian Sapu" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" min="1" placeholder="contoh: 20000" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Field Khusus Pengeluaran -->
                <div id="field-pengeluaran" class="hidden">
                    <label for="kas-bukti-struk" class="block text-xs font-semibold text-slate-700 mb-1">Upload Bukti Struk / Nota (Opsional)</label>
                    <input type="file" id="kas-bukti-struk" name="bukti_struk" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-200 file:bg-slate-50 file:font-semibold">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                    <button type="submit" id="btn-submit-kas" class="px-4 py-2 text-xs font-semibold text-white bg-[#1D4ED8] hover:bg-blue-800 rounded-xl">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </dialog>

    <script>
        function toggleKasFields() {
            const jenis = document.getElementById('kas-jenis').value;
            const fieldMasuk = document.getElementById('field-pemasukan');
            const fieldKeluar = document.getElementById('field-pengeluaran');
            const judul = document.getElementById('modal-kas-judul');
            const btn = document.getElementById('btn-submit-kas');
            const inputSiswa = document.getElementById('kas-siswa-id');
            const inputBulan = document.getElementById('kas-bulan-tagihan');
            const inputKet = document.getElementById('kas-keterangan');

            if (jenis === 'masuk') {
                fieldMasuk.classList.remove('hidden');
                fieldKeluar.classList.add('hidden');
                inputSiswa.required = true;
                inputBulan.required = true;
                inputKet.required = false;
                judul.textContent = 'Catat Pemasukan Kas';
                judul.className = 'font-bold text-slate-900 text-base';
                btn.className = 'px-4 py-2 text-xs font-semibold text-white bg-[#1D4ED8] hover:bg-blue-800 rounded-xl';
            } else {
                fieldMasuk.classList.add('hidden');
                fieldKeluar.classList.remove('hidden');
                inputSiswa.required = false;
                inputBulan.required = false;
                inputKet.required = true;
                judul.textContent = 'Catat Pengeluaran Kas';
                judul.className = 'font-bold text-red-600 text-base';
                btn.className = 'px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl';
            }
        }

        function bukaModalKas(jenis) {
            document.getElementById('kas-jenis').value = jenis;
            toggleKasFields();
            document.getElementById('modal-kas').showModal();
        }
    </script>
@endif
@endsection
