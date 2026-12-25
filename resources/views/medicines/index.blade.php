@extends('layouts.app')

@section('title', app()->getLocale() == 'bn' ? 'ওষুধ ম্যানেজমেন্ট' : 'Medicine Management')
@section('page_title', app()->getLocale() == 'bn' ? 'ওষুধ ম্যানেজমেন্ট' : 'Medicine Management')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-pharmacy-dark">
            {{ app()->getLocale() == 'bn' ? '💊 ওষুধ তালিকা' : '💊 Medicine List' }}
        </h2>
        <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-200">
            {{ app()->getLocale() == 'bn' ? '➕ নতুন ওষুধ' : '➕ Add New Medicine' }}
        </button>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('medicines.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <input type="text" name="search" value="{{ $search }}" 
                       placeholder="{{ app()->getLocale() == 'bn' ? 'নাম, জেনেরিক বা কোম্পানি দিয়ে খুঁজুন...' : 'Search by name, generic or company...' }}"
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none transition">
            </div>
            <div>
                <select name="category_id" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none transition">
                    <option value="">{{ app()->getLocale() == 'bn' ? 'সব ক্যাটাগরি' : 'All Categories' }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-gray-800 text-white px-8 py-2 rounded-lg font-bold hover:bg-black transition">
                {{ app()->getLocale() == 'bn' ? 'ফিল্টার' : 'Filter' }}
            </button>
        </form>
    </div>

    <!-- Medicines Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase">{{ app()->getLocale() == 'bn' ? 'ওষুধের নাম' : 'Medicine' }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase">{{ app()->getLocale() == 'bn' ? 'ক্যাটাগরি' : 'Category' }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase text-right">{{ app()->getLocale() == 'bn' ? 'মূল্য (বিক্রি)' : 'Price (Sale)' }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase text-center">{{ app()->getLocale() == 'bn' ? 'স্টক' : 'Stock' }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase text-right">{{ app()->getLocale() == 'bn' ? 'অ্যাকশন' : 'Action' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($medicines as $med)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $med->name }} <span class="text-xs font-normal text-gray-500">({{ $med->strength }})</span></div>
                                <div class="text-xs text-gray-500">{{ $med->generic_name }}</div>
                                <div class="text-[10px] text-blue-600 font-bold uppercase">{{ $med->manufacturer }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-700">
                                {{ $med->category->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900">
                                {{ number_format($med->sale_price, 2) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $med->stock_qty <= $med->alert_qty ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                    {{ $med->stock_qty }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick="openEditModal({{ json_encode($med) }})" class="text-blue-600 hover:text-blue-800 font-bold">
                                    {{ app()->getLocale() == 'bn' ? 'এডিট' : 'Edit' }}
                                </button>
                                <form action="{{ route('medicines.destroy', $med) }}" method="POST" class="inline" onsubmit="return confirmDelete(event)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold">
                                        {{ app()->getLocale() == 'bn' ? 'ডিলিট' : 'Delete' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                {{ app()->getLocale() == 'bn' ? 'কোনো ওষুধ পাওয়া যায়নি।' : 'No medicines found.' }}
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

<!-- Add/Edit Modal -->
<div id="medicineModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden">
        <div class="bg-blue-600 p-6 text-white flex justify-between items-center">
            <h3 id="modalTitle" class="text-xl font-bold"></h3>
            <button onclick="closeModal()" class="text-2xl hover:text-gray-200">✕</button>
        </div>
        <form id="medicineForm" method="POST" class="p-8 grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div id="methodField" class="md:col-span-2"></div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'ওষুধের নাম' : 'Medicine Name' }} *</label>
                <input type="text" id="medName" name="name" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'জেনেরিক নাম' : 'Generic Name' }}</label>
                <input type="text" id="medGeneric" name="generic_name" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'ক্যাটাগরি' : 'Category' }}</label>
                <select id="medCategory" name="category_id" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
                    <option value="">{{ app()->getLocale() == 'bn' ? 'নির্বাচন করুন' : 'Select' }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'সাপ্লায়ার' : 'Supplier' }}</label>
                <select id="medSupplier" name="supplier_id" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
                    <option value="">{{ app()->getLocale() == 'bn' ? 'নির্বাচন করুন' : 'Select' }}</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'ফর্ম (যেমন: ট্যাবলেট)' : 'Form (e.g. Tablet)' }}</label>
                <input type="text" id="medForm" name="dosage_form" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'স্ট্রেংথ (যেমন: 500mg)' : 'Strength' }}</label>
                <input type="text" id="medStrength" name="strength" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'ক্রয়মূল্য' : 'Purchase Price' }} *</label>
                <input type="number" step="0.01" id="medPurchase" name="purchase_price" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'বিক্রয়মূল্য' : 'Sale Price' }} *</label>
                <input type="number" step="0.01" id="medSale" name="sale_price" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">{{ app()->getLocale() == 'bn' ? 'স্টক পরিমাণ' : 'Stock Quantity' }} *</label>
                <input type="number" id="medStock" name="stock_qty" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 outline-none transition">
            </div>
            <div class="md:col-span-2 flex gap-4 mt-4">
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-100 text-gray-600 font-bold py-3 rounded-xl hover:bg-gray-200 transition">
                    {{ app()->getLocale() == 'bn' ? 'বাতিল' : 'Cancel' }}
                </button>
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                    {{ app()->getLocale() == 'bn' ? 'সেভ করুন' : 'Save' }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const modal = document.getElementById('medicineModal');
    const form = document.getElementById('medicineForm');
    const title = document.getElementById('modalTitle');
    const methodField = document.getElementById('methodField');

    function openAddModal() {
        title.innerText = "{{ app()->getLocale() == 'bn' ? '➕ নতুন ওষুধ যুক্ত করুন' : '➕ Add New Medicine' }}";
        form.action = "{{ route('medicines.index') }}";
        methodField.innerHTML = '';
        form.reset();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(med) {
        title.innerText = "{{ app()->getLocale() == 'bn' ? '✏️ ওষুধ তথ্য এডিট' : '✏️ Edit Medicine' }}";
        form.action = "/medicines/" + med.id;
        methodField.innerHTML = '@method("PUT")';
        document.getElementById('medName').value = med.name;
        document.getElementById('medGeneric').value = med.generic_name || '';
        document.getElementById('medCategory').value = med.category_id || '';
        document.getElementById('medSupplier').value = med.supplier_id || '';
        document.getElementById('medForm').value = med.dosage_form || '';
        document.getElementById('medStrength').value = med.strength || '';
        document.getElementById('medPurchase').value = med.purchase_price;
        document.getElementById('medSale').value = med.sale_price;
        document.getElementById('medStock').value = med.stock_qty;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmDelete(e) {
        e.preventDefault();
        Swal.fire({
            title: "{{ app()->getLocale() == 'bn' ? 'আপনি কি নিশ্চিত?' : 'Are you sure?' }}",
            text: "{{ app()->getLocale() == 'bn' ? 'এটি ডিলিট করলে ইনভেন্টরি থেকে তথ্য মুছে যাবে!' : 'This medicine will be removed from inventory!' }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: "{{ app()->getLocale() == 'bn' ? 'হ্যাঁ, ডিলিট করুন' : 'Yes, delete it' }}",
            cancelButtonText: "{{ app()->getLocale() == 'bn' ? 'বাতিল' : 'Cancel' }}"
        }).then((result) => {
            if (result.isConfirmed) e.target.submit();
        });
    }
</script>
@endpush
@endsection
