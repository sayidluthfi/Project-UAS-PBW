<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('admin.news.index', [
            'newsList' => News::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateNews($request);
        $data['slug'] = News::generateUniqueSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? now() : null;
        $data['user_id'] = $request->user()?->id;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = MediaStorageService::upload($request->file('thumbnail'), 'news');
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diterbitkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', ['news' => $news]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $data = $this->validateNews($request);
        $data['slug'] = News::generateUniqueSlug($data['title'], $news->id);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? ($news->published_at ?? now()) : null;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = MediaStorageService::upload($request->file('thumbnail'), 'news');
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function validateNews(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
