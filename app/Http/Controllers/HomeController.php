<?php

namespace App\Http\Controllers;

use App\Models\Organigram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $organigrams = Organigram::orderBy('id', 'asc')->get();

        $ketua = $organigrams->where('jabatan', 'Ketua Rayon')->first();
        $wakil = $organigrams->where('jabatan', 'Wakil Ketua')->first();
        $sekretaris = $organigrams->where('jabatan', 'Sekretaris')->first();
        $bendahara = $organigrams->where('jabatan', 'Bendahara')->first();

        return view('beranda', compact('organigrams', 'ketua', 'wakil', 'sekretaris', 'bendahara'));
    }

    public function updateOrganigram(Request $request, $id)
    {
        if (Auth::user()->role !== 'ps') {
            abort(403, 'Hanya Pembimbing Siswa (PS) yang dapat mengubah organigram.');
        }

        $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'rombel' => 'required|string|max:100',
        ], [
            'nama_siswa.required' => 'Nama pengurus wajib diisi.',
            'rombel.required' => 'Rombel wajib diisi.',
        ]);

        $organigram = Organigram::findOrFail($id);
        $organigram->update([
            'nama_siswa' => $request->nama_siswa,
            'rombel' => $request->rombel,
        ]);

        return redirect()->route('beranda')->with('success', 'Data pengurus ' . $organigram->jabatan . ' berhasil diperbarui.');
    }
}
