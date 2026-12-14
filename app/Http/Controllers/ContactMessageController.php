<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function create(): View
    {
        return view('public.contact', [
            'schoolSetting' => SchoolSetting::current(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create([
            ...$validated,
            'is_read' => false,
        ]);

        return redirect()
            ->route('contact.create')
            ->with('status', 'Terima kasih! Pesan dan saran Anda telah berhasil dikirim. Tim kami akan segera menindaklanjutinya.');
    }
}
