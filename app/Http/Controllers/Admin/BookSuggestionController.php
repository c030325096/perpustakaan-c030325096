<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookSuggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookSuggestionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $items = BookSuggestion::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.book-suggestions.index', compact('items', 'status'));
    }

    public function show(BookSuggestion $bookSuggestion): View
    {
        return view('admin.book-suggestions.show', ['item' => $bookSuggestion]);
    }

    public function update(Request $request, BookSuggestion $bookSuggestion): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai,ditolak'],
        ], [
            'required' => ':attribute wajib diisi.',
            'in' => ':attribute tidak valid.',
        ], ['status' => 'Status']);

        $bookSuggestion->update($data);
        return redirect()->route('admin.book-suggestions.show', $bookSuggestion)->with('status', 'Status usulan berhasil diperbarui.');
    }

    public function destroy(BookSuggestion $bookSuggestion): RedirectResponse
    {
        $bookSuggestion->delete();
        return redirect()->route('admin.book-suggestions.index')->with('status', 'Usulan buku berhasil dihapus.');
    }
}
