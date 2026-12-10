<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\Employee\AuthController;
use App\Http\Controllers\Employee\DashboardController;
use App\Http\Controllers\Employee\ProfileController as EmployeeProfileController;
use App\Http\Controllers\Employee\PayrollController;
use App\Http\Controllers\Employee\ImageController;
use App\Http\Controllers\Employee\AttendanceController;
use App\Http\Controllers\Employee\RequestController;
use App\Http\Controllers\Employee\PushController;
use App\Http\Controllers\Employee\InboxController;
use App\Http\Controllers\Employee\BylawController;
use App\Http\Controllers\PwaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

Route::get('manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('sw.js', [PwaController::class, 'serviceWorker'])->name('pwa.sw');

// ========== إضافة الـ Redirects الجديدة ==========
Route::get('/', function () {
    return redirect()->route('employee.dashboard');
});

Route::get('login', function () {
    return redirect()->route('employee.login');
});
// ================================================

// منظومة الموظفين (Employee Portal) - نفس الكود القديم بالضبط
Route::prefix('employee')->name('employee.')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:20,1');
    Route::get('change-password', [AuthController::class, 'showChangePasswordForm'])->name('change-password');
    Route::post('change-password', [AuthController::class, 'changePassword']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::middleware('employee.auth')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('profile', [EmployeeProfileController::class, 'show'])->name('profile');
        
        Route::get('payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
        Route::get('payrolls/get-data', [PayrollController::class, 'getPayrollData'])->name('payrolls.get-data');

        Route::get('image/{path}', [ImageController::class, 'show'])
            ->where('path', '.*')
            ->name('image.show');
        
        Route::get('download/{path}', [ImageController::class, 'download'])
            ->where('path', '.*')
            ->name('image.download');
            
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');

        Route::get('requests', [RequestController::class, 'index'])->name('requests.index');
        Route::get('maintenance', [\App\Http\Controllers\Employee\CustodyMaintenanceController::class, 'index'])->name('maintenance.index');
        Route::post('maintenance', [\App\Http\Controllers\Employee\CustodyMaintenanceController::class, 'store'])->name('maintenance.store');
        Route::post('requests', [RequestController::class, 'store'])->name('requests.store');

        Route::post('push/subscribe', [PushController::class, 'subscribe'])->name('push.subscribe');
        Route::post('push/unsubscribe', [PushController::class, 'unsubscribe'])->name('push.unsubscribe');
        Route::post('notifications/{id}/delivered', [PushController::class, 'delivered'])->name('notifications.delivered');
        Route::post('notifications/{id}/opened', [PushController::class, 'opened'])->name('notifications.opened');

        Route::get('inbox', [InboxController::class, 'index'])->name('inbox.index');
        Route::post('inbox/{id}/read', [InboxController::class, 'read'])->name('inbox.read');
        Route::get('bylaws', [BylawController::class, 'index'])->name('bylaws.index');
    });
});

require __DIR__.'/auth.php';