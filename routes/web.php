<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\Admin\AchievementController as AdminAchievementController;
use App\Http\Controllers\Admin\ActivityPhotoController as AdminActivityPhotoController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MajorController as AdminMajorController;
use App\Http\Controllers\Admin\NewsPostController as AdminNewsPostController;
use App\Http\Controllers\Admin\SchoolSettingController as AdminSchoolSettingController;
use App\Http\Controllers\Admin\StudentWorkController as AdminStudentWorkController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShowcaseController;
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
    });
});
