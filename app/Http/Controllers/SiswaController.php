<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $siswas = Siswa::with('portofolio')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama', 'like', '%'.$search.'%')
                        ->orWhere('nis', 'like', '%'.$search.'%')
                        ->orWhere('rombel', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('nama', 'asc')
            ->paginate(12)
            ->withQueryString();

        return view('siswa.index', compact('siswas', 'search'));
    }

    public function show($id)
    {
        $siswa = Siswa::with('portofolio')->findOrFail($id);

        return view('siswa.show', compact('siswa'));
    }

    public function edit()
    {
        $siswa = Siswa::with('portofolio')->where('user_id', Auth::id())->firstOrFail();

        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request)
    {
        $siswa = Siswa::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:255',
            'rombel' => 'required|string|max:100',
            'no_hp' => 'required|string|max:25',
            'alamat' => 'required|string',
            'link_maps' => 'nullable|url|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'rombel.required' => 'Rombel wajib dipilih.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
            'link_maps.url' => 'Tautan Google Maps harus berupa URL yang valid.',
            'latitude.numeric' => 'Latitude harus berupa angka koordinat yang valid.',
            'longitude.numeric' => 'Longitude harus berupa angka koordinat yang valid.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto hanya boleh JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $data = [
            'nama' => $request->nama,
            'rombel' => $request->rombel,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'link_maps' => $request->link_maps,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ];

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }

        $siswa->update($data);

        return redirect()->route('siswa.edit')->with('success', 'Biodata diri berhasil disimpan!');
    }

    public function storePortofolio(Request $request)
    {
        $siswa = Siswa::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'judul_karya' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'link_karya' => 'nullable|url|max:500',
        ], [
            'judul_karya.required' => 'Judul karya wajib diisi.',
            'kategori.required' => 'Kategori kompetensi wajib dipilih.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
            'link_karya.url' => 'Tautan portofolio harus berupa URL yang valid.',
        ]);

        Portofolio::create([
            'siswa_id' => $siswa->id,
            'judul_karya' => $request->judul_karya,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'link_karya' => $request->link_karya,
        ]);

        return redirect()->route('siswa.edit')->with('success', 'Karya portofolio berhasil ditambahkan!');
    }

    public function destroyPortofolio($id)
    {
        $siswa = Siswa::where('user_id', Auth::id())->firstOrFail();
        $portofolio = Portofolio::where('id', $id)->where('siswa_id', $siswa->id)->firstOrFail();
        $portofolio->delete();

        return redirect()->route('siswa.edit')->with('success', 'Karya portofolio berhasil dihapus.');
    }
}
