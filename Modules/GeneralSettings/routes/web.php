<?php

use Illuminate\Support\Facades\Route;
use Modules\GeneralSettings\Http\Controllers\GeneralSettingsController;

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::resource('generalsettings', GeneralSettingsController::class)->names('generalsettings');
// });

Route::group([], function () {
    Route::get('general/settings',[GeneralSettingsController::class,'index'])->name('create.generalSetting');
    Route::post('general/settings',[GeneralSettingsController::class,'store'])->name('store.generalSetting');
});