<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        ]);

        $setting = SchoolSetting::query()->first() ?? new SchoolSetting();

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = ImageUploader::upload($request->file('logo'), 'settings', $setting->logo_path);
        }

        unset($validated['logo']);
        $setting->fill($validated);
        $setting->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan sekolah berhasil diperbarui.');
    }
}
