@extends('layouts.app')

@section('title', 'Daftar Akun Siswa — RAYONIX')
@section('hide_chrome', true)

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-50 px-4 py-10">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="p-8 pb-6">
            <!-- Logo C4 -->
            <div class="flex flex-col items-center text-center mb-6">
                <div class="w-12 h-12 rounded-xl bg-[#1D4ED8] flex items-center justify-center text-white font-extrabold text-lg shadow-sm mb-4">
                    C4
                </div>
                <h1 class="text-xl font-bold text-slate-900">Daftar Akun Siswa</h1>
                <p class="text-xs text-slate-500 mt-1">Pendaftaran khusus anggota Rayon Cisarua 4</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl px-4 py-3 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>&bull; {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="username" class="text-xs font-semibold text-slate-700">Username</label>
                        <span class="text-xs text-slate-400">@</span>
                    </div>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="contoh: Ahmad Fauzi"
                        required
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                    >
                    <p class="text-[11px] text-slate-400 mt-1">4–30 karakter, boleh huruf, angka, spasi, atau garis bawah</p>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="nis" class="text-xs font-semibold text-slate-700">NIS (Nomor Induk Siswa)</label>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        id="nis"
                        name="nis"
                        value="{{ old('nis') }}"
                        placeholder="contoh: 12209045"
                        required
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                    >
                    <p class="text-[11px] text-slate-400 mt-1">8 digit angka NIS resmi SMK Wikrama</p>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="nama" class="text-xs font-semibold text-slate-700">Nama Lengkap</label>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Sesuai daftar absensi rayon"
                        required
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                    >
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="text-xs font-semibold text-slate-700">Password</label>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                            class="w-full px-3.5 py-2.5 pr-10 text-sm bg-slate-100 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                        >
                        <button type="button" onclick="const p=document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password_confirmation" class="text-xs font-semibold text-slate-700">Konfirmasi Password</label>
                    </div>
                    <div class="relative">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password di atas"
                            required
                            class="w-full px-3.5 py-2.5 pr-10 text-sm bg-slate-100 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                        >
                        <button type="button" onclick="const p=document.getElementById('password_confirmation'); p.type = p.type === 'password' ? 'text' : 'password';" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#1D4ED8] hover:bg-blue-800 text-white font-semibold text-sm py-2.5 rounded-xl transition flex items-center justify-center gap-2 mt-3 shadow-sm">
                    <span>Buat Akun</span>
                    <span>&rarr;</span>
                </button>
            </form>
        </div>

        <div class="bg-slate-50/80 border-t border-slate-100 px-8 py-5 text-center space-y-3">
            <p class="text-xs text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-[#1D4ED8] font-semibold hover:underline">Masuk di sini</a>
            </p>
            <div class="inline-flex items-center gap-1.5 bg-slate-200/70 text-slate-500 text-[10px] font-semibold tracking-wider px-3 py-1.5 rounded-full uppercase">
                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span>Sistem Terverifikasi Rayon Cisarua 4</span>
            </div>
        </div>
    </div>
</div>
@endsection

