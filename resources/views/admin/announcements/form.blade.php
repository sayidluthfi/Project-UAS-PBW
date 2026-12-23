@extends('layouts.admin')

@section('title', ($announcement->exists ? 'Edit' : 'Tambah') . ' Pengumuman — Admin')
@section('header', $announcement->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <form action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
          method="POST" class="space-y-4">
        @csrf
        @if($announcement->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Judul Pengumuman *</label>
            <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Prioritas *</label>
            <select name="priority" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="normal" @selected(old('priority', $announcement->priority) === 'normal')>Normal</option>
                <option value="important" @selected(old('priority', $announcement->priority) === 'important')>Penting</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Isi Pengumuman *</label>
            <textarea name="content" rows="5" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('content', $announcement->content) }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published)) class="rounded border-slate-300">
            Terbitkan sekarang
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.announcements.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
