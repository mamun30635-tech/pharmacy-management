<?php

use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;

// Public Login Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected App Routes (Login required)
Route::middleware(['auth'])->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/dashboard-banner', [SettingsController::class, 'bannerImage'])->name('settings.banner.image');
    Route::post('/settings/banner', [SettingsController::class, 'updateBanner'])->name('settings.banner.update');
    Route::post('/settings/banner/reset', [SettingsController::class, 'resetBanner'])->name('settings.banner.reset');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Language Switch Route
    Route::get('/lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'bn'])) {
            session(['locale' => $locale]);
        }
        return back();
    })->name('lang.switch');
    
    // Dashboard
    // Categories (Complete CRUD)
    Route::resource('categories', CategoryController::class);
    
    // Suppliers (Complete CRUD)
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class);
    
    // Medicines (Complete CRUD)
    Route::resource('medicines', \App\Http\Controllers\MedicineController::class);
    
    // Prescriptions (Full CRUD)
    Route::resource('prescriptions', \App\Http\Controllers\PrescriptionController::class);
    
    // Customers / Patients (Full CRUD & Search)
    Route::get('/customers/search', [\App\Http\Controllers\CustomerController::class, 'search'])->name('customers.search');
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);
    
    // Reports (Placeholder)
    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports.index');
    
    // Sales & POS
    Route::get('/sales/pos', [\App\Http\Controllers\SaleController::class, 'create'])->name('sales.pos');
    Route::get('/sales/search-medicines', [\App\Http\Controllers\SaleController::class, 'searchMedicines']);
    Route::resource('sales', \App\Http\Controllers\SaleController::class);
    
    
    // Customers & Patients Module
    Route::resource("customers", \App\Http\Controllers\CustomerController::class)->except(["create", "show", "edit"]);
        Route::resource("patients", \App\Http\Controllers\PatientController::class)->except(["create", "show", "edit"]);
    
    
    Route::get("/pos/search-party", function (\Illuminate\Http\Request $request) {
        $q = trim($request->get("q", ""));
        if ($q === "") return response()->json([]);
        $customers = \App\Models\Customer::where("name", "like", "%$q%")
            ->orWhere("phone", "like", "%$q%")
            ->limit(10)->get()
            ->map(fn($c) => [
                "type" => "customer",
                "id" => $c->id,
                "name" => $c->name,
                "phone" => $c->phone,
                "prev_due" => (float) ($c->opening_due ?? $c->due ?? $c->balance ?? 0),
            ]);
        $patients = \App\Models\Patient::where("name", "like", "%$q%")
            ->orWhere("phone", "like", "%$q%")
            ->orWhere("patient_id", "like", "%$q%")
            ->limit(10)->get()
            ->map(fn($p) => [
                "type" => "patient",
                "id" => $p->id,
                "name" => $p->name,
                "phone" => $p->phone,
                "prev_due" => 0,
            ]);
        return response()->json($customers->concat($patients)->values());
    })->name("pos.search_party");
    
    Route::get("/pos/search-medicine", function (\Illuminate\Http\Request $request) {
        $q = trim($request->get("q", ""));
        if ($q === "") return response()->json([]);
        $meds = \App\Models\Medicine::where(function ($sub) use ($q) {
                $sub->where("name", "like", "%$q%")
                    ->orWhere("name_bn", "like", "%$q%")
                    ->orWhere("name_en", "like", "%$q%")
                    ->orWhere("generic_name", "like", "%$q%")
                    ->orWhere("batch_no", "like", "%$q%");
            })
            ->limit(15)
            ->get()
            ->map(fn($m) => [
                "id" => $m->id,
                "name" => $m->name,
                "price" => (float) $m->sale_price,
                "stock" => (int) $m->stock_qty,
            ]);
        return response()->json($meds);
    })->name("pos.search_medicine");
});
