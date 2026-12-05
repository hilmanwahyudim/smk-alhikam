<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        return view('admin.achievements.index', [
            'achievements' => Achievement::query()->orderByDesc('year')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.achievements.create', [
            'achievement' => new Achievement(['year' => (int) date('Y')]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAchievement($request);

        if ($request->hasFile('image')) {
            $validated['image_path'] = ImageUploader::upload($request->file('image'), 'achievements');
        }

        unset($validated['image']);
        Achievement::create($validated);

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Data prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $achievement): View
    {
        return view('admin.achievements.edit', [
            'achievement' => $achievement,
        ]);
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $validated = $this->validateAchievement($request);

        if ($request->hasFile('image')) {
            $validated['image_path'] = ImageUploader::upload($request->file('image'), 'achievements', $achievement->image_path);
        }

        unset($validated['image']);
        $achievement->update($validated);

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Data prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        ImageUploader::delete($achievement->image_path);
        $achievement->delete();

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Data prestasi berhasil dihapus.');
    }

    private function validateAchievement(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'rank' => ['required', 'string', 'max:80'],
            'level' => ['required', 'string', 'max:80'],
            'year' => ['required', 'integer', 'min:1990', 'max:2100'],
            'recipient' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
