<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = BookRequest::query();

        if ($status && in_array($status, BookRequest::STATUSES, true)) {
            $query->where('status', $status);
        }

        return view('admin.book-requests.index', [
            'requests' => $query->latest()->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function update(Request $request, BookRequest $bookRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(BookRequest::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $bookRequest->update($data);

        return redirect()->route('admin.book-requests.index')->with('success', 'Status usulan buku berhasil diperbarui.');
    }

    public function destroy(BookRequest $bookRequest): RedirectResponse
    {
        $bookRequest->delete();

        return redirect()->route('admin.book-requests.index')->with('success', 'Usulan buku berhasil dihapus.');
    }
}
