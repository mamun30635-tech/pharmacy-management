<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::latest()->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $medicines = Medicine::where('stock_qty', '>', 0)->where('status', true)->get();
        return view('sales.pos', compact('medicines'));
    }

    public function searchMedicines(\Illuminate\Http\Request $request)
    {
        $term = trim((string) ($request->get('term') ?? $request->get('q') ?? $request->get('search') ?? ''));
        $query = \App\Models\Medicine::query();

        if ($term !== '') {
            $like = '%' . $term . '%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like);
                foreach (['code', 'company', 'manufacturer', 'generic_name', 'sku', 'barcode'] as $col) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('medicines', $col)) {
                        $q->orWhere($col, 'like', $like);
                    }
                }
            });
        }

        $rows = $query->orderBy('name')->limit(30)->get();
        return response()->json($rows);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'prescription_id' => 'nullable|exists:prescriptions,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:medicines,id',
            'items.*.qty' => 'required|integer|min:1',
            'paid' => 'required|numeric|min:0',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $subtotal = 0;
                $items_data = [];

                foreach ($request->items as $item) {
                    $medicine = Medicine::findOrFail($item['id']);
                    if ($medicine->stock_qty < $item['qty']) {
                        throw new \Exception("Insufficient stock for {$medicine->name}");
                    }

                    $line_total = $medicine->sale_price * $item['qty'];
                    $subtotal += $line_total;

                    $items_data[] = [
                        'medicine_id' => $medicine->id,
                        'qty' => $item['qty'],
                        'unit_price' => $medicine->sale_price,
                        'total_price' => $line_total,
                    ];

                    // Update Stock
                    $medicine->decrement('stock_qty', $item['qty']);
                }

                $discount = $request->input('discount', 0);
                $tax = ($subtotal - $discount) * 0.05; // 5% Standard VAT
                $total = ($subtotal - $discount) + $tax;
                $paid = $request->paid;
                $due = max(0, $total - $paid);

                $sale = Sale::create([
                    'invoice_no' => 'INV-' . strtoupper(Str::random(8)),
                    'user_id' => auth()->id(),
                    'customer_id' => $request->customer_id,
                    'prescription_id' => $request->prescription_id,
                    'customer_name' => $request->customer_name ?? 'Walk-in Customer',
                    'customer_phone' => $request->customer_phone,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total' => $total,
                    'paid' => $paid,
                    'due' => $due,
                    'payment_method' => $request->payment_method ?? 'Cash',
                    'status' => 'completed',
                ]);

                foreach ($items_data as $data) {
                    $sale->items()->create($data);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Sale completed!',
                    'sale_id' => $sale->id
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function show(Sale $sale)
    {
        $sale->load('items.medicine');
        return view('sales.invoice', compact('sale'));
    }
}
