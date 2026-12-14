<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\ContactMessage;
use App\Models\Major;
use App\Models\NewsPost;
use App\Models\SchoolSetting;
use App\Models\SpmbRegistration;
use App\Models\Teacher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $unreadMessagesCount = ContactMessage::unread()->count();
        $totalMessagesCount = ContactMessage::count();

        return view('admin.dashboard', [
            'schoolSetting' => SchoolSetting::current(),
            'unreadMessagesCount' => $unreadMessagesCount,
            'totalMessagesCount' => $totalMessagesCount,
            'stats' => [
                'majors' => Major::count(),
                'activities' => ActivityPhoto::count(),
                'achievements' => Achievement::count(),
                'news_published' => NewsPost::published()->count(),
                'news_draft' => NewsPost::where('status', 'draft')->count(),
                'teachers' => Teacher::count(),
                'spmb_registrations' => SpmbRegistration::count(),
                'spmb_pending' => SpmbRegistration::where('status', SpmbRegistration::STATUS_PENDING)->count(),
                'messages_unread' => $unreadMessagesCount,
                'messages_total' => $totalMessagesCount,
            ],
            'recentNews' => NewsPost::query()->latest('id')->take(4)->get(),
            'recentTeachers' => Teacher::query()->orderBy('sort_order')->take(6)->get(),
            'recentActivities' => ActivityPhoto::query()->latest('id')->take(3)->get(),
        ]);
    }
}
