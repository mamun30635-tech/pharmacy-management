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
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'due_balance' => 'nullable|numeric|min:0',
        ]);

        Supplier::create($request->all());

        return redirect()->route('suppliers.index')->with('success', app()->getLocale() == 'bn' ? 'সাপ্লায়ার সফলভাবে যুক্ত করা হয়েছে!' : 'Supplier added successfully!');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'due_balance' => 'nullable|numeric|min:0',
        ]);

        $supplier->update($request->all());

        return redirect()->route('suppliers.index')->with('success', app()->getLocale() == 'bn' ? 'সাপ্লায়ার তথ্য আপডেট করা হয়েছে!' : 'Supplier updated successfully!');
    }

    public function destroy(Supplier $supplier)
    {
        // Check for medicines associated with this supplier
        if ($supplier->medicines()->count() > 0) {
            return redirect()->route('suppliers.index')->with('error', app()->getLocale() == 'bn' ? 'এই সাপ্লায়ারের ওষুধ থাকায় এটি ডিলিট করা যাবে না!' : 'Cannot delete supplier with associated medicines!');
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', app()->getLocale() == 'bn' ? 'সাপ্লায়ার ডিলিট করা হয়েছে!' : 'Supplier deleted successfully!');
    }
}
