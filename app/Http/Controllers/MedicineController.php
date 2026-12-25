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
                      ->orWhere('name_bn', 'like', "%{$search}%")
                      ->orWhere('name_en', 'like', "%{$search}%")
                      ->orWhere('generic_name', 'like', "%{$search}%");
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
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
            'purchase_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'stock_qty' => 'required|integer',
        ]);

        $data = $request->all();
        $data['name'] = $request->name_en;

        Medicine::create($data);

        return redirect()->route('medicines.index')->with('success', 'Success!');
    }

    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
            'purchase_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'stock_qty' => 'required|integer',
        ]);

        $data = $request->all();
        $data['name'] = $request->name_en;

        $medicine->update($data);

        return redirect()->route('medicines.index')->with('success', 'Success!');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Deleted!');
    }
}
