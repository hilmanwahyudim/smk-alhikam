<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\IndustryPartner;
use App\Models\Major;
use App\Models\NewsPost;
use App\Models\SchoolSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $schoolSetting = SchoolSetting::current();
        $majors = Major::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();
        $featuredMajor = $majors->firstWhere('is_featured', true) ?? $majors->first();
        $achievements = Achievement::query()
            ->orderByDesc('year')
            ->latest('id')
            ->take(7)
            ->get();
        $activityPhotos = ActivityPhoto::query()
            ->orderByDesc('activity_date')
            ->latest('id')
            ->take(6)
            ->get();
        $newsPosts = NewsPost::published()
            ->orderByDesc('published_at')
            ->latest('id')
            ->limit(3)
            ->get();
        $teachers = Teacher::ordered()
            ->limit(4)
            ->get();
        $industryPartners = IndustryPartner::active()
            ->ordered()
            ->take(8)
            ->get();
        $testimonials = Testimonial::active()
            ->ordered()
            ->take(3)
            ->get();

        return view('public.home', compact(
            'schoolSetting',
            'majors',
            'featuredMajor',
            'achievements',
            'activityPhotos',
            'newsPosts',
            'teachers',
            'industryPartners',
            'testimonials'
        ));
    }
}
