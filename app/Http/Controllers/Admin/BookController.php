<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBookRequest;
use App\Http\Requests\Admin\UpdateBookRequest;
use App\Models\Book;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        $items = Book::query()->latest('id')->paginate(10);
        return view('admin.books.index', compact('items'));
    }

    public function create(): View { return view('admin.books.create'); }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], Book::class);
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('books', config('filesystems.default'));
        }
        Book::query()->create($data);
        return redirect()->route('admin.books.index')->with('status', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        return view('admin.books.edit', ['item' => $book]);
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], Book::class, $book->id);
        if ($request->hasFile('cover')) {
            if ($book->cover) { Storage::disk(config('filesystems.default'))->delete($book->cover); }
            $data['cover'] = $request->file('cover')->store('books', config('filesystems.default'));
        }
        $book->update($data);
        return redirect()->route('admin.books.index')->with('status', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->cover) { Storage::disk(config('filesystems.default'))->delete($book->cover); }
        $book->delete();
        return redirect()->route('admin.books.index')->with('status', 'Buku berhasil dihapus.');
    }
}
