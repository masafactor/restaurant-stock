<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DailySalesImportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('items', ItemController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('purchase-orders', PurchaseOrderController::class);

    // 状態遷移
    
    Route::post('purchase-orders/{purchase_order}/submit',
        [PurchaseOrderController::class, 'submit'])->name('purchase-orders.submit');

    Route::post('purchase-orders/{purchase_order}/receive',
        [PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');

    Route::post('purchase-orders/{purchase_order}/close',
        [PurchaseOrderController::class, 'close'])->name('purchase-orders.close');
    
    Route::resource('stock-movements', \App\Http\Controllers\StockMovementController::class);
    Route::resource('menu-items', \App\Http\Controllers\MenuItemController::class);

    Route::post('menu-items/{menu_item}/recalc-cost', [\App\Http\Controllers\MenuItemController::class, 'recalcCost'])
    ->name('menu-items.recalc-cost')
    ->middleware('auth');
    
    // 売上取込

    // レポート
    // 
    Route::get('reports/sales-summary', [ReportController::class, 'salesSummary'])
    ->name('reports.sales-summary');


    Route::get('reports/purchase-vs-sales',    [ReportController::class, 'purchaseVsSales'])
    ->name('reports.purchase-vs-sales');

    Route::get('reports/inventory-valuation', [ReportController::class, 'inventoryValuationPage'])
        ->name('reports.inventory-valuation');
        Route::resource('locations', LocationController::class);
        
    Route::get('/daily-sales/import', [DailySalesImportController::class, 'page'])
        ->name('daily-sales.import.page');
    Route::post('/daily-sales/import', [DailySalesImportController::class, 'import'])
        ->name('daily-sales.import');

    
    // ダッシュボード API
    Route::get('dashboard/summary', [DashboardController::class, 'summary'])->name('dashboard.summary');
});

require __DIR__.'/auth.php';
