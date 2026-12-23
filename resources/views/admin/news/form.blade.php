@extends('layouts.admin')

@section('title', ($news->exists ? 'Edit' : 'Tambah') . ' Berita — Admin')
@section('header', $news->exists ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <form action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($news->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Judul Berita *</label>
            <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan</label>
            <input type="text" name="excerpt" value="{{ old('excerpt', $news->excerpt) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Isi Berita *</label>
            <textarea name="content" rows="6" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('content', $news->content) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Thumbnail (Opsional)</label>
            <input type="file" name="thumbnail" accept="image/*" class="w-full text-sm text-slate-600">
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $news->is_published)) class="rounded border-slate-300">
            Terbitkan sekarang
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.news.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
