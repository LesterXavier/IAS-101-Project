<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/**
 * SIMPLIFIED ROUTES
 * All routes in one clear file
 */

// ============================================
// PUBLIC ROUTES (No login required)
// ============================================

Route::get('/', fn() => redirect('/login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// ============================================
// PROTECTED ROUTES (Login required)
// DEMO POINT 6: ROUTE PROTECTION
// ============================================

Route::middleware(['auth'])->group(function () { // ← ROUTE PROTECTION (DEMO POINT 6)
    
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // 2FA Routes
    Route::get('/2fa-enable', [AuthController::class, 'enable2FA']);
    Route::post('/2fa-verify', [AuthController::class, 'verify2FA']);
    Route::post('/2fa-disable', [AuthController::class, 'disable2FA']);
});

// ============================================
// ADMIN-ONLY ROUTES (Login + Admin role required)
// DEMO POINT 7: ROLE-BASED ACCESS
// ============================================

Route::middleware(['auth', RoleCheck::class])->group(function () { // ← ADMIN ONLY (DEMO POINT 7)
    
    Route::get('/admin', [AuthController::class, 'admin']);
});

// ============================================
// 2FA Challenge (Special case - partial auth)
// ============================================

Route::get('/2fa-verify', function () {
    if (!session()->has('2fa_user_id')) {
        return redirect('/login');
    }
    return view('2fa-verify');
});
