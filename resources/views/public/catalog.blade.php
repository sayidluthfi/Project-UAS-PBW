@extends('layouts.app')

@section('title', 'Katalog Koleksi Buku — Perpustakaan Kampus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Katalog Koleksi Buku</h1>
            <p class="text-sm text-slate-600 mt-1">Telusuri koleksi buku cetak dan referensi akademik perpustakaan.</p>
        </div>
        <a href="{{ route('book-requests.create') }}" class="inline-flex justify-center px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#0F2942] font-semibold text-sm transition">
            + Usulkan Buku Baru
        </a>
    </div>

    <!-- Filter & Search -->
    <form method="GET" action="{{ route('catalog.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari judul, penulis, ISBN..."
               class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0F2942] focus:outline-none">

        <select name="category" class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected($filters['category'] === $cat)>{{ $cat }}</option>
            @endforeach
        </select>

        <select name="availability" class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            <option value="">Semua Status Stok</option>
            <option value="available" @selected($filters['availability'] === 'available')>Tersedia</option>
            <option value="unavailable" @selected($filters['availability'] === 'unavailable')>Sedang Dipinjam / Habis</option>
        </select>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">Terapkan</button>
            <a href="{{ route('catalog.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Reset</a>
        </div>
    </form>

    <!-- Grid Buku -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($books as $book)
            <article class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between shadow-sm hover:border-[#0F2942] transition">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $book->category }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $book->available_stock > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                            {{ $book->available_stock > 0 ? 'Tersedia: ' . $book->available_stock : 'Habis' }}
                        </span>
                    </div>
                    <h2 class="font-bold text-lg text-slate-900 leading-snug">
                        <a href="{{ route('catalog.show', $book->slug) }}" class="hover:text-[#0F2942]">{{ $book->title }}</a>
                    </h2>
                    <p class="text-sm text-slate-600 mt-1">{{ $book->author }}</p>
                    <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $book->description }}</p>
                </div>

                <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Lokasi: <strong class="text-slate-700">{{ $book->shelf_location ?? '-' }}</strong></span>
                    <a href="{{ route('catalog.show', $book->slug) }}" class="font-semibold text-[#0F2942] hover:underline">Detail &rarr;</a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                Koleksi buku tidak ditemukan sesuai filter yang dipilih.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $books->links() }}</div>
</div>
@endsection
