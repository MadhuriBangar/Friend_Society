<?php

use Illuminate\Support\Facades\Route;
use Modules\Members\Http\Controllers\MembersController;

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::resource('members', MembersController::class)->names('members');
// });

Route::middleware(['auth'])->group(function () {
    
    Route::get('/member', [MembersController::class, 'index'])->name('member');
    Route::get('/member/profile', [MembersController::class, 'editProfile'])->name('member.profile.edit');
    Route::put('/member/profile', [MembersController::class, 'updateProfile'])->name('member.profile.update');
    Route::put('/member/password', [MembersController::class, 'updatePassword'])
    ->name('member.password.update');

    });


 Route::get('/member/dashboard', function () {
    // Return the Members module's index.blade.php
    return view('members::index');
})->middleware(['auth', 'verified'])->name('member.dashboard');