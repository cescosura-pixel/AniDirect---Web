<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer\MarketplaceController;
use App\Http\Controllers\Coop\ProduceListingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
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
    Route::get('/orders', [OrderController::class, 'index'])
        ->middleware('role:coop,buyer')
        ->name('orders');

    // Pages per role (each => resources/views/{role}/{page}.blade.php)
    // Pages with real data/actions (dashboards, orders, sales, ledger, marketplace, inventory, users)
    // are handled by controllers below, so they are NOT in this list.
    $pages = [
        'coop'  => ['planner', 'market', 'profile'],
        'buyer' => ['contracts', 'profile'],
        'admin' => ['dashboard', 'verification', 'pricing', 'audit', 'claims', 'logs'],
    ];

    foreach ($pages as $role => $list) {
        Route::middleware('role:' . $role)->prefix($role)->name($role . '.')->group(function () use ($role, $list) {
            foreach ($list as $p) {
                Route::get($p, fn () => view("$role.$p"))->name($p);
            }
        });
    }

    // COOP ONLY: dashboard, sales analytics, order decisions (all from real orders)
    Route::middleware('role:coop')->prefix('coop')->name('coop.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'coop'])->name('dashboard');
        Route::get('sales', [DashboardController::class, 'sales'])->name('sales');
        Route::get('orders', [OrderController::class, 'index'])->name('orders');
        Route::post('orders/{order}/accept', [OrderController::class, 'accept'])->name('orders.accept');
        Route::post('orders/{order}/reject', [OrderController::class, 'reject'])->name('orders.reject');
    });

    // BUYER ONLY: dashboard, ledger, marketplace + requisition, own orders
    Route::middleware('role:buyer')->prefix('buyer')->name('buyer.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'buyer'])->name('dashboard');
        Route::get('ledger', [DashboardController::class, 'ledger'])->name('ledger');

        Route::get('marketplace', [MarketplaceController::class, 'index'])->name('marketplace');
        Route::post('requisition/add/{listing}', [MarketplaceController::class, 'add'])->name('cart.add');
        Route::post('requisition/update', [MarketplaceController::class, 'update'])->name('cart.update');
        Route::delete('requisition/{listing}', [MarketplaceController::class, 'remove'])->name('cart.remove');
        Route::delete('requisition', [MarketplaceController::class, 'clear'])->name('cart.clear');
        Route::post('requisition/checkout', [MarketplaceController::class, 'checkout'])->name('cart.checkout');

        Route::get('orders', [OrderController::class, 'index'])->name('orders');
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('orders/{order}/receive', [OrderController::class, 'receive'])->name('orders.receive');
    });

    // ADMIN ONLY: user management (GET page + POST/PATCH/DELETE actions)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('users', [UserManagementController::class, 'index'])->name('users');
        Route::post('users', [UserManagementController::class, 'store'])->name('users.store');
        Route::patch('users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.role');
        Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });

    // COOP ONLY: produce inventory CRUD (GET page + POST/PATCH/DELETE actions)
    Route::middleware('role:coop')->prefix('coop')->name('coop.')->group(function () {
        Route::get('inventory', [ProduceListingController::class, 'index'])->name('inventory');
        Route::post('inventory', [ProduceListingController::class, 'store'])->name('inventory.store');
        Route::patch('inventory/{listing}', [ProduceListingController::class, 'update'])->name('inventory.update');
        Route::delete('inventory/{listing}', [ProduceListingController::class, 'destroy'])->name('inventory.destroy');
    });
});
