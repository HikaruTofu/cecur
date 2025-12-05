<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChangePassController;
use App\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Auth;
use App\Models\Log;
use Illuminate\Support\Carbon;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    Log::insert([
        'id_user' => Auth::id(),
        'created_at' => Carbon::now(),
    ]);

    return view('admin.index');
})->name('dashboard');

Route::get('/user/logout', [BrandController::class, 'Logout'])->name('user.logout');

// Change password and user profile routes
Route::get('/user/password', [ChangePassController::class, 'CPassWord'])->name('change.password');
Route::post('/password/update', [ChangePassController::class, 'UpdatePassword'])->name('password.update');
Route::get('/user/profile', [ChangePassController::class, 'PUpdate'])->name('profile.update');
Route::post('/user/profile/update', [ChangePassController::class, 'UpdateProfile'])->name('update.user.profile');

