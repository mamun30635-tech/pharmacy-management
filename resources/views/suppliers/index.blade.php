@extends('layouts.app')

@section('title', app()->getLocale() == 'bn' ? 'সাপ্লায়ার ম্যানেজমেন্ট' : 'Supplier Management')
@section('page_title', app()->getLocale() == 'bn' ? 'সাপ্লায়ার ম্যানেজমেন্ট' : 'Supplier Management')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-pharmacy-dark">
            {{ app()->getLocale() == 'bn' ? '🚛 সাপ্লায়ার তালিকা' : '🚛 Supplier List' }}
        </h2>
        <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-200">
            {{ app()->getLocale() == 'bn' ? '➕ নতুন সাপ্লায়ার' : '➕ Add New Supplier' }}
        </button>
    </div>

    <!-- Search Card -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('suppliers.index') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search }}" 
                       placeholder="{{ app()->getLocale() == 'bn' ? 'নাম, ফোন বা ইমেইল দিয়ে খুঁজুন...' : 'Search by name, phone or email...' }}"
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none transition">
            </div>
            <button type="submit" class="bg-gray-800 text-white px-8 py-2 rounded-lg font-bold hover:bg-black transition">
                {{ app()->getLocale() == 'bn' ? 'খুঁজুন' : 'Search' }}
            </button>
            @if($search)
                <a href="{{ route('suppliers.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg flex items-center">✕</a>
            @endif
        </form>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">{{ app()->getLocale() == 'bn' ? 'নাম' : 'Name' }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">{{ app()->getLocale() == 'bn' ? 'যোগাযোগ' : 'Contact' }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">{{ app()->getLocale() == 'bn' ? 'ঠিকানা' : 'Address' }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-right">{{ app()->getLocale() == 'bn' ? 'বকেয়া (Due)' : 'Due Balance' }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-right">{{ app()->getLocale() == 'bn' ? 'অ্যাকশন' : 'Action' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $supplier->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="text-gray-900 font-medium">{{ $supplier->phone ?? '-' }}</div>
                                <div class="text-gray-500">{{ $supplier->email ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 text-sm">{{ $supplier->address ?? '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-bold {{ $supplier->due_balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format($supplier->due_balance, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick="openEditModal({{ json_encode($supplier) }})"
                                        class="text-blue-600 hover:text-blue-800 font-bold">
                                    {{ app()->getLocale() == 'bn' ? 'এডিট' : 'Edit' }}
                                </button>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirmDelete(event)">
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
                                {{ app()->getLocale() == 'bn' ? 'কোনো সাপ্লায়ার পাওয়া যায়নি।' : 'No suppliers found.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suppliers->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="supplierModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden">
        <div class="bg-blue-600 p-6 text-white flex justify-between items-center">
            <h3 id="modalTitle" class="text-xl font-bold"></h3>
            <button onclick="closeModal()" class="text-2xl hover:text-gray-200">✕</button>
        </div>
        <form id="supplierForm" method="POST" class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            <div id="methodField" class="md:col-span-2"></div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">{{ app()->getLocale() == 'bn' ? 'সাপ্লায়ারের নাম' : 'Supplier Name' }} *</label>
                <input type="text" id="supName" name="name" required class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">{{ app()->getLocale() == 'bn' ? 'ফোন নম্বর' : 'Phone Number' }}</label>
                <input type="text" id="supPhone" name="phone" class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">{{ app()->getLocale() == 'bn' ? 'ইমেইল' : 'Email Address' }}</label>
                <input type="email" id="supEmail" name="email" class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">{{ app()->getLocale() == 'bn' ? 'ঠিকানা' : 'Address' }}</label>
                <textarea id="supAddress" name="address" rows="2" class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">{{ app()->getLocale() == 'bn' ? 'প্রাথমিক বকেয়া' : 'Initial Due' }}</label>
                <input type="number" step="0.01" id="supDue" name="due_balance" value="0" class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition">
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
    const modal = document.getElementById('supplierModal');
    const form = document.getElementById('supplierForm');
    const title = document.getElementById('modalTitle');
    const methodField = document.getElementById('methodField');

    function openAddModal() {
        title.innerText = "{{ app()->getLocale() == 'bn' ? '➕ নতুন সাপ্লায়ার' : '➕ Add Supplier' }}";
        form.action = "{{ route('suppliers.store') }}";
        methodField.innerHTML = '';
        form.reset();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(supplier) {
        title.innerText = "{{ app()->getLocale() == 'bn' ? '✏️ সাপ্লায়ার এডিট' : '✏️ Edit Supplier' }}";
        form.action = "/suppliers/" + supplier.id;
        methodField.innerHTML = '@method("PUT")';
        document.getElementById('supName').value = supplier.name;
        document.getElementById('supPhone').value = supplier.phone || '';
        document.getElementById('supEmail').value = supplier.email || '';
        document.getElementById('supAddress').value = supplier.address || '';
        document.getElementById('supDue').value = supplier.due_balance || 0;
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
            text: "{{ app()->getLocale() == 'bn' ? 'এই সাপ্লায়ার ডিলিট করলে আর ফিরে পাওয়া যাবে না!' : 'This supplier will be permanently deleted!' }}",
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
