@extends('layouts.app')

@section('title', $announcement->title . ' — Pengumuman')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('announcements.index') }}" class="text-sm font-medium text-[#0F2942] hover:underline">&larr; Kembali ke Pengumuman</a>
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm mt-4">
        <div class="flex items-center gap-2 mb-2">
            @if($announcement->priority === 'important')
                <span class="px-2.5 py-0.5 rounded bg-amber-100 text-amber-800 text-xs font-bold uppercase">Penting</span>
            @endif
            <span class="text-xs text-slate-500">{{ optional($announcement->published_at)->format('d M Y') }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-6">{{ $announcement->title }}</h1>
        <div class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $announcement->content }}</div>
    </div>
</article>
@endsection
