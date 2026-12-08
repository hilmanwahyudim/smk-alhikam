<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\StudentWork;
use App\Support\GeneratesUniqueSlug;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentWorkController extends Controller
{
    use GeneratesUniqueSlug;

    public function index(): View
    {
        return view('admin.works.index', [
            'works' => StudentWork::query()->with('major')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.works.create', [
            'work' => new StudentWork(['sort_order' => 0, 'is_featured' => false]),
            'majors' => Major::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateWork($request);
        $validated['slug'] = $this->makeUniqueSlug(StudentWork::class, $validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = ImageUploader::upload($request->file('image'), 'works');
        }

        unset($validated['image']);
        StudentWork::create($validated);

        return redirect()
            ->route('admin.works.index')
            ->with('success', 'Karya siswa berhasil ditambahkan.');
    }

    public function edit(StudentWork $work): View
    {
        return view('admin.works.edit', [
            'work' => $work,
            'majors' => Major::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, StudentWork $work): RedirectResponse
    {
        $validated = $this->validateWork($request);
        $validated['slug'] = $this->makeUniqueSlug(StudentWork::class, $validated['title'], $work->id);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = ImageUploader::upload($request->file('image'), 'works', $work->image_path);
        }

        unset($validated['image']);
        $work->update($validated);

        return redirect()
            ->route('admin.works.index')
            ->with('success', 'Karya siswa berhasil diperbarui.');
    }

    public function destroy(StudentWork $work): RedirectResponse
    {
        ImageUploader::delete($work->image_path);
        $work->delete();

        return redirect()
            ->route('admin.works.index')
            ->with('success', 'Karya siswa berhasil dihapus.');
    }

    private function validateWork(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'student_name' => ['required', 'string', 'max:150'],
            'class_year' => ['required', 'string', 'max:80'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);
    }
}
