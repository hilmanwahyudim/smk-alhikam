<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\SchoolSetting;
use App\Models\SpmbRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

    public function statusForm(Request $request): View
    {
        $code = $request->query('code', '');

        return view('public.spmb-status', [
            'schoolSetting' => SchoolSetting::current(),
            'registration' => null,
            'searched' => false,
            'inputCode' => is_string($code) ? trim($code) : '',
            'inputPhone' => '',
        ]);
    }

    public function checkStatus(Request $request): View
    {
        $validated = $request->validate([
            'registration_code' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $normalizedCode = Str::upper(trim($validated['registration_code']));
        $inputPhone = trim($validated['phone']);
        $normalizedInputPhone = $this->normalizePhone($inputPhone);

        $candidate = SpmbRegistration::query()
            ->where('registration_code', $normalizedCode)
            ->first();

        $registration = null;

        if ($candidate !== null && $normalizedInputPhone !== '') {
            $storedPhones = array_filter([
                $this->normalizePhone((string) $candidate->phone),
                $this->normalizePhone((string) $candidate->parent_phone),
            ]);

            foreach ($storedPhones as $storedPhone) {
                if (hash_equals($storedPhone, $normalizedInputPhone)) {
                    $registration = $candidate;
                    break;
                }
            }
        }

        $registration?->load('major');

        return view('public.spmb-status', [
            'schoolSetting' => SchoolSetting::current(),
            'registration' => $registration,
            'searched' => true,
            'inputCode' => $normalizedCode,
            'inputPhone' => $inputPhone,
        ]);
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0062')) {
            return '0'.substr($digits, 4);
        }

        if (str_starts_with($digits, '620')) {
            return '0'.substr($digits, 3);
        }

        if (str_starts_with($digits, '62')) {
            return '0'.substr($digits, 2);
        }

        return $digits;
    }
}
