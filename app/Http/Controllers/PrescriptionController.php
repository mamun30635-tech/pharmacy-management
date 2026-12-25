<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Customer;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::with('customer')->latest()->paginate(15);
        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $patients = Customer::where('type', 'patient')->get();
        $medicines = Medicine::where('status', true)->get();
        return view('prescriptions.create', compact('patients', 'medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
        ]);

        return DB::transaction(function () use ($request) {
            $prescription = Prescription::create($request->only([
                'customer_id', 'doctor_name', 'diagnosis', 'advice', 'follow_up_date'
            ]));

            foreach ($request->items as $item) {
                $prescription->items()->create($item);
            }

            return redirect()->route('prescriptions.index')->with('success', 'Prescription created successfully!');
        });
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['customer', 'items.medicine']);
        return view('prescriptions.show', compact('prescription'));
    }
}
