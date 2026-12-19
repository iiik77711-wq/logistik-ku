<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LogisticsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;

Route::get('/login', [AuthController::class, 'create'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('guest')->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [LogisticsController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin/dashboard', [LogisticsController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/suppliers/{supplier}/portal', [LogisticsController::class, 'supplierPortal'])->name('admin.supplier.portal');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('warehouses', WarehouseController::class)->except(['show']);
    Route::resource('suppliers', SupplierController::class)->except(['show']);
    Route::resource('customers', CustomerController::class)->except(['show']);
    Route::prefix('master')->name('master.')->group(function () {
        Route::get('/{type}', [LogisticsController::class, 'index'])
            ->whereIn('type', ['suppliers', 'customers', 'transactions', 'shipments', 'movements'])
            ->name('index');
    });
});

Route::middleware(['auth', 'role:supplier'])->get('/supplier/dashboard', [AuthController::class, 'supplierDashboard'])->name('supplier.dashboard');
Route::middleware(['auth', 'role:customer'])->get('/customer/dashboard', [AuthController::class, 'customerDashboard'])->name('customer.dashboard');
Route::middleware('auth')->get('/cek-akun', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'nama' => $request->user()->name,
        'email' => $request->user()->email,
        'role' => $request->user()->role,
        'supplier_id' => $request->user()->supplier_id,
        'customer_id' => $request->user()->customer_id,
    ]);
});