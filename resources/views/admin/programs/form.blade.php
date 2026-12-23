@extends('layouts.admin')

@section('title', ($program->exists ? 'Edit' : 'Tambah') . ' Layanan — Admin')
@section('header', $program->exists ? 'Edit Program Layanan' : 'Tambah Program Layanan')

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <form action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}"
          method="POST" class="space-y-4">
        @csrf
        @if($program->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Program / Layanan *</label>
            <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan</label>
            <input type="text" name="summary" value="{{ old('summary', $program->summary) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Jadwal Layanan</label>
            <input type="text" name="schedule" value="{{ old('schedule', $program->schedule) }}" placeholder="Senin–Jumat, 08.00–17.00 WITA" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Lengkap *</label>
            <textarea name="description" rows="5" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $program->description) }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active)) class="rounded border-slate-300">
            Layanan Aktif
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.programs.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
