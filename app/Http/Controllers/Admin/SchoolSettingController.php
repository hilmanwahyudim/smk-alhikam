<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SchoolSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'schoolSetting' => SchoolSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'tagline' => ['required', 'string', 'max:255'],
            'founded_year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'history' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:120'],
            'cbt_url' => ['required', 'url', 'max:255'],
            'elearning_url' => ['required', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'spmb_title' => ['nullable', 'string', 'max:255'],
            'spmb_wave_1' => ['nullable', 'string', 'max:500'],
            'spmb_wave_2' => ['nullable', 'string', 'max:500'],
            'spmb_wave_3' => ['nullable', 'string', 'max:500'],
            'spmb_requirements' => ['nullable', 'string', 'max:2000'],
            'spmb_form_url' => ['nullable', 'url', 'max:255'],
            'spmb_service_hours' => ['nullable', 'string', 'max:255'],
            'spmb_wa_1_name' => ['nullable', 'string', 'max:120'],
            'spmb_wa_1_number' => ['nullable', 'string', 'max:50'],
            'spmb_wa_2_name' => ['nullable', 'string', 'max:120'],
            'spmb_wa_2_number' => ['nullable', 'string', 'max:50'],
            'spmb_brochure' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'remove_spmb_brochure' => ['nullable', 'boolean'],
        ]);

        $setting = SchoolSetting::query()->first() ?? new SchoolSetting;

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = ImageUploader::upload($request->file('logo'), 'settings', $setting->logo_path);
        }

        if ($request->hasFile('hero_image')) {
            $validated['hero_image_path'] = ImageUploader::upload($request->file('hero_image'), 'settings', $setting->hero_image_path);
        } elseif ($request->boolean('remove_hero_image')) {
            ImageUploader::delete($setting->hero_image_path);
            $validated['hero_image_path'] = null;
        }

        if ($request->hasFile('spmb_brochure')) {
            $validated['spmb_brochure_path'] = $this->uploadBrochurePdf($request->file('spmb_brochure'), $setting->spmb_brochure_path);
        } elseif ($request->boolean('remove_spmb_brochure')) {
            $this->deleteBrochurePdf($setting->spmb_brochure_path);
            $validated['spmb_brochure_path'] = null;
        }

        unset(
            $validated['logo'],
            $validated['hero_image'],
            $validated['remove_hero_image'],
            $validated['spmb_brochure'],
            $validated['remove_spmb_brochure'],
        );

        $setting->fill($validated);
        $setting->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan sekolah berhasil diperbarui.');
    }

    /**
     * Store an uploaded SPMB brochure PDF under public/uploads/settings and clean up any previous brochure file.
     */
    private function uploadBrochurePdf(UploadedFile $file, ?string $oldPath = null): string
    {
        $targetDir = public_path('uploads/settings');
        File::ensureDirectoryExists($targetDir);

        $filename = 'spmb-brosur-'.uniqid().'-'.Str::lower(Str::random(6)).'.pdf';
        $file->move($targetDir, $filename);

        if ($oldPath !== null) {
            $this->deleteBrochurePdf($oldPath);
        }

        return '/uploads/settings/'.$filename;
    }

    /**
     * Delete a previously uploaded SPMB brochure file strictly within public/uploads/settings.
     */
    private function deleteBrochurePdf(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/settings/') || str_contains($path, '..')) {
            return;
        }

        $settingsUploadsRoot = realpath(public_path('uploads/settings'));
        $fullPath = realpath(public_path(ltrim($path, '/')));

        if (! $settingsUploadsRoot || ! $fullPath) {
            return;
        }

        $normalizedRoot = rtrim($settingsUploadsRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        if (! str_starts_with($fullPath, $normalizedRoot)) {
            return;
        }

        if (File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
