<?php

use App\Http\Controllers\adminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use App\Http\Controllers\shortUrlController;

Route::get('/', function () {
    return view('login');
});
Route::post('/', [LoginController::class, 'userLogin'])->name('login');
Route::middleware('auth')->group(function () {
    Route::post('/short-url-create', [ShortUrlController::class, 'generateShortUrl'])
        ->name('shorturl-create');

    Route::get('/short-url-view', [ShortUrlController::class, 'shortUrlDesignPage'])
        ->name('shorturl-design');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
Route::middleware(['auth','role:SuperAdmin'])->group(function () {
    Route::get('/super-invite', [AdminController::class, 'superInvite'])->name('super-invite');
    Route::post('/super-member-register', [AdminController::class, 'superAddMember'])->name('super-admin-register');
});

Route::middleware(['auth','role:Admin'])->group(function () {
    Route::get('/admin-invite', [AdminController::class, 'adminInvite'])->name('admin-invite');
    Route::post('/admin-register', [AdminController::class, 'adminAddMember'])->name('admin-register');
});
Route::get('/{short_url}', [ShortUrlController::class, 'redirect'])
    ->where('short_url', '^[A-Za-z0-9]{6,10}$');

