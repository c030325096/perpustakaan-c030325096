<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudyProgramRequest;
use App\Http\Requests\Admin\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $items = StudyProgram::query()->orderBy('name')->paginate(10);
        return view('admin.study-programs.index', compact('items'));
    }

    public function create(): View { return view('admin.study-programs.create'); }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['name'], StudyProgram::class);
        $data['book_count'] = $data['book_count'] ?? 0;
        StudyProgram::query()->create($data);
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', ['item' => $studyProgram]);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['name'], StudyProgram::class, $studyProgram->id);
        $data['book_count'] = $data['book_count'] ?? 0;
        $studyProgram->update($data);
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
