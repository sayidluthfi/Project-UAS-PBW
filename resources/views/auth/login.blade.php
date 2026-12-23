@extends('layouts.app')

@section('title', 'Masuk Staff — Perpustakaan Kampus')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Masuk Staff Perpustakaan</h1>
            <p class="text-sm text-slate-600 mt-1">Gunakan akun Admin atau Editor untuk mengelola portal.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0F2942] focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0F2942] focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Ingat sesi saya
            </label>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#0F2942] hover:bg-slate-800 text-white font-semibold text-sm transition">
                Masuk ke Panel Admin
            </button>
        </form>
    </div>
</div>
@endsection
