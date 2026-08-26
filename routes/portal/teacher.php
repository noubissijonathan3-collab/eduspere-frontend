<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;

Route::get('/', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
