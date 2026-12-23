@extends('layouts.app')

@section('title', 'Program & Layanan — Perpustakaan Kampus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-2">Program &amp; Layanan Perpustakaan</h1>
    <p class="text-sm text-slate-600 mb-8">Layanan akademik yang tersedia untuk mahasiswa, dosen, dan peneliti.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($programs as $program)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <h2 class="font-bold text-lg text-slate-900">{{ $program->name }}</h2>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $program->description }}</p>
                </div>
                @if($program->schedule)
                    <p class="mt-4 pt-3 border-t border-slate-100 text-xs font-semibold text-[#0F2942]">Jadwal: {{ $program->schedule }}</p>
                @endif
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">Belum ada program layanan.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $programs->links() }}</div>
</div>
@endsection
