<?php

namespace App\Http\Controllers;

use App\Exports\KasExport;
use App\Models\KasRayon;
use App\Models\SaldoRayon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class KasController extends Controller
{
    public function index()
    {
        $bulanSekarang = now()->month;
        $tahunSekarang = now()->year;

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

        $transaksiBulanIni = KasRayon::whereMonth('tanggal', $bulanSekarang)
            ->whereYear('tanggal', $tahunSekarang)
            ->orderBy('tanggal', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('kas.index', compact(
            'totalSaldo',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'transaksiBulanIni'
        ));
    }

    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['ps', 'bendahara'])) {
            abort(403, 'Hanya PS atau Bendahara yang dapat mencatat kas.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:255',
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|integer|min:1',
        ]);

        $labelPetugas = Auth::user()->role === 'ps'
            ? 'PS (' . Auth::user()->username . ')'
            : 'Bendahara (' . Auth::user()->username . ')';

        KasRayon::create([
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jenis' => $request->jenis,
            'nominal' => $request->nominal,
            'diinput_oleh' => $request->diinput_oleh ?: $labelPetugas,
        ]);

        $saldo = SaldoRayon::first();
        if (!$saldo) {
            $saldo = SaldoRayon::create(['total_saldo' => 0]);
        }

        if ($request->jenis === 'masuk') {
            $saldo->total_saldo = $saldo->total_saldo + $request->nominal;
        } else {
            $saldo->total_saldo = $saldo->total_saldo - $request->nominal;
        }
        $saldo->save();

        return redirect()->route('kas.index')->with('success', 'Transaksi kas berhasil dicatat dan saldo diperbarui.');
    }

    public function history(Request $request)
    {
        if (!in_array(Auth::user()->role, ['ps', 'bendahara'])) {
            abort(403, 'Hanya PS atau Bendahara yang dapat mengakses History Kas.');
        }

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $transaksis = KasRayon::query()
            ->when($bulan, function ($query) use ($bulan) {
                $query->whereMonth('tanggal', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->whereYear('tanggal', $tahun);
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('kas.history', compact('transaksis', 'bulan', 'tahun'));
    }

    public function destroy($id)
    {
        if (!in_array(Auth::user()->role, ['ps', 'bendahara'])) {
            abort(403);
        }

        $kas = KasRayon::findOrFail($id);
        $saldo = SaldoRayon::first();

        if ($saldo) {
            if ($kas->jenis === 'masuk') {
                $saldo->total_saldo = $saldo->total_saldo - $kas->nominal;
            } else {
                $saldo->total_saldo = $saldo->total_saldo + $kas->nominal;
            }
            $saldo->save();
        }

        $kas->delete();

        return redirect()->route('kas.history')->with('success', 'Transaksi kas berhasil dihapus dan total saldo disesuaikan.');
    }

    public function export(Request $request)
    {
        if (!in_array(Auth::user()->role, ['ps', 'bendahara'])) {
            abort(403);
        }

        return Excel::download(
            new KasExport($request->bulan, $request->tahun),
            'laporan-kas-rayon-cisarua-4.xlsx'
        );
    }
}
