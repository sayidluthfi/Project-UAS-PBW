@extends('layouts.app')

@section('title', $book->title . ' — Katalog Perpustakaan')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('catalog.index') }}" class="inline-flex items-center text-sm font-medium text-[#0F2942] hover:underline mb-6">
        &larr; Kembali ke Katalog Koleksi
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col md:flex-row gap-6">
            @if($book->cover_image)
                <div class="w-44 shrink-0">
                    <img src="{{ str_starts_with($book->cover_image, 'http') ? $book->cover_image : asset('storage/' . $book->cover_image) }}"
                         alt="Sampul {{ $book->title }}"
                         class="w-full rounded-xl border border-slate-200 shadow-sm object-cover">
                </div>
            @endif
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $book->category }}</span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $book->available_stock > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                        {{ $book->available_stock > 0 ? 'Tersedia (' . $book->available_stock . ' dari ' . $book->stock . ' eksemplar)' : 'Sedang Dipinjam Semua' }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $book->title }}</h1>
                <p class="text-base text-slate-600 mt-1">Penulis: <span class="font-medium text-slate-800">{{ $book->author }}</span></p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 my-6 p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm">
            <div>
                <p class="text-xs text-slate-500">Penerbit</p>
                <p class="font-semibold text-slate-800">{{ $book->publisher ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Tahun Terbit</p>
                <p class="font-semibold text-slate-800">{{ $book->publication_year ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">ISBN</p>
                <p class="font-semibold text-slate-800">{{ $book->isbn ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Lokasi Rak</p>
                <p class="font-semibold text-slate-800">{{ $book->shelf_location ?? '-' }}</p>
            </div>
        </div>

        <div>
            <h2 class="font-bold text-slate-900 mb-2">Sinopsis / Deskripsi</h2>
            <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $book->description ?? 'Tidak ada deskripsi tambahan.' }}</p>
        </div>
    </div>

    @if($relatedBooks->isNotEmpty())
        <div class="mt-10">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Koleksi Serupa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($relatedBooks as $rel)
                    <a href="{{ route('catalog.show', $rel->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-[#0F2942] transition">
                        <h3 class="font-semibold text-sm text-slate-900">{{ $rel->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $rel->author }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
