<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;

// Language Switch Route
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'bn'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Categories (Complete CRUD)
Route::resource('categories', CategoryController::class);

// Suppliers (Complete CRUD)
Route::resource('suppliers', \App\Http\Controllers\SupplierController::class);

// Medicines (Complete CRUD)
Route::resource('medicines', \App\Http\Controllers\MedicineController::class);

// Prescriptions (Placeholder)
Route::get('/prescriptions', function () {
    return view('prescriptions.index');
})->name('prescriptions.index');

// Reports (Placeholder)
Route::get('/reports', function () {
    return view('reports.index');
})->name('reports.index');

// Sales & POS
Route::get('/sales/pos', [\App\Http\Controllers\SaleController::class, 'create'])->name('sales.pos');
Route::get('/sales/search-medicines', [\App\Http\Controllers\SaleController::class, 'searchMedicines']);
Route::resource('sales', \App\Http\Controllers\SaleController::class);
