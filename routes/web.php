<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BookSuggestionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\LibraryProfileController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookSuggestion;
use App\Models\LibraryProfile;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $profile = LibraryProfile::query()->first();
    $featuredBooks = Book::query()->published()->latest()->take(4)->get();
    $latestNews = News::query()->published()->latest('published_at')->take(3)->get();
    $latestAnnouncements = Announcement::query()->published()->latest('published_at')->take(3)->get();
    $studyPrograms = StudyProgram::query()->orderBy('name')->get();

    return view('public.home', compact('profile', 'featuredBooks', 'latestNews', 'latestAnnouncements', 'studyPrograms'));
})->name('home');

Route::get('/katalog', function (Request $request) {
    $q = trim((string) $request->query('q', ''));
    $category = trim((string) $request->query('kategori', 'Semua'));

    $booksQuery = Book::query()->published();

    if ($q !== '') {
        $keyword = mb_strtolower($q);
        $booksQuery->where(function ($query) use ($keyword) {
            $query->whereRaw('LOWER(title) like ?', ['%'.$keyword.'%'])
                ->orWhereRaw('LOWER(author) like ?', ['%'.$keyword.'%'])
                ->orWhereRaw('LOWER(isbn) like ?', ['%'.$keyword.'%'])
                ->orWhereRaw('LOWER(category) like ?', ['%'.$keyword.'%']);
        });
    }

    if ($category !== '' && $category !== 'Semua') {
        $booksQuery->where('category', $category);
    }

    $books = $booksQuery->orderBy('title')->paginate(8)->withQueryString();
    $categories = Book::query()->published()->whereNotNull('category')->where('category', '!=', '')
        ->select('category')->distinct()->orderBy('category')->pluck('category');
    $total = Book::query()->published()->count();

    return view('public.catalog.index', [
        'books' => $books,
        'categories' => $categories,
        'activeCategory' => $category ?: 'Semua',
        'q' => $q,
        'total' => $total,
    ]);
})->name('catalog.index');

Route::get('/katalog/{slug}', function (string $slug) {
    $book = Book::query()->published()->where('slug', $slug)->firstOrFail();
    $relatedBooks = Book::query()->published()
        ->where('id', '!=', $book->id)
        ->where('category', $book->category)
        ->orderBy('title')
        ->take(3)
        ->get();

    if ($relatedBooks->count() < 2) {
        $relatedBooks = Book::query()->published()->where('id', '!=', $book->id)->latest()->take(3)->get();
    }

    return view('public.catalog.show', compact('book', 'relatedBooks'));
})->name('catalog.show');

Route::get('/berita', function () {
    $news = News::query()->published()->latest('published_at')->paginate(6);
    return view('public.news.index', compact('news'));
})->name('news.index');

Route::get('/berita/{slug}', function (string $slug) {
    $item = News::query()->published()->where('slug', $slug)->firstOrFail();
    $others = News::query()->published()->where('id', '!=', $item->id)->latest('published_at')->take(3)->get();
    return view('public.news.show', compact('item', 'others'));
})->name('news.show');

Route::get('/pengumuman', function () {
    $announcements = Announcement::query()->published()->latest('published_at')->paginate(6);
    return view('public.announcements.index', compact('announcements'));
})->name('announcements.index');

Route::get('/pengumuman/{slug}', function (string $slug) {
    $item = Announcement::query()->published()->where('slug', $slug)->firstOrFail();
    $others = Announcement::query()->published()->where('id', '!=', $item->id)->latest('published_at')->take(3)->get();
    return view('public.announcements.show', compact('item', 'others'));
})->name('announcements.show');

Route::get('/usulan-buku', function () {
    $categories = Book::query()->published()->whereNotNull('category')->where('category', '!=', '')
        ->select('category')->distinct()->orderBy('category')->pluck('category');
    $studyPrograms = StudyProgram::query()->orderBy('name')->pluck('name');
    return view('public.suggestions.create', compact('categories', 'studyPrograms'));
})->name('suggestions.create');

Route::post('/usulan-buku', function (Request $request) {
    $validated = $request->validate([
        'nama' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:255'],
        'prodi' => ['required', 'string', 'max:100'],
        'kategori' => ['required', 'string', 'max:100'],
        'judul' => ['required', 'string', 'max:200'],
        'penulis' => ['required', 'string', 'max:150'],
        'alasan' => ['required', 'string', 'max:1000'],
        'tahun' => ['nullable', 'digits:4'],
        'isbn' => ['nullable', 'string', 'max:100'],
    ], [
        'required' => ':attribute wajib diisi.',
        'email' => 'Format :attribute tidak valid.',
        'max' => ':attribute maksimal :max karakter.',
        'digits' => ':attribute harus :digits digit.',
    ], [
        'nama' => 'Nama lengkap',
        'email' => 'Email kampus',
        'prodi' => 'Program studi/unit',
        'kategori' => 'Kategori',
        'judul' => 'Judul buku',
        'penulis' => 'Penulis',
        'alasan' => 'Alasan pengusulan',
        'tahun' => 'Tahun terbit',
        'isbn' => 'ISBN/penerbit',
    ]);

    BookSuggestion::query()->create([
        'name' => $validated['nama'],
        'email' => $validated['email'],
        'program_studi' => $validated['prodi'],
        'category' => $validated['kategori'],
        'book_title' => $validated['judul'],
        'author' => $validated['penulis'],
        'year' => $validated['tahun'] ?? null,
        'isbn_publisher' => $validated['isbn'] ?? null,
        'reason' => $validated['alasan'],
        'status' => 'baru',
    ]);

    return back()->with('success', 'Usulan buku berhasil dikirim. Terima kasih, tim perpustakaan akan meninjau usulan Anda.');
})->name('suggestions.store');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('news', NewsController::class)->except('show');
        Route::resource('announcements', AnnouncementController::class)->except('show');
        Route::resource('books', BookController::class)->except('show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::resource('study-programs', StudyProgramController::class)->except('show');
        Route::resource('facilities', FacilityController::class)->except('show');
        Route::get('profile', [LibraryProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [LibraryProfileController::class, 'update'])->name('profile.update');
        Route::get('book-suggestions', [BookSuggestionController::class, 'index'])->name('book-suggestions.index');
        Route::get('book-suggestions/{bookSuggestion}', [BookSuggestionController::class, 'show'])->name('book-suggestions.show');
        Route::patch('book-suggestions/{bookSuggestion}', [BookSuggestionController::class, 'update'])->name('book-suggestions.update');
        Route::delete('book-suggestions/{bookSuggestion}', [BookSuggestionController::class, 'destroy'])->name('book-suggestions.destroy');
    });
});

require __DIR__.'/auth.php';
