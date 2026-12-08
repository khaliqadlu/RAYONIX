<?php

namespace App\Http\Controllers;

use App\Models\JadwalPiket;
use App\Models\ScheduleKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $jadwalPiket = JadwalPiket::orderBy('id', 'asc')->get()->groupBy('hari');
        $agendas = ScheduleKegiatan::orderBy('tanggal', 'asc')->get();

        return view('jadwal.index', compact('hariList', 'jadwalPiket', 'agendas'));
    }

    public function storePiket(Request $request)
    {
        if (Auth::user()->role !== 'ps') {
            abort(403);
        }

        $request->validate([
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'nama_siswa' => 'required|string|max:255',
        ]);

        JadwalPiket::create([
            'hari' => $request->hari,
            'nama_siswa' => $request->nama_siswa,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Petugas piket berhasil ditambahkan.');
    }

    public function destroyPiket($id)
    {
        if (Auth::user()->role !== 'ps') {
            abort(403);
        }

        $piket = JadwalPiket::findOrFail($id);
        $piket->delete();

        return redirect()->route('jadwal.index')->with('success', 'Petugas piket berhasil dihapus.');
    }

    public function storeAgenda(Request $request)
    {
        if (Auth::user()->role !== 'ps') {
            abort(403);
        }

        $request->validate([
            'judul_kegiatan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'required|string|max:100',
            'tempat' => 'required|string|max:255',
            'status' => 'required|in:Mendatang,Selesai',
        ]);

        ScheduleKegiatan::create([
            'judul_kegiatan' => $request->judul_kegiatan,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'tempat' => $request->tempat,
            'status' => $request->status,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Agenda rayon berhasil ditambahkan.');
    }

    public function updateAgenda(Request $request, $id)
    {
        if (Auth::user()->role !== 'ps') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Mendatang,Selesai',
        ]);

        $agenda = ScheduleKegiatan::findOrFail($id);
        $agenda->update([
            'status' => $request->status,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Status agenda berhasil diperbarui.');
    }

    public function destroyAgenda($id)
    {
        if (Auth::user()->role !== 'ps') {
            abort(403);
        }

        $agenda = ScheduleKegiatan::findOrFail($id);
        $agenda->delete();

        return redirect()->route('jadwal.index')->with('success', 'Agenda rayon berhasil dihapus.');
    }
}
