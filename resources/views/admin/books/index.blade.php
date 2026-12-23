@extends('layouts.admin')

@section('title', 'Katalog Buku — Admin')
@section('header', 'Katalog Koleksi Buku')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <form method="GET" class="flex gap-2 w-full sm:w-80">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, penulis, ISBN..."
               class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#0F2942] focus:outline-none">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Cari</button>
    </form>
    <a href="{{ route('admin.books.create') }}" class="inline-flex justify-center px-4 py-2 rounded-lg bg-[#0F2942] hover:bg-slate-800 text-white text-sm font-semibold">
        + Tambah Buku
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">Judul &amp; Penulis</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Rak</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($books as $book)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $book->title }}</p>
                            <p class="text-xs text-slate-500">{{ $book->author }} &bull; {{ $book->isbn ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $book->category }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $book->shelf_location ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="font-semibold {{ $book->available_stock > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                {{ $book->available_stock }} / {{ $book->stock }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.books.edit', $book) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Data buku tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-200">{{ $books->links() }}</div>
</div>
@endsection
