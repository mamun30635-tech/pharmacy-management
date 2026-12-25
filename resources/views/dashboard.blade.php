@extends('layouts.app')

@section('title', __('messages.dashboard'))
@section('page_title', __('messages.dashboard'))

@section('content')
<div class="space-y-8">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500 mb-1 uppercase font-bold tracking-wider">{{ __('messages.total_medicines') }}</p>
            <p class="text-4xl font-black text-gray-800">{{ locale_num($totalMedicines) }}</p>
        </div>

        <a href="{{ route('categories.index') }}" class="block bg-white rounded-2xl shadow-sm p-6 border-l-4 border-purple-500 hover:bg-purple-50 transition transform hover:scale-[1.02]">
            <p class="text-sm text-gray-500 mb-1 uppercase font-bold tracking-wider">{{ __('messages.total_categories') }}</p>
            <p class="text-4xl font-black text-gray-800">{{ locale_num($totalCategories) }}</p>
        </a>

        <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-amber-500">
            <p class="text-sm text-gray-500 mb-1 uppercase font-bold tracking-wider">{{ __('messages.total_suppliers') }}</p>
            <p class="text-4xl font-black text-gray-800">{{ locale_num($totalSuppliers) }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-emerald-500">
            <p class="text-sm text-gray-500 mb-1 uppercase font-bold tracking-wider">{{ __('messages.total_sales') }}</p>
            <p class="text-4xl font-black text-emerald-700">৳ {{ locale_num(number_format($totalSales, 2)) }}</p>
        </div>
    </div>

    <!-- Low Stock Alert Table -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h2 class="text-xl font-black text-gray-800 flex items-center">
                <span class="mr-3">⚠️</span> {{ __('messages.low_stock_medicines') }}
            </h2>
            <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full font-black uppercase tracking-tighter">
                {{ locale_num($lowStockMedicines->count()) }} {{ __('messages.items') }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-white text-gray-400 text-[10px] font-black uppercase border-b">
                    <tr>
                        <th class="px-8 py-4 tracking-widest">{{ __('messages.medicine_name') }}</th>
                        <th class="px-8 py-4 tracking-widest">{{ __('messages.batch_no') }}</th>
                        <th class="px-8 py-4 tracking-widest">{{ __('messages.current_stock') }}</th>
                        <th class="px-8 py-4 tracking-widest">{{ __('messages.alert_qty') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($lowStockMedicines as $medicine)
                        <tr class="hover:bg-blue-50/20 transition">
                            <td class="px-8 py-5 font-bold text-gray-900">{{ dynamic_name($medicine) }}</td>
                            <td class="px-8 py-5 text-gray-500 font-medium">{{ $medicine->batch_no ?? 'N/A' }}</td>
                            <td class="px-8 py-5 font-black text-red-600 bg-red-50/30">{{ locale_num($medicine->stock_qty) }}</td>
                            <td class="px-8 py-5 text-gray-500 font-bold italic">{{ locale_num($medicine->alert_qty) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-gray-400 italic font-medium">
                                {{ __('messages.no_low_stock') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
