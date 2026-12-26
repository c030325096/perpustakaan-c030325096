<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLibraryProfileRequest;
use App\Models\LibraryProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LibraryProfileController extends Controller
{
    public function edit(): View
    {
        $profile = LibraryProfile::query()->first() ?? new LibraryProfile();
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(UpdateLibraryProfileRequest $request): RedirectResponse
    {
        $profile = LibraryProfile::query()->first() ?? new LibraryProfile();
        $data = $request->validated();
    if ($request->hasFile('greeting_photo')) {
    $file = $request->file('greeting_photo');
    $disk = Storage::disk(config('filesystems.default'));
    $path = 'profile/' . $file->hashName();

    $saved = $disk->put($path, file_get_contents($file->getPathname()));
    abort_unless($saved, 500, 'Foto gagal disimpan.');

    if ($profile->greeting_photo) {
        $disk->delete($profile->greeting_photo);
    }
    $data['greeting_photo'] = $path;
}
        $profile->fill($data);
        $profile->save();
        return redirect()->route('admin.profile.edit')->with('status', 'Profil perpustakaan berhasil disimpan.');
    }
}
