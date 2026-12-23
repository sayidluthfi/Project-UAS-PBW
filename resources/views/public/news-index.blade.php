@extends('layouts.app')

@section('title', 'Berita Perpustakaan — Perpustakaan Kampus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-6">Berita &amp; Kegiatan</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($newsList as $item)
            <article class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-sm">
                <div>
                    <p class="text-xs text-slate-500 mb-2">{{ optional($item->published_at)->format('d M Y') }}</p>
                    <h2 class="font-bold text-lg text-slate-900 leading-snug">
                        <a href="{{ route('news.show', $item->slug) }}" class="hover:text-[#0F2942]">{{ $item->title }}</a>
                    </h2>
                    <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $item->excerpt ?? \Illuminate\Support\Str::limit($item->content, 120) }}</p>
                </div>
                <a href="{{ route('news.show', $item->slug) }}" class="mt-4 text-sm font-semibold text-[#0F2942] hover:underline">Baca selengkapnya &rarr;</a>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">Belum ada berita.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $newsList->links() }}</div>
</div>
@endsection
