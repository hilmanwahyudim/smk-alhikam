<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IndustryPartner;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndustryPartnerController extends Controller
{
    public function index(): View
    {
        return view('admin.partners.index', [
            'partners' => IndustryPartner::ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.partners.create', [
            'partner' => new IndustryPartner([
                'sort_order' => 0,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePartner($request);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = ImageUploader::upload($request->file('logo'), 'partners');
        }

        unset($validated['logo']);
        IndustryPartner::create($validated);

        return redirect()
            ->route('admin.partners.index')
            ->with('success', 'Mitra industri berhasil ditambahkan.');
    }

    public function edit(IndustryPartner $partner): View
    {
        return view('admin.partners.edit', [
            'partner' => $partner,
        ]);
    }

    public function update(Request $request, IndustryPartner $partner): RedirectResponse
    {
        $validated = $this->validatePartner($request);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = ImageUploader::upload($request->file('logo'), 'partners', $partner->logo_path);
        }

        unset($validated['logo']);
        $partner->update($validated);

        return redirect()
            ->route('admin.partners.index')
            ->with('success', 'Mitra industri berhasil diperbarui.');
    }

    public function destroy(IndustryPartner $partner): RedirectResponse
    {
        ImageUploader::delete($partner->logo_path);
        $partner->delete();

        return redirect()
            ->route('admin.partners.index')
            ->with('success', 'Mitra industri berhasil dihapus.');
    }

    private function validatePartner(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sector' => ['nullable', 'string', 'max:120'],
            'major_focus' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);
    }
}
