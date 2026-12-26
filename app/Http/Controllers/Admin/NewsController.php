<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\News;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $items = News::query()->latest('published_at')->latest('id')->paginate(10);
        return view('admin.news.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], News::class);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', config('filesystems.default'));
        }
        News::query()->create($data);
        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', ['item' => $news]);
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], News::class, $news->id);
        if ($request->hasFile('image')) {
            if ($news->image) { Storage::disk(config('filesystems.default'))->delete($news->image); }
            $data['image'] = $request->file('image')->store('news', config('filesystems.default'));
        }
        $news->update($data);
        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        if ($news->image) { Storage::disk(config('filesystems.default'))->delete($news->image); }
        $news->delete();
        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dihapus.');
    }
}
