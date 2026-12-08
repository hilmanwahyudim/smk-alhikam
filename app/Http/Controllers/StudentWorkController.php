<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\SchoolSetting;
use App\Models\StudentWork;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentWorkController extends Controller
{
    public function __invoke(Request $request): View
    {
        $activeMajor = $request->string('major')->trim()->lower()->toString();

        $majors = Major::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $works = StudentWork::query()
            ->with('major')
            ->when($activeMajor !== '', function ($query) use ($activeMajor) {
                $query->whereHas('major', fn ($majorQuery) => $majorQuery->where('slug', $activeMajor));
            })
            ->ordered()
            ->get();

        return view('public.works', [
            'schoolSetting' => SchoolSetting::current(),
            'majors' => $majors,
            'works' => $works,
            'activeMajor' => $activeMajor,
        ]);
    }
}
