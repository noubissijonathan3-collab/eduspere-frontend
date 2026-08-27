<?php

use Illuminate\Support\Facades\Route;

$domain = config('app.domain');
$usePrefix = config('app.portal_prefix_routing') || (app()->environment('local') && config('app.portal_fallback', true));

// ─── Public Website (edusphere.edu.ng / localhost:8000) ───
if ($usePrefix) {
    Route::prefix('')->group(function () {
        include __DIR__ . '/portal/public.php';
    });
} else {
    Route::domain($domain)->group(function () {
        include __DIR__ . '/portal/public.php';
    });
}

// ─── Super Administrator Portal (platform.edusphere.edu.ng / localhost:8000/platform) ───
if ($usePrefix) {
    Route::prefix('platform')->group(function () {
        include __DIR__ . '/portal/admin.php';
    });
} else {
    Route::domain("platform.$domain")->group(function () {
        include __DIR__ . '/portal/admin.php';
    });
}

// ─── School Administrator Portal (dashboard.edusphere.edu.ng / localhost:8000/dashboard) ───
if ($usePrefix) {
    Route::prefix('dashboard')->group(function () {
        include __DIR__ . '/portal/school.php';
    });
} else {
    Route::domain("dashboard.$domain")->group(function () {
        include __DIR__ . '/portal/school.php';
    });
}

// ─── Teacher Portal (teacher.edusphere.edu.ng / localhost:8000/teacher) ───
if ($usePrefix) {
    Route::prefix('teacher')->group(function () {
        include __DIR__ . '/portal/teacher.php';
    });
} else {
    Route::domain("teacher.$domain")->group(function () {
        include __DIR__ . '/portal/teacher.php';
    });
}

// ─── Student Portal (student.edusphere.edu.ng / localhost:8000/student) ───
if ($usePrefix) {
    Route::prefix('student')->group(function () {
        include __DIR__ . '/portal/student.php';
    });
} else {
    Route::domain("student.$domain")->group(function () {
        include __DIR__ . '/portal/student.php';
    });
}

// ─── Parent Portal (parent.edusphere.edu.ng / localhost:8000/parent) ───
if ($usePrefix) {
    Route::prefix('parent')->group(function () {
        include __DIR__ . '/portal/parent.php';
    });
} else {
    Route::domain("parent.$domain")->group(function () {
        include __DIR__ . '/portal/parent.php';
    });
}
