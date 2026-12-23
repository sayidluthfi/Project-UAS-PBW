@extends('layouts.admin')

@section('title', 'Program Layanan — Admin')
@section('header', 'Kelola Program & Layanan')

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.programs.create') }}" class="px-4 py-2 rounded-lg bg-[#0F2942] text-white text-sm font-semibold">+ Tambah Layanan</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">Nama Layanan</th>
                    <th class="px-4 py-3">Jadwal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($programs as $program)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $program->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $program->schedule ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $program->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.programs.edit', $program) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" class="inline" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada program layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-200">{{ $programs->links() }}</div>
</div>
@endsection
