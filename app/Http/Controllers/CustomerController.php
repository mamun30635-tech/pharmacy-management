<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
        if ($request->filled("search")) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where("name", "like", "%$s%")
                  ->orWhere("phone", "like", "%$s%")
                  ->orWhere("email", "like", "%$s%");
            });
        }
        $customers = $query->latest()->paginate(20)->withQueryString();
        return view("customers.index", compact("customers"));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "phone" => "nullable|string|max:50",
            "email" => "nullable|email|max:255",
            "address" => "nullable|string|max:500",
            "opening_due" => "nullable|numeric|min:0",
        ]);
        $data["opening_due"] = $data["opening_due"] ?? 0;
        Customer::create($data);
        return back()->with("success", "কাস্টমার সফলভাবে যুক্ত হয়েছে / Customer added successfully.");
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "phone" => "nullable|string|max:50",
            "email" => "nullable|email|max:255",
            "address" => "nullable|string|max:500",
            "opening_due" => "nullable|numeric|min:0",
        ]);
        $customer->update($data);
        return back()->with("success", "কাস্টমার তথ্য আপডেট হয়েছে / Customer updated successfully.");
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return back()->with("success", "কাস্টমার মুছে ফেলা হয়েছে / Customer deleted successfully.");
    }
}
