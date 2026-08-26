<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;

Route::get('/', [SchoolController::class, 'dashboard'])->name('school.dashboard');
Route::get('/configuration/{item?}', [SchoolController::class, 'configuration'])->name('school.configuration');
Route::get('/departments', [SchoolController::class, 'departments'])->name('school.departments');
Route::get('/classes', [SchoolController::class, 'classes'])->name('school.classes');
Route::get('/subjects', [SchoolController::class, 'subjects'])->name('school.subjects');
Route::get('/teachers', [SchoolController::class, 'teachers'])->name('school.teachers');
Route::get('/report-cards', [SchoolController::class, 'reportCards'])->name('school.reportCards');
