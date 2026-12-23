<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Perpustakaan Kampus')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <!-- Mobile backdrop -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" style="display:none"
             class="fixed inset-0 bg-slate-900/50 z-30 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-[#0F2942] text-slate-100 transform transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-0 flex flex-col">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-base tracking-tight text-white">
                    Admin Perpustakaan
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white">
                    ✕
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-[#0F2942] font-semibold' : 'hover:bg-slate-800' }}">
                    Dashboard
                </a>
                <p class="px-3 pt-4 pb-1 text-[11px] uppercase tracking-wider text-slate-400">Modul Khusus</p>
                <a href="{{ route('admin.books.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.books.*') ? 'bg-amber-500 text-[#0F2942] font-semibold' : 'hover:bg-slate-800' }}">
                    Katalog Buku
                </a>
                <a href="{{ route('admin.book-requests.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.book-requests.*') ? 'bg-amber-500 text-[#0F2942] font-semibold' : 'hover:bg-slate-800' }}">
                    Usulan Buku
                </a>

                <p class="px-3 pt-4 pb-1 text-[11px] uppercase tracking-wider text-slate-400">Konten Portal</p>
                <a href="{{ route('admin.news.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.news.*') ? 'bg-amber-500 text-[#0F2942] font-semibold' : 'hover:bg-slate-800' }}">
                    Berita
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.announcements.*') ? 'bg-amber-500 text-[#0F2942] font-semibold' : 'hover:bg-slate-800' }}">
                    Pengumuman
                </a>
                <a href="{{ route('admin.programs.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.programs.*') ? 'bg-amber-500 text-[#0F2942] font-semibold' : 'hover:bg-slate-800' }}">
                    Program Layanan
                </a>
                <a href="{{ route('admin.facilities.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.facilities.*') ? 'bg-amber-500 text-[#0F2942] font-semibold' : 'hover:bg-slate-800' }}">
                    Fasilitas
                </a>

                @if(auth()->user()->isAdmin())
                    <p class="px-3 pt-4 pb-1 text-[11px] uppercase tracking-wider text-slate-400">Sistem</p>
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-amber-500 text-[#0F2942] font-semibold' : 'hover:bg-slate-800' }}">
                        Manajemen Pengguna
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 text-xs space-y-2">
                <a href="{{ route('home') }}" class="block text-center py-2 rounded-lg border border-slate-700 hover:bg-slate-800">
                    Lihat Portal Publik
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-lg bg-red-600/80 hover:bg-red-600 text-white font-medium">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-700">
                        ☰
                    </button>
                    <h1 class="font-semibold text-slate-900 text-base sm:text-lg truncate">@yield('header', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-2 text-xs sm:text-sm">
                    <span class="hidden sm:inline text-slate-600">{{ auth()->user()->name }}</span>
                    <span class="px-2.5 py-1 rounded-full font-semibold uppercase text-[11px] {{ auth()->user()->isAdmin() ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-100 text-emerald-800' }}">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
