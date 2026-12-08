<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityPhoto;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityPhotoController extends Controller
{
    public function index(): View
    {
        return view('admin.activities.index', [
            'activities' => ActivityPhoto::query()->orderByDesc('activity_date')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.activities.create', [
            'activity' => new ActivityPhoto(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'activity_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $validated['image_path'] = ImageUploader::upload($request->file('image'), 'activities');
        unset($validated['image']);

        ActivityPhoto::create($validated);

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Foto kegiatan berhasil ditambahkan.');
    }

    public function edit(ActivityPhoto $activity): View
    {
        return view('admin.activities.edit', [
            'activity' => $activity,
        ]);
    }

    public function update(Request $request, ActivityPhoto $activity): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'activity_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = ImageUploader::upload($request->file('image'), 'activities', $activity->image_path);
        }

        unset($validated['image']);
        $activity->update($validated);

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Foto kegiatan berhasil diperbarui.');
    }

    public function destroy(ActivityPhoto $activity): RedirectResponse
    {
        ImageUploader::delete($activity->image_path);
        $activity->delete();

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Foto kegiatan berhasil dihapus.');
    }
}
