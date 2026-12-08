<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\SchoolSetting;
use Illuminate\View\View;

class AcademicController extends Controller
{
    public function __invoke(): View
    {
        $schoolSetting = SchoolSetting::current();
        $majors = Major::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();

        return view('public.academic', compact('schoolSetting', 'majors'));
    }
}
