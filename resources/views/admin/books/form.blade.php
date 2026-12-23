@extends('layouts.admin')

@section('title', ($book->exists ? 'Edit' : 'Tambah') . ' Buku — Admin')
@section('header', $book->exists ? 'Edit Koleksi Buku' : 'Tambah Koleksi Buku')

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <form action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($book->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku *</label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Penulis *</label>
                <input type="text" name="author" value="{{ old('author', $book->author) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
                <input type="text" name="category" value="{{ old('category', $book->category) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Penerbit</label>
                <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tahun Terbit</label>
                <input type="number" name="publication_year" value="{{ old('publication_year', $book->publication_year) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ISBN</label>
                <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi Rak</label>
                <input type="text" name="shelf_location" value="{{ old('shelf_location', $book->shelf_location) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Total Stok *</label>
                <input type="number" name="stock" min="0" value="{{ old('stock', $book->stock) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stok Tersedia *</label>
                <input type="number" name="available_stock" min="0" value="{{ old('available_stock', $book->available_stock) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Sampul Buku (Opsional, maks 2MB)</label>
                <input type="file" name="cover_image" accept="image/*" class="w-full text-sm text-slate-600">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi / Sinopsis</label>
                <textarea name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $book->description) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $book->is_featured)) class="rounded border-slate-300">
                    Tampilkan sebagai Koleksi Pilihan di Beranda
                </label>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.books.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
