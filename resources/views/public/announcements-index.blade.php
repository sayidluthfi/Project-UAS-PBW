@extends('layouts.app')

@section('title', 'Pengumuman — Perpustakaan Kampus')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-6">Pengumuman Resmi</h1>

    <div class="space-y-4">
        @forelse($announcements as $ann)
            <a href="{{ route('announcements.show', $ann->slug) }}" class="block bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#0F2942] transition shadow-sm">
                <div class="flex items-center gap-2 mb-1">
                    @if($ann->priority === 'important')
                        <span class="px-2.5 py-0.5 rounded bg-amber-100 text-amber-800 text-xs font-bold uppercase">Penting</span>
                    @endif
                    <span class="text-xs text-slate-500">{{ optional($ann->published_at)->format('d M Y') }}</span>
                </div>
                <h2 class="font-bold text-lg text-slate-900">{{ $ann->title }}</h2>
                <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $ann->content }}</p>
            </a>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">Belum ada pengumuman.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $announcements->links() }}</div>
</div>
@endsection
