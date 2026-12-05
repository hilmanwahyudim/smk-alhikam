<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Support\GeneratesUniqueSlug;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MajorController extends Controller
{
    use GeneratesUniqueSlug;

    public function index(): View
    {
        return view('admin.majors.index', [
            'majors' => Major::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.majors.create', [
            'major' => new Major(['sort_order' => 0, 'is_featured' => false]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMajor($request);
        $validated['slug'] = $this->makeUniqueSlug(Major::class, $validated['name']);
        $validated['summary'] = ($validated['summary'] ?? '') !== '' ? $validated['summary'] : Str::limit(strip_tags($validated['description']), 140);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = ImageUploader::upload($request->file('image'), 'majors');
        }

        unset($validated['image']);
        Major::create($validated);

        return redirect()
            ->route('admin.majors.index')
            ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Major $major): View
    {
        return view('admin.majors.edit', [
            'major' => $major,
        ]);
    }

    public function update(Request $request, Major $major): RedirectResponse
    {
        $validated = $this->validateMajor($request);
        $validated['slug'] = $this->makeUniqueSlug(Major::class, $validated['name'], $major->id);
        $validated['summary'] = ($validated['summary'] ?? '') !== '' ? $validated['summary'] : Str::limit(strip_tags($validated['description']), 140);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = ImageUploader::upload($request->file('image'), 'majors', $major->image_path);
        }

        unset($validated['image']);
        $major->update($validated);

        return redirect()
            ->route('admin.majors.index')
            ->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Major $major): RedirectResponse
    {
        ImageUploader::delete($major->image_path);
        $major->delete();

        return redirect()
            ->route('admin.majors.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }

    private function validateMajor(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:20'],
            'summary' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
