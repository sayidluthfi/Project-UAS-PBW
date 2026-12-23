<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Kampus — Portal Resmi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
    <header x-data="{ open: false }" class="bg-[#0F2942] text-white sticky top-0 z-40 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                    <div class="w-9 h-9 rounded-lg bg-amber-500 text-[#0F2942] font-bold flex items-center justify-center text-lg">
                        P
                    </div>
                    <div class="leading-tight">
                        <span class="block font-bold text-sm sm:text-base tracking-tight">Perpustakaan Kampus</span>
                        <span class="block text-[11px] text-slate-300">Portal Layanan &amp; Katalog</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-amber-400 transition {{ request()->routeIs('home') ? 'text-amber-400' : 'text-slate-100' }}">Beranda</a>
                    <a href="{{ route('catalog.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('catalog.*') ? 'text-amber-400' : 'text-slate-100' }}">Katalog Koleksi</a>
                    <a href="{{ route('book-requests.create') }}" class="hover:text-amber-400 transition {{ request()->routeIs('book-requests.*') ? 'text-amber-400' : 'text-slate-100' }}">Usulan Buku</a>
                    <a href="{{ route('news.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('news.*') ? 'text-amber-400' : 'text-slate-100' }}">Berita</a>
                    <a href="{{ route('announcements.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('announcements.*') ? 'text-amber-400' : 'text-slate-100' }}">Pengumuman</a>
                    <a href="{{ route('programs.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('programs.*') ? 'text-amber-400' : 'text-slate-100' }}">Layanan</a>
                    <a href="{{ route('facilities.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('facilities.*') ? 'text-amber-400' : 'text-slate-100' }}">Fasilitas</a>
                    <a href="{{ route('profile') }}" class="hover:text-amber-400 transition {{ request()->routeIs('profile') ? 'text-amber-400' : 'text-slate-100' }}">Profil</a>
                </nav>

                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-[#0F2942] font-semibold text-xs transition">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg border border-slate-500 hover:border-amber-400 text-xs font-semibold transition">
                            Masuk Staff
                        </a>
                    @endauth
                </div>

                <button @click="open = !open" type="button" class="lg:hidden p-2 rounded-lg text-slate-200 hover:bg-slate-800 focus:outline-none" aria-label="Toggle Menu">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" style="display:none" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="open" style="display:none" x-transition class="lg:hidden bg-[#0A1E33] border-t border-slate-700">
            <div class="px-4 py-3 space-y-1 text-sm">
                <a href="{{ route('home') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-800">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-800">Katalog Koleksi</a>
                <a href="{{ route('book-requests.create') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-800">Usulan Buku</a>
                <a href="{{ route('news.index') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-800">Berita</a>
                <a href="{{ route('announcements.index') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-800">Pengumuman</a>
                <a href="{{ route('programs.index') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-800">Layanan</a>
                <a href="{{ route('facilities.index') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-800">Fasilitas</a>
                <a href="{{ route('profile') }}" class="block py-2 px-3 rounded-lg hover:bg-slate-800">Profil &amp; Visi Misi</a>
                <div class="pt-2 border-t border-slate-700">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 px-3 rounded-lg bg-amber-500 text-[#0F2942] font-semibold text-center">Panel Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="block py-2 px-3 rounded-lg border border-slate-600 text-center">Masuk Staff</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-[#0F2942] text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-white font-bold text-lg mb-3">Perpustakaan Kampus</h3>
                <p class="text-sm leading-relaxed text-slate-300">
                    Pusat sumber belajar, riset, dan literasi digital bagi sivitas akademika Program Studi Sistem Informasi Kota Cerdas.
                </p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Tautan Cepat</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-amber-400">Katalog Koleksi Buku</a></li>
                    <li><a href="{{ route('book-requests.create') }}" class="hover:text-amber-400">Form Usulan Buku</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-amber-400">Program &amp; Layanan</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-amber-400">Fasilitas Ruang Baca</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Jam Operasional &amp; Kontak</h4>
                <p class="text-sm">Senin – Jumat: 08.00 – 17.00 WITA</p>
                <p class="text-sm">Sabtu: 08.30 – 14.00 WITA</p>
                <p class="text-sm mt-2 text-slate-400">Email: perpustakaan@kampus.ac.id</p>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-400 px-4">
            &copy; {{ date('Y') }} Perpustakaan Kampus — Sayid Luthfi (UAS Praktik Web).
        </div>
    </footer>
</body>
</html>
