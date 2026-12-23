<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'featuredBooks' => Book::query()
                ->orderByDesc('is_featured')
                ->latest()
                ->orderByDesc('id')
                ->take(4)
                ->get(),
            'latestNews' => News::query()
                ->where('is_published', true)
                ->orderByRaw('CASE WHEN published_at IS NULL THEN 1 ELSE 0 END')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3)
                ->get(),
            'announcements' => Announcement::query()
                ->where('is_published', true)
                ->orderByRaw('CASE WHEN published_at IS NULL THEN 1 ELSE 0 END')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(4)
                ->get(),
            'programs' => Program::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->take(3)
                ->get(),
            'facilities' => Facility::query()
                ->where('is_available', true)
                ->orderBy('id')
                ->take(3)
                ->get(),
            'totalBooks' => (int) Book::query()->sum('stock'),
            'totalTitles' => Book::query()->count(),
        ]);
    }

    public function catalog(Request $request): View
    {
        $query = Book::query();

        $rawSearch = $request->query('q', '');
        $search = is_string($rawSearch) ? trim($rawSearch) : '';

        if ($search !== '') {
            $pattern = '%' . mb_strtolower($search, 'UTF-8') . '%';
            $query->where(function ($q) use ($pattern) {
                $q->whereRaw('LOWER(title) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(author) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(publisher) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(isbn) LIKE ?', [$pattern]);
            });
        }

        $rawCategory = $request->query('category', '');
        $category = is_string($rawCategory) ? trim($rawCategory) : '';

        if ($category !== '') {
            $query->where('category', $category);
        }

        $rawAvailability = $request->query('availability', '');
        $availability = is_string($rawAvailability) && in_array($rawAvailability, ['available', 'unavailable'], true)
            ? $rawAvailability
            : '';

        if ($availability === 'available') {
            $query->where('available_stock', '>', 0);
        } elseif ($availability === 'unavailable') {
            $query->where('available_stock', '<=', 0);
        }

        $categories = Book::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('public.catalog', [
            'books' => $query->latest()->orderByDesc('id')->paginate(9)->withQueryString(),
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'category' => $category,
                'availability' => $availability,
            ],
        ]);
    }

    public function bookDetail(string $slug): View
    {
        $book = Book::query()->where('slug', $slug)->firstOrFail();

        $relatedBooks = filled($book->category)
            ? Book::query()
                ->where('category', $book->category)
                ->where('id', '!=', $book->id)
                ->latest()
                ->orderByDesc('id')
                ->take(3)
                ->get()
            : collect();

        return view('public.book-detail', [
            'book' => $book,
            'relatedBooks' => $relatedBooks,
        ]);
    }

    public function bookRequestForm(): View
    {
        return view('public.book-request', [
            // Hindari mengekspos data pribadi pengusul (email & NIM/NIDN) ke halaman publik
            'recentRequests' => BookRequest::query()
                ->select([
                    'id',
                    'book_title',
                    'author',
                    'publisher',
                    'publication_year',
                    'department',
                    'status',
                    'created_at',
                ])
                ->latest()
                ->orderByDesc('id')
                ->take(8)
                ->get(),
        ]);
    }

    public function storeBookRequest(Request $request): RedirectResponse
    {
        $maxYear = (int) date('Y') + 1;

        $data = $request->validate([
            'requester_name' => ['required', 'string', 'max:255'],
            'requester_id_number' => ['required', 'string', 'max:50'],
            'requester_email' => ['required', 'email', 'max:255'],
            'department' => ['required', 'string', 'max:120'],
            'book_title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'min:1900', "max:{$maxYear}"],
            'isbn' => ['nullable', 'string', 'max:30'],
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $data['status'] = 'pending';
        BookRequest::create($data);

        return redirect()
            ->route('book-requests.create')
            ->with('success', 'Usulan buku Anda berhasil dikirim dan sedang menunggu tinjauan tim perpustakaan.');
    }

    public function newsIndex(): View
    {
        return view('public.news-index', [
            'newsList' => News::query()
                ->where('is_published', true)
                ->orderByRaw('CASE WHEN published_at IS NULL THEN 1 ELSE 0 END')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(6)
                ->withQueryString(),
        ]);
    }

    public function newsDetail(string $slug): View
    {
        $news = News::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('public.news-detail', ['news' => $news]);
    }

    public function announcementsIndex(): View
    {
        return view('public.announcements-index', [
            'announcements' => Announcement::query()
                ->where('is_published', true)
                ->orderByRaw('CASE WHEN published_at IS NULL THEN 1 ELSE 0 END')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(8)
                ->withQueryString(),
        ]);
    }

    public function announcementDetail(string $slug): View
    {
        $announcement = Announcement::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('public.announcement-detail', ['announcement' => $announcement]);
    }

    public function profile(): View
    {
        return view('public.profile');
    }

    public function programs(): View
    {
        return view('public.programs', [
            'programs' => Program::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->paginate(9)
                ->withQueryString(),
        ]);
    }

    public function facilities(): View
    {
        return view('public.facilities', [
            'facilities' => Facility::query()
                ->where('is_available', true)
                ->orderBy('id')
                ->paginate(9)
                ->withQueryString(),
        ]);
    }
}