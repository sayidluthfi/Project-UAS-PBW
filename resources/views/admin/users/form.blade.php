@extends('layouts.admin')

@section('title', ($user->exists ? 'Edit' : 'Tambah') . ' Pengguna — Admin')
@section('header', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
          method="POST" class="space-y-4">
        @csrf
        @if($user->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Role *</label>
            <select name="role" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi {{ $user->exists ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
            <input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
