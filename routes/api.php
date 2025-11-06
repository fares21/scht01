<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController, CacheController, StudentController, TeacherController,
    ParentController, ScheduleController, GradeController, AttendanceController, BotController
};

// تسجيل الدخول للوحة
Route::post('/auth/login', [AuthController::class, 'login']);

// إصدار توكن للبوت
Route::post('/bot/token', [AuthController::class, 'botToken']);

Route::middleware(['throttle:api', 'jwt', 'api.logger'])->group(function () {
    // استعلامات الطالب
    Route::get('/students/{id}', [StudentController::class, 'show']);
    Route::get('/students/{id}/grades', [GradeController::class, 'listByStudent']);
    Route::get('/students/{id}/attendance', [AttendanceController::class, 'listByStudent']);

    // المعلم وولي الأمر
    Route::get('/teachers/{id}', [TeacherController::class, 'show']);
    Route::get('/parents/{id}', [ParentController::class, 'show']);

    // الجداول
    Route::get('/classes/{id}/schedule', [ScheduleController::class, 'byClass']);

    // إنشاء وحفظ بيانات (اختياري للوحة)
    Route::post('/grades', [GradeController::class, 'store']);
    Route::post('/attendance', [AttendanceController::class, 'store']);

    // إشعارات وإعدادات البوت
    Route::post('/notifications/send', [BotController::class, 'queueNotification']);
    Route::post('/bot/settings', [BotController::class, 'updateSettings']);

    // التحكم بالكاش
    Route::post('/cache/refresh', [CacheController::class, 'refreshKey']);
});
