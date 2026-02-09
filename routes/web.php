<?php

use App\Http\Controllers\adminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use App\Http\Controllers\shortUrlController;

Route::get('/', function () {
    return view('login');
});
Route::post('/login',[loginController::class,'userLogin'])->name('login');
Route::middleware(['auth','role:SuperAdmin'])->group(function () {
    Route::get('/super-invite',[adminController::class,'superInvite'])->name('super-invite');
    Route::post('/super-member-register',[adminController::class,'superAddMember'])->name('super-admin-register');
    Route::post('/logout',[loginController::class,'logout'])->name('logout');
});
Route::middleware(['auth','role:Admin'])->group(function () {
    Route::post('/short-url-create',[shortUrlController::class,'generateShortUrl'])->name('shorturl-create');
    Route::get('/short-url-view',[shortUrlController::class,'shortUrlDesignPage'])->name('shorturl-design');
    Route::get('/{short_url}', [shortUrlController::class, 'redirect'])->where('short_url', '[A-Za-z0-9]+');
    Route::get('/admin-invite',[adminController::class,'adminInvite'])->name('admin-invite');
    Route::post('/admin-register',[adminController::class,'adminAddMember'])->name('admin-register');
    Route::post('/logout',[loginController::class,'logout'])->name('logout');
});
Route::middleware(['auth','role:Member'])->group(function(){
    Route::post('/short-url-create',[shortUrlController::class,'generateShortUrl'])->name('shorturl-create');
    Route::get('/short-url-view',[shortUrlController::class,'shortUrlDesignPage'])->name('shorturl-design');
    Route::get('/{short_url}', [shortUrlController::class, 'redirect'])->where('short_url', '[A-Za-z0-9]+');
});


