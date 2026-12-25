<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category_id = $request->input('category_id');

        $medicines = Medicine::with(['category', 'supplier'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('generic_name', 'like', "%{$search}%")
                      ->orWhere('manufacturer', 'like', "%{$search}%");
            })
            ->when($category_id, function ($query, $category_id) {
                $query->where('category_id', $category_id);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('medicines.index', compact('medicines', 'categories', 'suppliers', 'search', 'category_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'dosage_form' => 'nullable|string',
            'strength' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
        ]);

        Medicine::create($request->all());

        return redirect()->route('medicines.index')->with('success', app()->getLocale() == 'bn' ? 'ওষুধ সফলভাবে যুক্ত করা হয়েছে!' : 'Medicine added successfully!');
    }

    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
        ]);

        $medicine->update($request->all());

        return redirect()->route('medicines.index')->with('success', app()->getLocale() == 'bn' ? 'ওষুধের তথ্য আপডেট করা হয়েছে!' : 'Medicine updated successfully!');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', app()->getLocale() == 'bn' ? 'ওষুধ ডিলিট করা হয়েছে!' : 'Medicine deleted successfully!');
    }
}
