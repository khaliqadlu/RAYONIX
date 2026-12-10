<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RAYONIX — Portal Resmi Rayon Cisarua 4')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        dialog::backdrop {
            background: rgba(11, 27, 54, 0.55);
            backdrop-filter: blur(3px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    @if (!View::hasSection('hide_chrome'))
        <!-- Navbar Deep Navy -->
        <nav class="bg-[#0B1B36] text-white sticky top-0 z-40 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo Kiri -->
                    <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#1D4ED8] flex items-center justify-center font-extrabold text-sm tracking-tight text-white shadow">
                            C4
                        </div>
                        <div class="leading-tight">
                            <span class="font-bold text-base block">Cisarua 4</span>
                            <span class="text-[10px] tracking-wider text-slate-300 uppercase block">SMK Wikrama Bogor</span>
                        </div>
                    </a>

                    <!-- Menu Tengah -->
                    <div class="hidden md:flex items-center gap-7 text-sm font-medium">
                        <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'text-white font-semibold border-b-2 border-blue-400 py-5' : 'text-slate-300 hover:text-white transition' }}">
                            Beranda
                        </a>
                        <a href="{{ route('beranda') }}#organigram" class="text-slate-300 hover:text-white transition">
                            Organigram
                        </a>
                        <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.*') ? 'text-white font-semibold border-b-2 border-blue-400 py-5' : 'text-slate-300 hover:text-white transition' }}">
                            Profil Siswa
                        </a>
                        <a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.*') ? 'text-white font-semibold border-b-2 border-blue-400 py-5' : 'text-slate-300 hover:text-white transition' }}">
                            Jadwal
                        </a>
                        <a href="{{ route('kas.index') }}" class="{{ request()->routeIs('kas.*') ? 'text-white font-semibold border-b-2 border-blue-400 py-5' : 'text-slate-300 hover:text-white transition' }}">
                            Uang Kas
                        </a>
                    </div>

                    <!-- Status User & Tombol Kanan -->
                    <div class="flex items-center gap-3">
                        @auth
                            <div class="hidden sm:flex items-center gap-2.5 bg-[#13294B] border border-slate-700/70 rounded-full pl-2 pr-3.5 py-1">
                                <div class="w-7 h-7 rounded-full bg-[#1D4ED8] flex items-center justify-center text-xs font-bold uppercase">
                                    {{ substr(auth()->user()->username, 0, 1) }}
                                </div>
                                <p class="text-xs font-semibold text-white">
                                    @if (auth()->user()->role === 'ps')
                                        Pembimbing Siswa
                                    @elseif (auth()->user()->role === 'bendahara')
                                        Bendahara Rayon
                                    @else
                                        {{ auth()->user()->siswa->nama ?? auth()->user()->username }}
                                    @endif
                                </p>
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            </div>

                            @if (auth()->user()->role === 'siswa')
                                <a href="{{ route('siswa.edit') }}" class="text-xs bg-[#1D4ED8] hover:bg-blue-700 text-white font-medium px-3 py-1.5 rounded-lg transition">
                                    Lengkapi Profil
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-xs text-slate-300 hover:text-white border border-slate-600 hover:border-slate-400 px-3 py-1.5 rounded-lg transition">
                                    Keluar
                                </button>
                            </form>
                        @else
                            <span class="hidden sm:inline-flex items-center gap-1.5 bg-[#13294B] text-slate-300 text-xs px-3 py-1.5 rounded-full border border-slate-700">
                                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                Mode Guest
                            </span>
                            <a href="{{ route('login') }}" class="text-sm text-slate-200 hover:text-white font-medium px-2 py-1">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="text-sm bg-[#1D4ED8] hover:bg-blue-700 text-white font-semibold px-4 py-1.5 rounded-lg transition">
                                Daftar
                            </a>
                        @endauth

                        <!-- Tombol Menu Mobile -->
                        <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Navigation -->
                <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-slate-800 space-y-1 text-sm">
                    <a href="{{ route('beranda') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('beranda') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300' }}">Beranda</a>
                    <a href="{{ route('beranda') }}#organigram" class="block px-3 py-2 rounded-lg text-slate-300">Organigram</a>
                    <a href="{{ route('siswa.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('siswa.*') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300' }}">Profil Siswa</a>
                    <a href="{{ route('jadwal.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('jadwal.*') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300' }}">Jadwal</a>
                    <a href="{{ route('kas.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('kas.*') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300' }}">Uang Kas</a>
                </div>
            </div>
        </nav>
    @endif

    <!-- Flash Notifications -->
    @if (session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm flex items-center justify-between shadow-sm">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold ml-4">&times;</button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm flex items-center justify-between shadow-sm">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900 font-bold ml-4">&times;</button>
            </div>
        </div>
    @endif

    @if (!View::hasSection('hide_chrome') && $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm shadow-sm">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>&bull; {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    @if (!View::hasSection('hide_chrome'))
        <!-- Footer Deep Navy -->
        <footer class="bg-[#0B1B36] text-slate-300 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-slate-800">
                    <div>
                        <h3 class="text-white font-bold text-base mb-3">Rayon Cisarua 4</h3>
                        <p class="text-xs leading-relaxed text-slate-400 max-w-sm">
                            Portal resmi manajemen rayon, jadwal piket, direktori siswa, dan transparansi kas Rayon Cisarua 4 SMK Wikrama Bogor.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Tautan Cepat</h4>
                        <ul class="space-y-2 text-xs">
                            <li><a href="{{ route('beranda') }}" class="hover:text-white transition">Beranda</a></li>
                            <li><a href="{{ route('siswa.index') }}" class="hover:text-white transition">Profil Siswa</a></li>
                            <li><a href="{{ route('jadwal.index') }}" class="hover:text-white transition">Jadwal Piket</a></li>
                            <li><a href="{{ route('kas.index') }}" class="hover:text-white transition">Uang Kas</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Kontak Pembimbing</h4>
                        <ul class="space-y-2 text-xs text-slate-300">
                            <li>pembimbing@cisarua4.sch.id</li>
                            <li>+62 812-3456-7890</li>
                            <li>Ruang Rayon Cisarua 4, SMK Wikrama Bogor</li>
                        </ul>
                    </div>
                </div>
                <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-400 gap-3">
                    <p>&copy; 2026 Rayon Cisarua 4. All rights reserved.</p>
                    <div class="flex items-center gap-5">
                        <a href="{{ route('beranda') }}" class="hover:text-white">Syarat &amp; Ketentuan</a>
                        <a href="{{ route('beranda') }}" class="hover:text-white">Kebijakan Privasi</a>
                    </div>
                </div>
            </div>
        </footer>
    @endif

</body>
</html>

