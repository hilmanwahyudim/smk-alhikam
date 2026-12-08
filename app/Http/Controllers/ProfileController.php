<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Major;
use App\Models\SchoolSetting;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $schoolSetting = SchoolSetting::current();
        $majors = Major::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();
        $achievementCount = Achievement::query()->count();

        return view('public.profile', compact('schoolSetting', 'majors', 'achievementCount'));
    }
}
