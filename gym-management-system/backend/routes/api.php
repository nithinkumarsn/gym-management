<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\GymController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\MembershipController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

/*
| /api/v1
*/
Route::prefix('v1')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
        Route::middleware('auth:api')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::post('logout', [AuthController::class, 'logout']);
        });
    });

    Route::middleware('auth:api')->group(function () {
        Route::apiResource('gyms', GymController::class);
        Route::apiResource('branches', BranchController::class);
        Route::apiResource('packages', PackageController::class);

        Route::apiResource('members', MemberController::class);
        Route::post('members/{member}/freeze', [MemberController::class, 'freeze']);

        Route::apiResource('memberships', MembershipController::class)->except(['update','destroy']);
        Route::post('memberships/{membership}/renew',  [MembershipController::class, 'renew']);
        Route::post('memberships/{membership}/freeze', [MembershipController::class, 'freeze']);
        Route::post('memberships/{membership}/cancel', [MembershipController::class, 'cancel']);
        Route::get('memberships-expiring', [MembershipController::class, 'expiring']);

        Route::apiResource('payments', PaymentController::class)->except(['update','destroy']);
        Route::post('payments/{payment}/refund', [PaymentController::class, 'refund']);
        Route::get('payments-reports', [PaymentController::class, 'reports']);

        Route::apiResource('attendance', AttendanceController::class)->except(['update']);
        Route::post('attendance/check-in',  [AttendanceController::class, 'checkIn']);
        Route::post('attendance/check-out', [AttendanceController::class, 'checkOut']);
        Route::get('attendance-today',      [AttendanceController::class, 'today']);
    });

    // Public webhook for biometric devices (signed)
    Route::post('biometric/webhook/{vendor}', [\App\Http\Controllers\Api\BiometricWebhookController::class, 'handle']);
});
