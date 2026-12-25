@extends('layouts.app')

@section('title', 'Reports')
@section('page_title', __('messages.reports'))

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border">
            <span class="text-xs font-bold text-gray-400 uppercase">Total Sales Today</span>
            <h3 class="text-2xl font-black text-blue-600 mt-1">৳{{ \App\Models\Sale::whereDate('created_at', today())->sum('total') }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border">
            <span class="text-xs font-bold text-gray-400 uppercase">Total Prescriptions</span>
            <h3 class="text-2xl font-black text-purple-600 mt-1">{{ \App\Models\Prescription::count() }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border">
            <span class="text-xs font-bold text-gray-400 uppercase">Registered Customers</span>
            <h3 class="text-2xl font-black text-green-600 mt-1">{{ \App\Models\Customer::count() }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border">
            <span class="text-xs font-bold text-gray-400 uppercase">Low Stock Medicines</span>
            <h3 class="text-2xl font-black text-red-600 mt-1">{{ \App\Models\Medicine::whereColumn('stock_qty', '<=', 'alert_qty')->count() }}</h3>
        </div>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border space-y-6">
        <h3 class="text-lg font-bold text-gray-800">Recent Sales History</h3>
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 text-xs uppercase text-gray-500">Invoice</th>
                    <th class="p-4 text-xs uppercase text-gray-500">Customer</th>
                    <th class="p-4 text-xs uppercase text-gray-500">Total</th>
                    <th class="p-4 text-xs uppercase text-gray-500">Paid</th>
                    <th class="p-4 text-xs uppercase text-gray-500">Due</th>
                    <th class="p-4 text-xs uppercase text-gray-500">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach(\App\Models\Sale::latest()->take(10)->get() as $sale)
                <tr>
                    <td class="p-4 font-bold text-blue-600"><a href="{{ route('sales.show', $sale->id) }}">{{ $sale->invoice_no }}</a></td>
                    <td class="p-4">{{ $sale->customer_name }}</td>
                    <td class="p-4 font-bold">৳{{ number_format($sale->total, 2) }}</td>
                    <td class="p-4 text-green-600">৳{{ number_format($sale->paid, 2) }}</td>
                    <td class="p-4 text-red-600">৳{{ number_format($sale->due, 2) }}</td>
                    <td class="p-4 text-gray-500 text-xs">{{ $sale->created_at->format('d M, Y h:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
