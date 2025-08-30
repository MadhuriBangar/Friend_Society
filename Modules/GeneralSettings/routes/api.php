<?php

use Illuminate\Support\Facades\Route;
use Modules\GeneralSettings\Http\Controllers\GeneralSettingsController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('generalsettings', GeneralSettingsController::class)->names('generalsettings');
});
