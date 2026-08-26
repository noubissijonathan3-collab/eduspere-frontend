<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/applications', [AdminController::class, 'applications'])->name('admin.applications');
Route::get('/applications/{applicationId}', [AdminController::class, 'applicationDetail'])->name('admin.application.detail');
