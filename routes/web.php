<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\RoleManagement\PermissionController;
use App\Http\Controllers\Admin\RoleManagement\RoleController;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard'); 
})->middleware(['auth', 'verified'])->name('dashboard');


// Route::get('/admin', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('admin');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');


Route::prefix('permissions')->group(function() {
        Route::get('/', [PermissionController::class, 'index'])->name('permis
        sion.list')->middleware('permission:view permission');
        Route::get('/create', [PermissionController::class, 'create'])->name('permission.create')->middleware('permission:create permission');
        Route::post('/', [PermissionController::class, 'store'])->name('permission.store');
        Route::get('/{id}/edit', [PermissionController::class, 'edit'])->name('permission.edit')->middleware('permission:edit permission');
        Route::patch('/{id}', [PermissionController::class, 'update'])->name('permission.update')->middleware('permission:update permission');
        Route::get('/{id}/delete', [PermissionController::class, 'delete'])->name('permission.delete')->middleware('permission:delete permission');
    });


      // Roles Routes
    Route::prefix('roles')->group(function() {
        Route::get('/', [RoleController::class, 'index'])->name('role.list')->middleware('permission:view role');
        Route::get('/create', [RoleController::class, 'create'])->name('role.create')->middleware('permission:create role');
        Route::post('/', [RoleController::class, 'store'])->name('role.store');
        Route::get('/{id}/edit', [RoleController::class, 'edit'])->name('role.edit')->middleware('permission:edit role');
        Route::patch('/{id}', [RoleController::class, 'update'])->name('role.update')->middleware('permission:update role');
        Route::get('/{id}/delete', [RoleController::class, 'delete'])->name('role.delete')->middleware('permission:delete role');
        Route::get('/{id}/permissions', [RoleController::class, 'permissionToRole'])->name('role.permissions');
        Route::patch('/{id}/permissions', [RoleController::class, 'updatePermissionToRole'])->name('role.updatePermissions');
    });
////////Home Controller
Route::get('/', [HomeController::class,'index'])->name('home.index');
Route::get('/password-reset', [HomeController::class,'forgotPassword'])->name('home.forgot.password');
require __DIR__.'/auth.php';
