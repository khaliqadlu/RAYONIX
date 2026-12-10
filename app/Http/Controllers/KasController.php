<?php

namespace App\Http\Controllers;

use App\Exports\KasExport;
use App\Models\KasRayon;
use App\Models\SaldoRayon;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class KasController extends Controller
{
    public function index(Request $request)
    {
        $bulanSekarang = now()->month;
        $tahunSekarang = now()->year;
        $bulanTagihan = $request->bulan_tagihan ?: now()->format('Y-m');

        $saldo = SaldoRayon::first();
        $totalSaldo = $saldo ? $saldo->total_saldo : 0;

        $pemasukanBulanIni = KasRayon::whereMonth('tanggal', $bulanSekarang)
            ->whereYear('tanggal', $tahunSekarang)
            ->where('jenis', 'masuk')
            ->sum('nominal');

        $pengeluaranBulanIni = KasRayon::whereMonth('tanggal', $bulanSekarang)
            ->whereYear('tanggal', $tahunSekarang)
            ->where('jenis', 'keluar')
            ->sum('nominal');

        $transaksiBulanIni = KasRayon::with('siswa')
            ->whereMonth('tanggal', $bulanSekarang)
            ->whereYear('tanggal', $tahunSekarang)
            ->orderBy('tanggal', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $semuaSiswa = Siswa::orderBy('nama', 'asc')->get();

        $sudahBayarIds = KasRayon::where('jenis', 'masuk')
            ->where('bulan_tagihan', $bulanTagihan)
            ->whereNotNull('siswa_id')
            ->pluck('siswa_id')
            ->toArray();

        $siswaSudahBayar = $semuaSiswa->whereIn('id', $sudahBayarIds)->values();
        $siswaBelumBayar = $semuaSiswa->whereNotIn('id', $sudahBayarIds)->values();

        return view('kas.index', compact(
            'totalSaldo',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'transaksiBulanIni',
            'semuaSiswa',
            'siswaSudahBayar',
            'siswaBelumBayar',
            'sudahBayarIds',
            'bulanTagihan'
        ));
    }

    public function store(Request $request)
    {
        $jenisInput = $request->jenis;
        if ($jenisInput === 'pemasukan') {
            $jenisInput = 'masuk';
        } elseif ($jenisInput === 'pengeluaran') {
            $jenisInput = 'keluar';
        }
        $request->merge(['jenis' => $jenisInput]);

        $rules = [
            'tanggal' => 'required|date',
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|integer|min:1',
            'keterangan' => $jenisInput === 'keluar' ? 'required|string|max:255' : 'nullable|string|max:255',
        ];

        if ($jenisInput === 'masuk') {
            $rules['siswa_id'] = 'required|exists:siswas,id';
            $rules['bulan_tagihan'] = 'required|date_format:Y-m';
        } else {
            $rules['bukti_struk'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
        }

        $validated = $request->validate($rules, [
            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'jenis.required' => 'Jenis transaksi wajib dipilih.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.min' => 'Nominal minimal Rp 1.',
            'keterangan.required' => 'Keterangan pengeluaran wajib diisi.',
            'siswa_id.required' => 'Siswa pembayar wajib dipilih untuk pemasukan kas.',
            'siswa_id.exists' => 'Data siswa tidak ditemukan.',
            'bulan_tagihan.required' => 'Bulan tagihan wajib dipilih.',
            'bulan_tagihan.date_format' => 'Format bulan tagihan harus YYYY-MM.',
            'bukti_struk.image' => 'Bukti struk harus berupa gambar.',
            'bukti_struk.max' => 'Ukuran foto bukti struk maksimal 2MB.',
        ]);

        if ($jenisInput === 'masuk') {
            $sudahBayar = KasRayon::where('jenis', 'masuk')
                ->where('siswa_id', $validated['siswa_id'])
                ->where('bulan_tagihan', $validated['bulan_tagihan'])
                ->exists();

            if ($sudahBayar) {
                throw ValidationException::withMessages([
                    'siswa_id' => 'Siswa ini sudah tercatat membayar kas pada bulan tagihan '.$validated['bulan_tagihan'].'.',
                ]);
            }
        }

        $buktiPath = null;
        if ($jenisInput === 'keluar' && $request->hasFile('bukti_struk')) {
            $buktiPath = $request->file('bukti_struk')->store('struk_kas', 'public');
        }

        $labelPetugas = Auth::user()->role === 'ps'
            ? 'PS ('.Auth::user()->username.')'
            : 'Bendahara ('.Auth::user()->username.')';

        $keterangan = ! empty($validated['keterangan'])
            ? $validated['keterangan']
            : 'Iuran Kas Bulan '.$validated['bulan_tagihan'];

        DB::transaction(function () use ($validated, $jenisInput, $keterangan, $buktiPath, $labelPetugas) {
            $saldo = SaldoRayon::query()->lockForUpdate()->first();

            if (! $saldo) {
                $saldo = SaldoRayon::create(['total_saldo' => 0]);
            }

            $saldoAwal = $saldo->total_saldo;

            if ($jenisInput === 'keluar' && $saldoAwal < $validated['nominal']) {
                throw ValidationException::withMessages([
                    'nominal' => 'Nominal pengeluaran melebihi total saldo kas saat ini (Rp '
                        .number_format($saldoAwal, 0, ',', '.').').',
                ]);
            }

            $saldoAkhir = $jenisInput === 'masuk'
                ? $saldoAwal + $validated['nominal']
                : $saldoAwal - $validated['nominal'];

            KasRayon::create([
                'siswa_id' => $jenisInput === 'masuk' ? $validated['siswa_id'] : null,
                'tanggal' => $validated['tanggal'],
                'bulan_tagihan' => $jenisInput === 'masuk' ? $validated['bulan_tagihan'] : null,
                'keterangan' => $keterangan,
                'jenis' => $jenisInput,
                'nominal' => $validated['nominal'],
                'saldo_awal' => $saldoAwal,
                'saldo_akhir' => $saldoAkhir,
                'bukti_struk' => $buktiPath,
                'diinput_oleh' => $labelPetugas,
            ]);

            $saldo->total_saldo = $saldoAkhir;
            $saldo->save();
        });

        return redirect()->route('kas.index')->with('success', 'Transaksi kas berhasil dicatat dan saldo diperbarui.');
    }

    public function history(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $transaksis = KasRayon::with('siswa')
            ->when($bulan, function ($query) use ($bulan) {
                $query->whereMonth('tanggal', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->whereYear('tanggal', $tahun);
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('kas.history', compact('transaksis', 'bulan', 'tahun'));
    }

    public function destroy($id)
    {
        $kas = KasRayon::findOrFail($id);
        $buktiPath = $kas->bukti_struk;

        $dihapus = DB::transaction(function () use ($kas) {
            $saldo = SaldoRayon::query()->lockForUpdate()->first();

            if ($saldo) {
                $perubahan = $kas->jenis === 'masuk' ? -$kas->nominal : $kas->nominal;

                if ($saldo->total_saldo + $perubahan < 0) {
                    return false;
                }
            }

            $kas->delete();

            // Hitung ulang saldo berjalan agar saldo_awal dan saldo_akhir tetap konsisten
            $runningSaldo = 0;
            $semuaKas = KasRayon::orderBy('tanggal', 'asc')->orderBy('id', 'asc')->get();
            foreach ($semuaKas as $item) {
                $item->saldo_awal = $runningSaldo;
                $runningSaldo += $item->jenis === 'masuk' ? $item->nominal : -$item->nominal;
                $item->saldo_akhir = $runningSaldo;
                $item->save();
            }

            if ($saldo) {
                $saldo->total_saldo = $runningSaldo;
                $saldo->save();
            }

            return true;
        });

        if (! $dihapus) {
            return redirect()->route('kas.history')
                ->with('error', 'Transaksi tidak dapat dihapus karena akan membuat saldo kas menjadi minus.');
        }

        if ($buktiPath) {
            Storage::disk('public')->delete($buktiPath);
        }

        return redirect()->route('kas.history')->with('success', 'Transaksi kas berhasil dihapus dan total saldo disesuaikan.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new KasExport($request->bulan, $request->tahun),
            'laporan-kas-rayon-cisarua-4.xlsx'
        );
    }
}
