<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Home: send each logged-in user to THEIR OWN dashboard (any authenticated role).
Route::get('/', fn () => Auth::check()
    ? redirect()->route(Auth::user()->dashboardRoute())
    : redirect()->route('login'));

// Guests only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Everything below requires a logged-in user
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // SHARED by two roles: coop + buyer share one "Orders" URL (admin is denied).
    Route::get('/orders', fn () => view(Auth::user()->role . '.orders'))
        ->middleware('role:coop,buyer')
        ->name('orders');

    // Pages per role (each => resources/views/{role}/{page}.blade.php)
    // 'admin' => 'users' is handled separately below because it has real actions.
    $pages = [
        'coop'  => ['dashboard', 'inventory', 'planner', 'orders', 'sales', 'market', 'profile'],
        'buyer' => ['dashboard', 'marketplace', 'orders', 'contracts', 'ledger', 'profile'],
        'admin' => ['dashboard', 'verification', 'pricing', 'audit', 'claims', 'logs'],
    ];

    foreach ($pages as $role => $list) {
        Route::middleware('role:' . $role)->prefix($role)->name($role . '.')->group(function () use ($role, $list) {
            foreach ($list as $p) {
                Route::get($p, fn () => view("$role.$p"))->name($p);
            }
        });
    }

    // ADMIN ONLY: user management (GET page + POST/PATCH/DELETE actions)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('users', [UserManagementController::class, 'index'])->name('users');
        Route::post('users', [UserManagementController::class, 'store'])->name('users.store');
        Route::patch('users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.role');
        Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});
