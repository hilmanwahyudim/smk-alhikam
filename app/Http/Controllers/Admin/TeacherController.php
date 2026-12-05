<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(): View
    {
        return view('admin.teachers.index', [
            'teachers' => Teacher::ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.teachers.create', [
            'teacher' => new Teacher(['sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTeacher($request);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = ImageUploader::upload($request->file('photo'), 'teachers');
        }

        unset($validated['photo']);
        Teacher::create($validated);

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Profil guru berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher): View
    {
        return view('admin.teachers.edit', [
            'teacher' => $teacher,
        ]);
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $validated = $this->validateTeacher($request);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = ImageUploader::upload($request->file('photo'), 'teachers', $teacher->photo_path);
        }

        unset($validated['photo']);
        $teacher->update($validated);

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Profil guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        ImageUploader::delete($teacher->photo_path);
        $teacher->delete();

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Profil guru berhasil dihapus.');
    }

    private function validateTeacher(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:120'],
            'subject' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
