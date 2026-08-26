<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParentController;

Route::get('/', [ParentController::class, 'dashboard'])->name('parent.dashboard');
