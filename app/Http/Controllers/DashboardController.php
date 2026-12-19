<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMedicines = Medicine::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();
        $totalSales = Sale::sum('total');
        $lowStockMedicines = Medicine::whereColumn('stock_qty', '<=', 'alert_qty')->get();

        return view('dashboard', compact(
            'totalMedicines',
            'totalCategories',
            'totalSuppliers',
            'totalSales',
            'lowStockMedicines'
        ));
    }
}
