@extends('layouts.admin')

@section('title', 'Fasilitas — Admin')
@section('header', 'Kelola Fasilitas Perpustakaan')

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.facilities.create') }}" class="px-4 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">+ Tambah Fasilitas</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">Nama Fasilitas</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Kapasitas</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($facilities as $facility)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $facility->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $facility->location ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $facility->capacity ? $facility->capacity . ' orang' : '-' }}</td>
                        <td class="px-4 py-3">{{ $facility->is_available ? 'Tersedia' : 'Tutup' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada data fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-200">{{ $facilities->links() }}</div>
</div>
@endsection
