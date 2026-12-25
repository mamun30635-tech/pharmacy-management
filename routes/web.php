<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PatientController;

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
        ->map(fn($c) => ["type" => "customer", "id" => $c->id, "name" => $c->name, "phone" => $c->phone]);
    $patients = \App\Models\Patient::where("name", "like", "%$q%")
        ->orWhere("phone", "like", "%$q%")
        ->orWhere("patient_id", "like", "%$q%")
        ->limit(10)->get()
        ->map(fn($p) => ["type" => "patient", "id" => $p->id, "name" => $p->name, "phone" => $p->phone]);
    return response()->json($customers->concat($patients)->values());
})->name("pos.search_party");

Route::get("/pos/search-medicine", function (\Illuminate\Http\Request $request) {
    $q = trim($request->get("q", ""));
    if ($q === "") return response()->json([]);
    $cols = \Illuminate\Support\Facades\Schema::getColumnListing("medicines");
    $query = \App\Models\Medicine::query();
    $query->where(function ($sub) use ($q, $cols) {
        if (in_array("name", $cols)) $sub->orWhere("name", "like", "%$q%");
        if (in_array("generic_name", $cols)) $sub->orWhere("generic_name", "like", "%$q%");
        if (in_array("batch_no", $cols)) $sub->orWhere("batch_no", "like", "%$q%");
    });
    return response()->json($query->limit(15)->get()->map(fn($m) => [
        "id" => $m->id,
        "name" => $m->name ?? "Medicine #".$m->id,
        "price" => (float) ($m->selling_price ?? $m->sale_price ?? $m->price ?? 0),
        "stock" => (int) ($m->stock ?? $m->quantity ?? 0),
    ]));
})->name("pos.search_medicine");
