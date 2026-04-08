<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PublicCategoryController;
use Illuminate\Support\Facades\Route;

// Public route - dapat diakses tanpa login
Route::get('/', function () {
    return view('home');
})->name('home');

// Public Category Routes
Route::get('/steel-tower', [PublicCategoryController::class, 'steelTower'])->name('public.steel-tower');
Route::get('/boarding-bridge', [PublicCategoryController::class, 'boardingBridge'])->name('public.boarding-bridge');
Route::get('/steel-bridge', [PublicCategoryController::class, 'steelBridge'])->name('public.steel-bridge');
Route::get('/oil-gas', [PublicCategoryController::class, 'oilGas'])->name('public.oil-gas');
Route::get('/road-equipment', [PublicCategoryController::class, 'roadEquipment'])->name('public.road-equipment');
Route::get('/offshore', [PublicCategoryController::class, 'offshore'])->name('public.offshore');
Route::get('/special-vehicle', [PublicCategoryController::class, 'specialVehicle'])->name('public.special-vehicle');
Route::get('/galvanizing', [PublicCategoryController::class, 'galvanizing'])->name('public.galvanizing');

// Dashboard - hanya untuk user yang sudah login (redirect berdasarkan role)
Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user->role->name === 'super_admin' || $user->role->name === 'admin') {
        return redirect()->route('superadmin.dashboard');
    }
    return view('user-dashboard');
})->middleware(['auth'])->name('dashboard');

// Super Admin Routes - hanya untuk super admin
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->group(function () {
    Route::get('/users/search', [AdminManagementController::class, 'search'])->name('admin.search');
    Route::resource('users', AdminManagementController::class)->names([
        'index' => 'admin.index',
        'create' => 'admin.create',
        'store' => 'admin.store',
        'edit' => 'admin.edit',
        'update' => 'admin.update',
        'destroy' => 'admin.destroy',
    ])->parameters(['users' => 'admin']);
});

// Super Admin Inventory Routes - untuk super admin dan admin
Route::middleware(['auth', 'role:super_admin,admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Items Management
    Route::get('/items', [ItemController::class, 'index'])->name('items');
    Route::get('/items/search', [ItemController::class, 'search'])->name('items.search');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    // Stock Management
    Route::get('/stock', [StockController::class, 'index'])->name('stock');
    Route::post('/stock/{item}/add', [StockController::class, 'addStock'])->name('stock.add');
    Route::post('/stock/{item}/remove', [StockController::class, 'removeStock'])->name('stock.remove');

    // History
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    Route::get('/history/search', [HistoryController::class, 'search'])->name('history.search');
});

// User Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
