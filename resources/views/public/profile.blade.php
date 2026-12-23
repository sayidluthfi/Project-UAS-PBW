@extends('layouts.app')

@section('title', 'Profil & Visi Misi — Perpustakaan Kampus')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">Profil Institusi</span>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1 mb-4">Tentang Perpustakaan Kampus</h1>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Perpustakaan Kampus berperan sebagai unit penunjang akademik yang menyediakan sumber belajar tercetak maupun digital, layanan literasi informasi, serta ruang kolaborasi bagi mahasiswa dan dosen di lingkungan Program Studi Sistem Informasi Kota Cerdas.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900 mb-3">Visi</h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                Menjadi pusat layanan informasi ilmiah dan literasi digital yang unggul dalam mendukung pembelajaran, riset, dan inovasi sivitas akademika.
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900 mb-3">Misi</h2>
            <ul class="space-y-2 text-sm text-slate-600 list-disc list-inside">
                <li>Mengelola koleksi referensi akademik secara terstruktur dan mudah diakses.</li>
                <li>Menyelenggarakan layanan sirkulasi, literasi informasi, dan bebas pustaka.</li>
                <li>Mendorong keterlibatan aktif sivitas akademika dalam pengadaan buku baru.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
