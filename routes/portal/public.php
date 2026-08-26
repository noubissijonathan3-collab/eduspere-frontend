<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;

Route::get('/', [WebsiteController::class, 'home'])->name('home');
Route::get('/features', [WebsiteController::class, 'features'])->name('features');
Route::get('/about', [WebsiteController::class, 'about'])->name('about');
Route::get('/contact', [WebsiteController::class, 'contact'])->name('contact');
Route::get('/faq', [WebsiteController::class, 'faq'])->name('faq');
Route::get('/register', [WebsiteController::class, 'register'])->name('register');
Route::get('/register/success/{applicationId?}', [WebsiteController::class, 'registerSuccess'])->name('register.success');
Route::get('/verify-email/{applicationId}', [WebsiteController::class, 'verifyEmail'])->name('verify.email');
Route::get('/login', [WebsiteController::class, 'login'])->name('login');

Route::prefix('setup')->name('setup.')->group(function () {
    Route::get('/welcome', fn () => redirect()->route('school.dashboard'))->name('welcome');
    Route::get('/configure', fn () => redirect()->route('school.configuration'))->name('configure');
    Route::get('/resume', fn () => redirect()->route('school.configuration'))->name('resume');
});
