<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\SchoolSetting;
use App\Models\SpmbRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SpmbRegistrationController extends Controller
{
    public function create(): View
    {
        return view('public.spmb', [
            'schoolSetting' => SchoolSetting::current(),
            'majors' => Major::all(),
            'waves' => SpmbRegistration::WAVES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'nisn' => ['nullable', 'string', 'max:20'],
            'origin_school' => ['required', 'string', 'max:150'],
            'major_id' => ['nullable', 'integer', 'exists:majors,id'],
            'wave' => ['required', 'string', Rule::in(SpmbRegistration::WAVES)],
            'phone' => ['required', 'string', 'max:30'],
            'parent_name' => ['required', 'string', 'max:150'],
            'parent_phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $registration = SpmbRegistration::create([
            ...$validated,
            'registration_code' => SpmbRegistration::generateRegistrationCode(),
            'status' => SpmbRegistration::STATUS_PENDING,
        ]);

        return redirect()
            ->route('spmb.create')
            ->with('status', 'Pendaftaran SPMB online Anda berhasil dikirim. Simpan kode pendaftaran di bawah ini untuk verifikasi berkas.')
            ->with('registration_code', $registration->registration_code)
            ->with('registered_name', $registration->full_name);
    }
}
