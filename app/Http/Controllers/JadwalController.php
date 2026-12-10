<?php

namespace App\Http\Controllers;

use App\Models\JadwalPiket;
use App\Models\ScheduleKegiatan;
use App\Models\Siswa;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $jadwalPiket = JadwalPiket::with('siswa')->orderBy('id', 'asc')->get()->groupBy('hari');
        $agendas = ScheduleKegiatan::orderBy('tanggal', 'asc')->get();
        $siswas = Siswa::orderBy('nama', 'asc')->get();

        return view('jadwal.index', compact('hariList', 'jadwalPiket', 'agendas', 'siswas'));
    }

    public function storePiket(Request $request)
    {
        $request->validate([
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'siswa_id' => 'required|array|min:1',
            'siswa_id.*' => 'exists:siswas,id',
        ], [
            'hari.required' => 'Hari piket wajib dipilih.',
            'siswa_id.required' => 'Pilih minimal satu siswa untuk jadwal piket.',
            'siswa_id.min' => 'Pilih minimal satu siswa untuk jadwal piket.',
            'siswa_id.*.exists' => 'Data siswa yang dipilih tidak valid.',
        ]);

        $ditambahkan = 0;
        foreach ($request->siswa_id as $siswaId) {
            $sudahAda = JadwalPiket::where('hari', $request->hari)
                ->where('siswa_id', $siswaId)
                ->exists();

            if (! $sudahAda) {
                JadwalPiket::create([
                    'hari' => $request->hari,
                    'siswa_id' => $siswaId,
                ]);
                $ditambahkan++;
            }
        }

        if ($ditambahkan === 0) {
            return redirect()->route('jadwal.index')->with('error', 'Siswa yang dipilih sudah terjadwal di hari '.$request->hari.'.');
        }

        return redirect()->route('jadwal.index')->with('success', $ditambahkan.' petugas piket berhasil ditambahkan.');
    }

    public function destroyPiket($id)
    {
        $piket = JadwalPiket::findOrFail($id);
        $piket->delete();

        return redirect()->route('jadwal.index')->with('success', 'Petugas piket berhasil dihapus.');
    }

    public function storeAgenda(Request $request)
    {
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
        $agenda = ScheduleKegiatan::findOrFail($id);
        $agenda->delete();

        return redirect()->route('jadwal.index')->with('success', 'Agenda rayon berhasil dihapus.');
    }
}
