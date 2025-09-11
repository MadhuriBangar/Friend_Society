<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoleManagement\PermissionController;
use App\Http\Controllers\Admin\RoleManagement\RoleController;
use App\Http\Controllers\Admin\RoleManagement\UserRoleController;
use App\Http\Controllers\Admin\Contribution\ContributionController;
use App\Http\Controllers\Admin\Contribution\ContributionPlanController;
use App\Http\Controllers\Admin\LoanManagement\LoanSettingController;
use App\Http\Controllers\Admin\LoanManagement\LoanApplicationController;
use App\Http\Controllers\Admin\LoanManagement\LoanPurposeController;
use App\Http\Controllers\Admin\LoanManagement\LoanApprovalController;

use App\Http\Controllers\Frontend\HomeController;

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
        Route::get('/', [PermissionController::class, 'index'])->name('permission.list')->middleware('permission:view permission');
        Route::get('/create', [PermissionController::class, 'create'])->name('permission.create')->middleware('permission:create permission');
        Route::post('/', [PermissionController::class, 'store'])->name('permission.store');
        Route::get('/{id}/edit', [PermissionController::class, 'edit'])->name('permission.edit')->middleware('permission:edit permission');
        Route::patch('/{id}', [PermissionController::class, 'update'])->name('permission.update')->middleware('permission:update permission');
        Route::delete('/{id}/delete', [PermissionController::class, 'delete'])->name('permission.delete')->middleware('permission:delete permission');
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
        Route::post('/{role}/toggle-permission', [RoleController::class, 'togglePermission'])
        ->name('role.togglePermission');

 });
         // Users Routes
      Route::prefix('users')->group(function() {
        Route::get('/', [UserRoleController::class, 'index'])->name('users.list')->middleware('permission:view user');
        Route::get('/create', [UserRoleController::class, 'create'])->name('user.create')->middleware('permission:create user');
        Route::post('/', [UserRoleController::class, 'store'])->name('user.store');
        Route::get('/{id}/edit', [UserRoleController::class, 'edit'])->name('user.edit')->middleware('permission:edit user');
        Route::patch('/{id}', [UserRoleController::class, 'update'])->name('user.update')->middleware('permission:update user');
        Route::delete('/{id}/delete', [UserRoleController::class, 'delete'])->name('user.delete')->middleware('permission:delete user');
    Route::get('/{user_id}/history', [UserRoleController::class, 'history'])
     ->name('user.history')
     ->middleware('permission:view user');

    });

   Route::prefix('admin/contributions')->group(function () {

    Route::get('/', [ContributionController::class, 'index'])->name('admin.contributions.index');
    Route::get('/create', [ContributionController::class, 'create'])->name('admin.contributions.create');
    Route::post('/', [ContributionController::class, 'store'])->name('admin.contributions.store');

    Route::get('/monthly-statement', [ContributionController::class, 'monthlyStatement'])
        ->name('admin.contributions.monthly-statement');

    Route::get('/eligible-plans/{user}', [ContributionController::class, 'eligiblePlans'])
        ->name('admin.contributions.eligiblePlans');

    Route::get('/{id}/edit', [ContributionController::class, 'edit'])->name('admin.contributions.edit');
    Route::put('/{id}', [ContributionController::class, 'update'])->name('admin.contributions.update');
    Route::delete('/{id}', [ContributionController::class, 'destroy'])->name('admin.contributions.destroy');

    Route::get('/{id}', [ContributionController::class, 'show'])->name('admin.contributions.show');

    Route::get('/view/{id}', [ContributionController::class, 'view'])
        ->name('admin.contributions.view');
    Route::get('/monthly-statement/export', [ContributionController::class, 'exportMonthlyStatement'])
    ->name('admin.contributions.monthly-statement.export');

    Route::get('/admin/members/search', [ContributionController::class, 'search'])
         ->name('admin.members.search');
});


// Contribution Plans
Route::prefix('admin/contribution-plans')->group(function () {
    Route::get('/', [ContributionPlanController::class, 'index'])->name('admin.contribution-plans.index');
    Route::get('/create', [ContributionPlanController::class, 'create'])->name('admin.contribution-plans.create');
    Route::post('/', [ContributionPlanController::class, 'store'])->name('admin.contribution-plans.store');
    Route::get('/{id}/edit', [ContributionPlanController::class, 'edit'])->name('admin.contribution-plans.edit');
    Route::put('/{id}', [ContributionPlanController::class, 'update'])->name('admin.contribution-plans.update');
    Route::delete('/{id}', [ContributionPlanController::class, 'destroy'])->name('admin.contribution-plans.destroy');
});



     Route::prefix('loan-settings')->group(function () {
        Route::get('/', [LoanSettingController::class, 'index'])->name('loan-settings.index');
        Route::get('/create', [LoanSettingController::class, 'create'])->name('loan-settings.create');
        Route::post('/', [LoanSettingController::class, 'store'])->name('loan-settings.store');
        Route::get('/{id}/edit', [LoanSettingController::class, 'edit'])->name('loan-settings.edit');
        Route::put('/{id}', [LoanSettingController::class, 'update'])->name('loan-settings.update');
        Route::delete('/{id}', [LoanSettingController::class, 'destroy'])->name('loan-settings.destroy');
    });

    Route::prefix('loan-application')->group(function () {
    Route::get('/', [LoanApplicationController::class, 'index'])->name('loan-application.index');
    Route::get('/create', [LoanApplicationController::class, 'create'])->name('loan-application.create');
    Route::post('/store', [LoanApplicationController::class, 'store'])->name('loan-application.store');
    Route::get('/{loanApplication}/edit', [LoanApplicationController::class, 'edit'])->name('loan-application.edit');
    Route::put('/{loanApplication}', [LoanApplicationController::class, 'update'])->name('loan-application.update');
    Route::delete('/{loanApplication}', [LoanApplicationController::class, 'destroy'])->name('loan-application.destroy');
    Route::get('/member-info/{id}', [LoanApplicationController::class, 'getMemberInfo']);
    Route::get('/check-eligibility/{user}', [LoanApplicationController::class, 'checkEligibility']);
   Route::get('/{loanApplication}/download-invoice', [LoanApplicationController::class, 'downloadInvoice'])
        ->name('loan-application.download-invoice');
    Route::get('/monthly', [LoanApplicationController::class, 'monthlyLoan'])->name('loan.monthly');
});

// Loan Purposes
Route::prefix('loan-purposes')->group(function () {
    Route::get('/', [LoanPurposeController::class, 'index'])->name('loan-purposes.index');
    Route::get('/create', [LoanPurposeController::class, 'create'])->name('loan-purposes.create');
    Route::post('/', [LoanPurposeController::class, 'store'])->name('loan-purposes.store');
    Route::get('/{loanPurpose}/edit', [LoanPurposeController::class, 'edit'])->name('loan-purposes.edit');
    Route::put('/{loanPurpose}', [LoanPurposeController::class, 'update'])->name('loan-purposes.update');
    Route::delete('/{loanPurpose}', [LoanPurposeController::class, 'destroy'])->name('loan-purposes.destroy');
});


///loan approvals 
Route::prefix('loan-applications')->name('loan-application.')->group(function () {
    Route::get('approvals', [LoanApprovalController::class, 'index'])->name('approvals.index');
    Route::get('{id}/review', [LoanApprovalController::class, 'review'])->name('review');
    Route::post('{id}/approve-final', [LoanApprovalController::class, 'approveFinal'])->name('approve-final');
    Route::post('{id}/reject', [LoanApprovalController::class, 'reject'])->name('reject');
    Route::get('/{loanApplication}/invoice-modal',[LoanApplicationController::class, 'downloadInvoice'])->name('invoice-modal');
    Route::get('/{loanApplication}', [LoanApplicationController::class, 'show'])->name('show');
    Route::get('/{id}/check-limit', [LoanApprovalController::class, 'checkLimit'])
    ->name('check-limit');

});



////////Home Controller
Route::get('/', [HomeController::class,'index'])->name('index');
Route::get('/password-reset', [HomeController::class,'forgotPassword'])->name('home.forgot.password');
require __DIR__.'/auth.php';
