@extends('layouts.app')

@section('title', 'Form Usulan Buku — Perpustakaan Kampus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">Modul Khusus Layanan Koleksi</span>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Form Usulan Pengadaan Buku</h1>
        <p class="text-sm text-slate-600 mt-1">Mahasiswa dan dosen dapat mengusulkan buku baru yang belum tersedia di katalog perpustakaan.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Form -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Data Pengusul &amp; Buku yang Diusulkan</h2>
            <form action="{{ route('book-requests.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="requester_name" value="{{ old('requester_name') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('requester_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">NIM / NIP *</label>
                        <input type="text" name="requester_id_number" value="{{ old('requester_id_number') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('requester_id_number') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email Kampus *</label>
                        <input type="email" name="requester_email" value="{{ old('requester_email') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('requester_email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Program Studi / Unit *</label>
                        <input type="text" name="department" value="{{ old('department') }}" placeholder="Sistem Informasi Kota Cerdas" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('department') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku *</label>
                        <input type="text" name="book_title" value="{{ old('book_title') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('book_title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Penulis *</label>
                        <input type="text" name="author" value="{{ old('author') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('author') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Penerbit</label>
                        <input type="text" name="publisher" value="{{ old('publisher') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tahun Terbit</label>
                        <input type="number" name="publication_year" value="{{ old('publication_year') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('publication_year') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">ISBN</label>
                        <input type="text" name="isbn" value="{{ old('isbn') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alasan / Kebutuhan Akademik *</label>
                        <textarea name="reason" rows="3" required placeholder="Jelaskan relevansi buku dengan mata kuliah atau penelitian..."
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('reason') }}</textarea>
                        @error('reason') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#0F2942] hover:bg-slate-800 text-white font-semibold text-sm transition">
                    Kirim Usulan Buku
                </button>
            </form>
        </div>

        <!-- Daftar Status Usulan Terbaru -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Status Usulan Terbaru</h2>
            <div class="divide-y divide-slate-200">
                @forelse($recentRequests as $req)
                    <div class="py-3 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold text-sm text-slate-900">{{ $req->book_title }}</p>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold capitalize shrink-0
                                {{ match($req->status) {
                                    'approved' => 'bg-emerald-100 text-emerald-800',
                                    'purchased' => 'bg-indigo-100 text-indigo-800',
                                    'rejected' => 'bg-red-100 text-red-700',
                                    default => 'bg-amber-100 text-amber-800',
                                } }}">
                                {{ $req->status }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 mt-0.5">{{ $req->author }} &bull; Diusulkan oleh {{ $req->requester_name }} ({{ $req->department }})</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada usulan buku.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
