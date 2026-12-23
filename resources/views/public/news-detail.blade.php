@extends('layouts.app')

@section('title', $news->title . ' — Berita Perpustakaan')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('news.index') }}" class="text-sm font-medium text-[#0F2942] hover:underline">&larr; Kembali ke Berita</a>
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm mt-4">
        <p class="text-xs text-slate-500 mb-2">{{ optional($news->published_at)->format('d M Y') }}</p>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-6">{{ $news->title }}</h1>
        <div class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $news->content }}</div>
    </div>
</article>
@endsection
