<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookSuggestion;
use App\Models\News;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'bookCount' => Book::query()->count(),
            'newsCount' => News::query()->count(),
            'announcementCount' => Announcement::query()->count(),
            'suggestionCount' => BookSuggestion::query()->count(),
            'recentBooks' => Book::query()->latest()->take(5)->get(),
        ]);
    }
}
