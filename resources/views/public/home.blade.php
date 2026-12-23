@extends('layouts.app')

@section('title', 'Perpustakaan Kampus — Portal Layanan & Katalog Koleksi')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-[#0F2942] via-[#143556] to-[#0A1E33] text-white py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-5">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-semibold tracking-wide uppercase">
                Portal Resmi Perpustakaan Kampus
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight">
                Pusat Pengetahuan, Riset, &amp; Koleksi Pustaka Akademik
            </h1>
            <p class="text-slate-300 text-sm sm:text-base max-w-2xl leading-relaxed">
                Jelajahi katalog koleksi buku secara daring, cek ketersediaan rak secara langsung, dan ajukan usulan pengadaan buku baru untuk mendukung perkuliahan dan riset Anda.
            </p>

            <form action="{{ route('catalog.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 max-w-xl pt-2">
                <input type="text" name="q" placeholder="Cari judul buku, penulis, atau ISBN..."
                       class="flex-1 rounded-xl bg-white text-slate-900 px-4 py-3 text-sm focus:outline-none">
                <button type="submit" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#0F2942] font-bold text-sm transition shrink-0">
                    Cari Koleksi
                </button>
            </form>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('catalog.index') }}" class="px-4 py-2 rounded-lg border border-slate-400/50 hover:border-amber-400 text-xs sm:text-sm font-medium transition">
                    Lihat Semua Katalog &rarr;
                </a>
                <a href="{{ route('book-requests.create') }}" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-xs sm:text-sm font-medium transition">
                    + Usulkan Buku Baru
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
            <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-5">
                <p class="text-3xl font-bold text-amber-400">{{ $totalTitles }}</p>
                <p class="text-xs sm:text-sm text-slate-200 mt-1">Judul Koleksi Aktif</p>
            </div>
            <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-5">
                <p class="text-3xl font-bold text-amber-400">{{ $totalBooks }}</p>
                <p class="text-xs sm:text-sm text-slate-200 mt-1">Total Eksemplar</p>
            </div>
            <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-5 col-span-2">
                <p class="font-semibold text-white text-sm">Layanan Usulan Buku Daring</p>
                <p class="text-xs text-slate-300 mt-1">Mahasiswa dan dosen dapat mengusulkan buku referensi mata kuliah kapan saja.</p>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan & Visi Misi -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">Sambutan Kepala Perpustakaan</span>
        <h2 class="text-2xl font-bold text-slate-900 mt-1 mb-3">Selamat Datang di Portal Perpustakaan</h2>
        <p class="text-sm text-slate-600 leading-relaxed mb-4">
            Assalamu'alaikum warahmatullahi wabarakatuh. Perpustakaan Kampus berkomitmen menghadirkan layanan literasi akademik yang mudah diakses, transparan, dan adaptif terhadap perkembangan teknologi informasi kota cerdas.
        </p>
        <p class="text-sm text-slate-600 leading-relaxed">
            Melalui portal ini, sivitas akademika dapat menelusuri ketersediaan buku serta berpartisipasi aktif dalam pengembangan koleksi melalui fitur Usulan Buku.
        </p>
    </div>

    <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">Visi</span>
            <p class="text-sm text-slate-700 mt-1 leading-relaxed font-medium">
                Menjadi pusat layanan informasi ilmiah dan literasi digital yang unggul dalam mendukung pembelajaran, riset, dan inovasi sivitas akademika.
            </p>
        </div>
        <div class="border-t border-slate-100 pt-4">
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">Misi</span>
            <ul class="mt-2 space-y-2 text-sm text-slate-600 list-disc list-inside">
                <li>Menyediakan koleksi pustaka mutakhir sesuai kebutuhan kurikulum dan penelitian.</li>
                <li>Menghadirkan layanan sirkulasi dan penelusuran katalog berbasis digital.</li>
                <li>Membuka partisipasi sivitas akademika dalam pengadaan koleksi melalui usulan buku.</li>
            </ul>
        </div>
    </div>
</section>

<!-- Katalog Pilihan -->
<section class="bg-white border-y border-slate-200 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-8">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">Modul Khusus</span>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">Katalog Koleksi Pilihan</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-[#0F2942] hover:underline">Jelajahi Semua Koleksi &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredBooks as $book)
                <a href="{{ route('catalog.show', $book->slug) }}" class="group bg-slate-50 rounded-xl border border-slate-200 p-4 flex flex-col justify-between hover:border-[#0F2942] transition">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200 text-slate-700">{{ $book->category }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $book->available_stock > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                {{ $book->available_stock > 0 ? 'Tersedia (' . $book->available_stock . ')' : 'Habis' }}
                            </span>
                        </div>
                        <h3 class="font-bold text-slate-900 group-hover:text-[#0F2942] line-clamp-2 text-base">{{ $book->title }}</h3>
                        <p class="text-xs text-slate-600 mt-1">{{ $book->author }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $book->shelf_location ?? 'Rak Umum' }}</span>
                        <span>{{ $book->publication_year ?? '-' }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Berita & Pengumuman -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-7">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-2xl font-bold text-slate-900">Berita Terbaru</h2>
            <a href="{{ route('news.index') }}" class="text-sm font-semibold text-[#0F2942] hover:underline">Semua Berita &rarr;</a>
        </div>
        <div class="space-y-4">
            @foreach($latestNews as $item)
                <article class="bg-white rounded-xl border border-slate-200 p-5 hover:border-slate-300 transition">
                    <p class="text-xs text-slate-500 mb-1">{{ optional($item->published_at)->format('d M Y') }}</p>
                    <h3 class="font-bold text-slate-900 text-base">
                        <a href="{{ route('news.show', $item->slug) }}" class="hover:text-[#0F2942]">{{ $item->title }}</a>
                    </h3>
                    <p class="text-sm text-slate-600 mt-1.5 line-clamp-2">{{ $item->excerpt }}</p>
                </article>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-2xl font-bold text-slate-900">Pengumuman</h2>
            <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-[#0F2942] hover:underline">Semua &rarr;</a>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-200">
            @foreach($announcements as $ann)
                <a href="{{ route('announcements.show', $ann->slug) }}" class="block p-4 hover:bg-slate-50 transition">
                    <div class="flex items-center gap-2 mb-1">
                        @if($ann->priority === 'important')
                            <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold uppercase">Penting</span>
                        @endif
                        <span class="text-xs text-slate-500">{{ optional($ann->published_at)->format('d M Y') }}</span>
                    </div>
                    <p class="font-semibold text-sm text-slate-900">{{ $ann->title }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Layanan & Fasilitas -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6 grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-slate-900">Program &amp; Layanan</h2>
            <a href="{{ route('programs.index') }}" class="text-xs font-semibold text-[#0F2942] hover:underline">Selengkapnya &rarr;</a>
        </div>
        <div class="space-y-3">
            @foreach($programs as $program)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <h3 class="font-semibold text-sm text-slate-900">{{ $program->name }}</h3>
                    <p class="text-xs text-slate-600 mt-1">{{ $program->summary }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-slate-900">Fasilitas Perpustakaan</h2>
            <a href="{{ route('facilities.index') }}" class="text-xs font-semibold text-[#0F2942] hover:underline">Selengkapnya &rarr;</a>
        </div>
        <div class="space-y-3">
            @foreach($facilities as $facility)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-sm text-slate-900">{{ $facility->name }}</h3>
                        <p class="text-xs text-slate-600 mt-1">{{ $facility->location }}</p>
                    </div>
                    @if($facility->capacity)
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-xs font-semibold text-slate-700 shrink-0">
                            {{ $facility->capacity }} kursi
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
