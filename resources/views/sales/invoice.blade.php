@extends('layouts.app')

@section('title', 'Invoice - ' . $sale->invoice_no)

@section('content')
<div class="max-w-3xl mx-auto bg-white p-12 rounded-3xl shadow-2xl border border-gray-100 print:shadow-none print:border-0 print:p-0">
    <!-- Invoice Header -->
    <div class="flex justify-between items-start mb-12">
        <div>
            <h1 class="text-4xl font-black text-blue-600 mb-2 tracking-tighter">PHARMAPRO</h1>
            <p class="text-gray-500 font-medium">Professional Pharmacy Solution</p>
        </div>
        <div class="text-right">
            <h2 class="text-xl font-bold text-gray-800 uppercase tracking-widest mb-1">Invoice</h2>
            <p class="text-blue-600 font-black">#{{ $sale->invoice_no }}</p>
            <p class="text-gray-400 text-sm mt-1">{{ locale_num($sale->created_at->format('d M Y, h:i A')) }}</p>
        </div>
    </div>

    <!-- Info Section -->
    <div class="grid grid-cols-2 gap-12 mb-12 border-y py-8 border-gray-50">
        <div>
            <p class="text-[10px] font-black text-gray-400 uppercase mb-2">Billed To</p>
            <p class="text-lg font-bold text-gray-800">{{ $sale->customer_name }}</p>
            <p class="text-gray-500">{{ locale_num($sale->customer_phone ?? 'N/A') }}</p>
        </div>
        <div class="text-right">
            <p class="text-[10px] font-black text-gray-400 uppercase mb-2">Served By</p>
            <p class="text-lg font-bold text-gray-800">{{ $sale->user->name ?? 'System Admin' }}</p>
            <p class="text-gray-500 uppercase text-xs">{{ $sale->payment_method }} Payment</p>
        </div>
    </div>

    <!-- Items Table -->
    <table class="w-full mb-12">
        <thead>
            <tr class="text-left border-b-2 border-gray-100">
                <th class="py-4 font-black text-gray-400 uppercase text-xs">Item Description</th>
                <th class="py-4 font-black text-gray-400 uppercase text-xs text-center">Qty</th>
                <th class="py-4 font-black text-gray-400 uppercase text-xs text-right">Rate</th>
                <th class="py-4 font-black text-gray-400 uppercase text-xs text-right">Amount</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($sale->items as $item)
                <tr>
                    <td class="py-5">
                        <p class="font-bold text-gray-800">{{ dynamic_name($item->medicine) }}</p>
                        <p class="text-xs text-gray-400">{{ $item->medicine->generic_name }}</p>
                    </td>
                    <td class="py-5 text-center font-bold">{{ locale_num($item->qty) }}</td>
                    <td class="py-5 text-right font-medium">৳{{ locale_num(number_format($item->unit_price, 2)) }}</td>
                    <td class="py-5 text-right font-black text-gray-800">৳{{ locale_num(number_format($item->total_price, 2)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

        <!-- Totals -->
    <div id="memo-totals-full" class="w-full border-t border-gray-100 pt-6 space-y-3">
        <div class="flex items-center justify-between text-gray-500">
            <span class="text-left">{{ __('messages.subtotal') }}</span>
            <span class="font-bold text-right tabular-nums">৳{{ locale_num(number_format($sale->subtotal, 2)) }}</span>
        </div>
        <div class="flex items-center justify-between text-gray-500">
            <span class="text-left">{{ __('messages.vat') }} (5%)</span>
            <span class="font-bold text-right tabular-nums">৳{{ locale_num(number_format($sale->tax, 2)) }}</span>
        </div>
        @if($sale->discount > 0)
            <div class="flex items-center justify-between text-red-500">
                <span class="text-left">{{ __('messages.discount') }}</span>
                <span class="font-bold text-right tabular-nums">-৳{{ locale_num(number_format($sale->discount, 2)) }}</span>
            </div>
        @endif
        <div class="flex items-center justify-between text-2xl font-black text-blue-600 pt-3 border-t">
            <span class="text-left">{{ __('messages.total') }}</span>
            <span class="text-right tabular-nums">৳{{ locale_num(number_format($sale->total, 2)) }}</span>
        </div>
        <div class="flex items-center justify-between text-green-600 font-bold">
            <span class="text-left">Paid</span>
            <span class="text-right tabular-nums">৳{{ locale_num(number_format($sale->paid, 2)) }}</span>
        </div>
        @if($sale->due > 0)
            <div class="flex items-center justify-between text-red-600 font-black p-2 bg-red-50 rounded-lg">
                <span class="text-left">{{ __('messages.due_balance') }}</span>
                <span class="text-right tabular-nums">৳{{ locale_num(number_format($sale->due, 2)) }}</span>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="mt-12 pt-8 border-t border-dashed border-gray-200 text-center">
        <p class="text-gray-400 text-sm italic mb-4">"Get well soon. Thank you for choosing PharmaPro!"</p>
        <button onclick="window.print()" class="bg-gray-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-black transition print:hidden">Print Invoice</button>
    </div>
</div>
<style id="memo-totals-full-style">
  #memo-totals-full {
    width: 100% !important;
    max-width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    display: block !important;
  }
  #memo-totals-full > div {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    width: 100% !important;
  }
  #memo-totals-full > div > span:first-child {
    text-align: left !important;
    margin-right: auto !important;
  }
  #memo-totals-full > div > span:last-child {
    text-align: right !important;
    margin-left: auto !important;
    white-space: nowrap !important;
  }
</style>
@endsection


