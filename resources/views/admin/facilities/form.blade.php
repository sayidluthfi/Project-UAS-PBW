@extends('layouts.admin')

@section('title', ($facility->exists ? 'Edit' : 'Tambah') . ' Fasilitas — Admin')
@section('header', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <form action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($facility->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Fasilitas *</label>
            <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $facility->location) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas (orang)</label>
                <input type="number" name="capacity" min="1" value="{{ old('capacity', $facility->capacity) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi *</label>
            <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $facility->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Foto Fasilitas (Opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600">
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $facility->is_available)) class="rounded border-slate-300">
            Tersedia untuk Digunakan
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.facilities.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
