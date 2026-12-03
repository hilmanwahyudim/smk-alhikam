<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowcaseController extends Controller
{
    public function __invoke(Request $request): View
    {
        $activeLevel = $request->string('level')->trim()->toString();

        $levels = Achievement::query()
            ->select('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $achievements = Achievement::query()
            ->when($activeLevel !== '', fn ($q) => $q->where('level', $activeLevel))
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->get();

        $photos = ActivityPhoto::query()
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->get();

        return view('public.showcase', [
            'schoolSetting' => SchoolSetting::current(),
            'achievements' => $achievements,
            'levels' => $levels,
            'activeLevel' => $activeLevel,
            'photos' => $photos,
        ]);
    }
}
