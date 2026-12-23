@extends('layouts.app')

@section('title', 'Fasilitas — Perpustakaan Kampus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-2">Fasilitas Perpustakaan</h1>
    <p class="text-sm text-slate-600 mb-8">Sarana dan ruang belajar yang dapat dimanfaatkan sivitas akademika.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($facilities as $facility)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <h2 class="font-bold text-lg text-slate-900">{{ $facility->name }}</h2>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $facility->description }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>{{ $facility->location ?? '-' }}</span>
                    @if($facility->capacity)
                        <span class="font-semibold text-slate-800">Kapasitas: {{ $facility->capacity }} orang</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">Belum ada data fasilitas.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $facilities->links() }}</div>
</div>
@endsection
