<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $suppliers = Supplier::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('name_bn', 'like', "%{$search}%")
                      ->orWhere('name_en', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
        ]);

        $data = $request->all();
        $data['name'] = $request->name_en;
        $data['address'] = $request->address_en;

        Supplier::create($data);

        return redirect()->route('suppliers.index')->with('success', 'Success!');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
        ]);

        $data = $request->all();
        $data['name'] = $request->name_en;
        $data['address'] = $request->address_en;

        $supplier->update($data);

        return redirect()->route('suppliers.index')->with('success', 'Success!');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Deleted!');
    }
}
