<?php

use Illuminate\Support\Facades\Route;
use Modules\Members\Http\Controllers\MembersController;
use Modules\Members\Http\Controllers\Contribution\ContributionController;

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::resource('members', MembersController::class)->names('members');
// });

Route::middleware(['auth'])->group(function () {
    
    Route::get('/member', [MembersController::class, 'index'])->name('member');
    Route::get('/member/profile', [MembersController::class, 'editProfile'])->name('member.profile.edit');
    Route::put('/member/profile', [MembersController::class, 'updateProfile'])->name('member.profile.update');
    Route::put('/member/password', [MembersController::class, 'updatePassword'])
    ->name('member.password.update');



    // 👇 Contribution routes for members
    Route::prefix('member/contributions')->name('member.contributions.')->group(function () {
        Route::get('/', [ContributionController::class, 'index'])->name('index');
        Route::get('/create', [ContributionController::class, 'create'])->name('create');
        Route::post('/', [ContributionController::class, 'store'])->name('store');
        Route::get('/{id}', [ContributionController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ContributionController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ContributionController::class, 'update'])->name('update');
        Route::delete('/{id}', [ContributionController::class, 'destroy'])->name('destroy');
    });


    });


 Route::get('/member/dashboard', function () {
    // Return the Members module's index.blade.php
    return view('members::index');
})->middleware(['auth', 'verified'])->name('member.dashboard');