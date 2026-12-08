@extends('layouts.app')

@section('title', 'Masuk ke RAYONIX — Rayon Cisarua 4')
@section('hide_chrome', true)

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-50 px-4 py-10">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200/80 p-8">
        <!-- Logo C4 -->
        <div class="flex flex-col items-center text-center mb-7">
            <div class="w-12 h-12 rounded-xl bg-[#1D4ED8] flex items-center justify-center text-white font-extrabold text-lg shadow-sm mb-4">
                C4
            </div>
            <h1 class="text-xl font-bold text-slate-900">Masuk ke RAYONIX</h1>
            <p class="text-xs text-slate-500 mt-1">Portal Informasi &amp; Kas Rayon Cisarua 4</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl px-4 py-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username..."
                    required
                    autofocus
                    class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                >
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                    <button type="button" onclick="alert('Silakan hubungi Pembimbing Siswa (PS) untuk reset password akun Anda.')" class="text-xs font-medium text-[#1D4ED8] hover:underline">
                        Lupa?
                    </button>
                </div>
                <div class="relative">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password..."
                        required
                        class="w-full px-3.5 py-2.5 pr-10 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                    >
                    <button type="button" onclick="const p=document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#1D4ED8] hover:bg-blue-800 text-white font-semibold text-sm py-2.5 rounded-xl transition flex items-center justify-center gap-2 mt-2 shadow-sm">
                <span>Masuk</span>
                <span>&rarr;</span>
            </button>
        </form>

        <div class="mt-6 text-center space-y-2.5">
            <p class="text-xs text-slate-500">
                Belum punya akun siswa?
                <a href="{{ route('register') }}" class="text-[#1D4ED8] font-semibold hover:underline">Daftar di sini</a>
            </p>
            <div>
                <a href="{{ route('beranda') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900 underline">
                    Masuk sebagai Guest (Lihat Saja)
                </a>
            </div>
        </div>

        <div class="mt-7 pt-5 border-t border-slate-100 flex items-center justify-center gap-1.5 text-[10px] font-semibold tracking-wider text-slate-400 uppercase">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <span>Sistem Resmi Siswa &amp; Pembimbing C4</span>
        </div>
    </div>
</div>
@endsection

