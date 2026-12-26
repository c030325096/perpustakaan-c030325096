<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $items = Announcement::query()->latest('published_at')->latest('id')->paginate(10);
        return view('admin.announcements.index', compact('items'));
    }

    public function create(): View { return view('admin.announcements.create'); }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], Announcement::class);
        Announcement::query()->create($data);
        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', ['item' => $announcement]);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], Announcement::class, $announcement->id);
        $announcement->update($data);
        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil dihapus.');
    }
}
