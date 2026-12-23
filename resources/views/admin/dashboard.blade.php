@extends('layouts.admin')

@section('title', 'Dashboard Admin — Perpustakaan Kampus')
@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-medium text-slate-500 uppercase">Total Judul Buku</p>
        <p class="text-3xl font-bold text-[#0F2942] mt-1">{{ $stats['books'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-medium text-slate-500 uppercase">Usulan Pending</p>
        <p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pending_requests'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-medium text-slate-500 uppercase">Berita &amp; Pengumuman</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $stats['news'] + $stats['announcements'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs font-medium text-slate-500 uppercase">Layanan &amp; Fasilitas</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $stats['programs'] + $stats['facilities'] }}</p>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-semibold text-slate-900">Usulan Buku Terbaru</h2>
        <a href="{{ route('admin.book-requests.index') }}" class="text-xs font-semibold text-[#0F2942] hover:underline">Kelola Semua &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Judul Buku</th>
                    <th class="px-5 py-3">Pengusul</th>
                    <th class="px-5 py-3">Prodi</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($recentRequests as $req)
                    <tr>
                        <td class="px-5 py-3 font-medium text-slate-900">{{ $req->book_title }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $req->requester_name }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $req->department }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize bg-slate-100 text-slate-700">{{ $req->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada usulan buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
