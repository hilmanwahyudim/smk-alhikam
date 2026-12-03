<?php

namespace App\Http\Controllers;

use App\Models\SchoolSetting;
use App\Models\Teacher;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function __invoke(): View
    {
        return view('public.teachers', [
            'schoolSetting' => SchoolSetting::current(),
            'teachers' => Teacher::ordered()->get(),
        ]);
    }
}
