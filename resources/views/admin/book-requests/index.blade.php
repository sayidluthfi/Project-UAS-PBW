@extends('layouts.admin')

@section('title', 'Usulan Buku — Admin')
@section('header', 'Kelola Usulan Buku')

@section('content')
<div class="mb-5 flex flex-wrap gap-2">
    <a href="{{ route('admin.book-requests.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !$status ? 'bg-[#0F2942] text-white' : 'bg-white border border-slate-300 text-slate-700' }}">Semua</a>
    @foreach(\App\Models\BookRequest::STATUSES as $st)
        <a href="{{ route('admin.book-requests.index', ['status' => $st]) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold capitalize {{ $status === $st ? 'bg-[#0F2942] text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
            {{ $st }}
        </a>
    @endforeach
</div>

<div class="space-y-4">
    @forelse($requests as $req)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-bold text-slate-900 text-base">{{ $req->book_title }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize bg-amber-100 text-amber-800">{{ $req->status }}</span>
                    </div>
                    <p class="text-sm text-slate-600">Penulis: {{ $req->author }} @if($req->publisher) &bull; {{ $req->publisher }} @endif ({{ $req->publication_year ?? '-' }})</p>
                    <p class="text-xs text-slate-500">Pengusul: {{ $req->requester_name }} ({{ $req->requester_id_number }}) &bull; {{ $req->department }} &bull; {{ $req->requester_email }}</p>
                    <p class="text-sm text-slate-700 pt-2">{{ $req->reason }}</p>
                </div>

                <form action="{{ route('admin.book-requests.update', $req) }}" method="POST" class="flex flex-col sm:flex-row lg:flex-col gap-2 min-w-[240px]">
                    @csrf
                    @method('PUT')
                    <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        @foreach(\App\Models\BookRequest::STATUSES as $st)
                            <option value="{{ $st }}" @selected($req->status === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="admin_notes" value="{{ $req->admin_notes }}" placeholder="Catatan admin..."
                           class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-3 py-1.5 rounded-lg bg-[#0F2942] text-white text-xs font-semibold">Simpan</button>
                    </div>
                </form>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex justify-end">
                <form action="{{ route('admin.book-requests.destroy', $req) }}" method="POST" onsubmit="return confirm('Hapus usulan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-red-600 hover:underline">Hapus Usulan</button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500 text-sm">Belum ada usulan buku.</div>
    @endforelse
</div>
<div class="mt-4">{{ $requests->links() }}</div>
@endsection
