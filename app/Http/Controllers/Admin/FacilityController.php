<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $items = Facility::query()->latest('id')->paginate(10);
        return view('admin.facilities.index', compact('items'));
    }

    public function create(): View { return view('admin.facilities.create'); }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('facilities', config('filesystems.default'));
        }
        Facility::query()->create($data);
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', ['item' => $facility]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            if ($facility->image) { Storage::disk(config('filesystems.default'))->delete($facility->image); }
            $data['image'] = $request->file('image')->store('facilities', config('filesystems.default'));
        }
        $facility->update($data);
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        if ($facility->image) { Storage::disk(config('filesystems.default'))->delete($facility->image); }
        $facility->delete();
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
