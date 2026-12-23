<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'books' => Book::count(),
                'pending_requests' => BookRequest::where('status', 'pending')->count(),
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'programs' => Program::count(),
                'facilities' => Facility::count(),
                'users' => User::count(),
            ],
            'recentRequests' => BookRequest::latest()->take(5)->get(),
        ]);
    }
}
