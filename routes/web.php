<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\Admin\AchievementController as AdminAchievementController;
use App\Http\Controllers\Admin\ActivityPhotoController as AdminActivityPhotoController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\IndustryPartnerController as AdminIndustryPartnerController;
use App\Http\Controllers\Admin\MajorController as AdminMajorController;
use App\Http\Controllers\Admin\NewsPostController as AdminNewsPostController;
use App\Http\Controllers\Admin\SchoolSettingController as AdminSchoolSettingController;
use App\Http\Controllers\Admin\SpmbRegistrationController as AdminSpmbRegistrationController;
use App\Http\Controllers\Admin\StudentWorkController as AdminStudentWorkController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShowcaseController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpmbRegistrationController;
use App\Http\Controllers\StudentWorkController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profile');
Route::get('/akademik', AcademicController::class)->name('academic');
Route::get('/prestasi-galeri', ShowcaseController::class)->name('showcase.index');
Route::redirect('/prestasi', '/prestasi-galeri');
Route::get('/karya', StudentWorkController::class)->name('works.index');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/guru', TeacherController::class)->name('teachers.index');
Route::get('/kontak', [ContactMessageController::class, 'create'])->name('contact.create');
Route::post('/kontak', [ContactMessageController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/spmb/daftar', [SpmbRegistrationController::class, 'create'])->name('spmb.create');
Route::post('/spmb/daftar', [SpmbRegistrationController::class, 'store'])->middleware('throttle:10,1')->name('spmb.store');
Route::get('/spmb/cek-status', [SpmbRegistrationController::class, 'statusForm'])->name('spmb.status');
Route::post('/spmb/cek-status', [SpmbRegistrationController::class, 'checkStatus'])->middleware('throttle:15,1')->name('spmb.status.check');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/password', [AuthController::class, 'showPasswordForm'])->name('password.edit');
        Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/settings', [AdminSchoolSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSchoolSettingController::class, 'update'])->name('settings.update');

        Route::resource('majors', AdminMajorController::class)->except(['show']);
        Route::resource('activities', AdminActivityPhotoController::class)->except(['show']);
        Route::resource('achievements', AdminAchievementController::class)->except(['show']);
        Route::resource('works', AdminStudentWorkController::class)->except(['show']);
        Route::resource('news', AdminNewsPostController::class)->except(['show']);
        Route::resource('teachers', AdminTeacherController::class)->except(['show']);
        Route::resource('partners', AdminIndustryPartnerController::class)->except(['show']);
        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);

        Route::get('/spmb', [AdminSpmbRegistrationController::class, 'index'])->name('spmb.index');
        Route::get('/spmb/export', [AdminSpmbRegistrationController::class, 'export'])->name('spmb.export');
        Route::patch('/spmb/{spmb}', [AdminSpmbRegistrationController::class, 'update'])->name('spmb.update');
        Route::delete('/spmb/{spmb}', [AdminSpmbRegistrationController::class, 'destroy'])->name('spmb.destroy');

        Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
        Route::patch('/messages/{contactMessage}/read', [AdminContactMessageController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('/messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');
    });
});
