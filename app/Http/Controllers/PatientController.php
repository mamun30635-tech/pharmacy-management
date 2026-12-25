<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();
        if ($request->filled("search")) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where("name", "like", "%$s%")
                  ->orWhere("phone", "like", "%$s%")
                  ->orWhere("patient_id", "like", "%$s%");
            });
        }
        $patients = $query->latest()->paginate(20)->withQueryString();
        return view("patients.index", compact("patients"));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "phone" => "nullable|string|max:50",
            "age" => "nullable|integer|min:0|max:150",
            "gender" => "nullable|in:male,female,other",
            "blood_group" => "nullable|string|max:10",
            "address" => "nullable|string|max:500",
            "notes" => "nullable|string",
        ]);
        $data["patient_id"] = "PT-" . strtoupper(uniqid());
        Patient::create($data);
        return back()->with("success", "রোগী সফলভাবে নিবন্ধিত হয়েছে / Patient registered successfully.");
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "phone" => "nullable|string|max:50",
            "age" => "nullable|integer|min:0|max:150",
            "gender" => "nullable|in:male,female,other",
            "blood_group" => "nullable|string|max:10",
            "address" => "nullable|string|max:500",
            "notes" => "nullable|string",
        ]);
        $patient->update($data);
        return back()->with("success", "রোগীর তথ্য আপডেট হয়েছে / Patient updated successfully.");
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return back()->with("success", "রোগীর তথ্য মুছে ফেলা হয়েছে / Patient deleted successfully.");
    }
}
