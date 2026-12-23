<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.programs.index', [
            'programs' => Program::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new Program(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['slug'] = Program::generateUniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        Program::create($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program layanan berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', ['program' => $program]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['slug'] = Program::generateUniqueSlug($data['name'], $program->id);
        $data['is_active'] = $request->boolean('is_active');

        $program->update($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program layanan berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Program layanan berhasil dihapus.');
    }

    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'schedule' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
