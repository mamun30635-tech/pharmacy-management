@extends('layouts.app')

@section('title', __('messages.medicines'))
@section('page_title', __('messages.medicines'))

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-pharmacy-dark">
            💊 {{ __('messages.medicines') }}
        </h2>
        <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-200">
            ➕ {{ __('messages.add_new') }}
        </button>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('medicines.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <input type="text" name="search" value="{{ $search }}" 
                       placeholder="{{ __('messages.search') }}..."
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none transition">
            </div>
            <div>
                <select name="category_id" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none transition">
                    <option value="">{{ __('messages.categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $category_id == $cat->id ? 'selected' : '' }}>{{ dynamic_name($cat) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-gray-800 text-white px-8 py-2 rounded-lg font-bold hover:bg-black transition">
                {{ __('messages.filter') }}
            </button>
        </form>
    </div>

    <!-- Medicines Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase">{{ __('messages.medicine_name') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase">{{ __('messages.categories') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase text-right">{{ __('messages.price') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase text-center">{{ __('messages.qty') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase text-right">{{ __('messages.action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($medicines as $med)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ dynamic_name($med) }} <span class="text-xs font-normal text-gray-500">({{ $med->strength }})</span></div>
                                <div class="text-xs text-gray-500">{{ $med->generic_name }}</div>
                                <div class="text-[10px] text-blue-600 font-bold uppercase">{{ $med->manufacturer }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-700">
                                {{ dynamic_name($med->category) }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900">
                                ৳ {{ locale_num(number_format($med->sale_price, 2)) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $med->stock_qty <= $med->alert_qty ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                    {{ locale_num($med->stock_qty) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick="openEditModal({{ json_encode($med) }})" class="text-blue-600 hover:text-blue-800 font-bold">
                                    {{ __('messages.edit') }}
                                </button>
                                <form action="{{ route('medicines.destroy', $med) }}" method="POST" class="inline" onsubmit="return confirmDelete(event)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold">
                                        {{ __('messages.delete') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                {{ __('messages.no_results') ?? 'No results found.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($medicines->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Modal Placeholder -->
<div id="medicineModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-y-auto max-h-[90vh]">
        <div class="bg-blue-600 p-6 text-white flex justify-between items-center">
            <h3 id="modalTitle" class="text-xl font-bold"></h3>
            <button onclick="closeModal()" class="text-2xl hover:text-gray-200">✕</button>
        </div>
        <form id="medicineForm" method="POST" class="p-8 space-y-4">
            @csrf
            <div id="methodField"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Name (English) *</label>
                    <input type="text" name="name_en" id="medNameEn" required class="w-full border rounded-xl px-4 py-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">নাম (বাংলা) *</label>
                    <input type="text" name="name_bn" id="medNameBn" required class="w-full border rounded-xl px-4 py-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Generic Name</label>
                    <input type="text" name="generic_name" id="medGeneric" class="w-full border rounded-xl px-4 py-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Strength</label>
                    <input type="text" name="strength" id="medStrength" class="w-full border rounded-xl px-4 py-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">{{ __('messages.categories') }}</label>
                    <select name="category_id" id="medCategory" class="w-full border rounded-xl px-4 py-2">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ dynamic_name($cat) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">{{ __('messages.suppliers') }}</label>
                    <select name="supplier_id" id="medSupplier" class="w-full border rounded-xl px-4 py-2">
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ dynamic_name($sup) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Purchase Price</label>
                    <input type="number" step="0.01" name="purchase_price" id="medPurchasePrice" required class="w-full border rounded-xl px-4 py-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Sale Price</label>
                    <input type="number" step="0.01" name="sale_price" id="medSalePrice" required class="w-full border rounded-xl px-4 py-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Stock Qty</label>
                    <input type="number" name="stock_qty" id="medStock" required class="w-full border rounded-xl px-4 py-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Alert Qty</label>
                    <input type="number" name="alert_qty" id="medAlert" required class="w-full border rounded-xl px-4 py-2">
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-100 text-gray-600 font-bold py-3 rounded-xl hover:bg-gray-200">
                    {{ __('messages.cancel') }}
                </button>
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700">
                    {{ __('messages.save') }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const modal = document.getElementById('medicineModal');
    const form = document.getElementById('medicineForm');
    const title = document.getElementById('modalTitle');
    const methodField = document.getElementById('methodField');

    function openAddModal() {
        title.innerText = "➕ {{ __('messages.add_new') }}";
        form.action = "{{ route('medicines.store') }}";
        methodField.innerHTML = '';
        form.reset();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(med) {
        title.innerText = "✏️ {{ __('messages.edit') }}";
        form.action = "/medicines/" + med.id;
        methodField.innerHTML = '@method("PUT")';
        document.getElementById('medNameEn').value = med.name_en || med.name;
        document.getElementById('medNameBn').value = med.name_bn || '';
        document.getElementById('medGeneric').value = med.generic_name;
        document.getElementById('medStrength').value = med.strength;
        document.getElementById('medCategory').value = med.category_id;
        document.getElementById('medSupplier').value = med.supplier_id;
        document.getElementById('medPurchasePrice').value = med.purchase_price;
        document.getElementById('medSalePrice').value = med.sale_price;
        document.getElementById('medStock').value = med.stock_qty;
        document.getElementById('medAlert').value = med.alert_qty;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }
</script>
@endpush
@endsection
