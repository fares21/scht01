<?php

use Illuminate\Support\Facades\Route;

// نقطة دخول الواجهة الأمامية (SPA)
Route::view('/', 'app');

// توجيه أي مسار آخر إلى نفس العرض لتطبيق React
Route::fallback(function () {
    return view('app');
});
