@extends('layouts.app')

@section('title', 'POS - Point of Sale')
@section('page_title', app()->getLocale() == 'bn' ? '🛒 সেলস / পিওএস' : '🛒 Sales / POS')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- POS Selection Section -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="relative">
                <input type="text" id="medSearch" 
                       placeholder="{{ app()->getLocale() == 'bn' ? 'ওষুধের নাম বা জেনেরিক দিয়ে খুঁজুন...' : 'Search medicine by name or generic...' }}"
                       class="w-full border-2 border-blue-100 rounded-xl px-12 py-4 text-lg focus:border-blue-500 outline-none transition shadow-sm">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-2xl">🔍</span>
                <div id="search-results" class="absolute z-50 w-full bg-white mt-2 rounded-xl shadow-2xl border border-gray-100 hidden overflow-hidden">
                    <!-- Results will be injected here -->
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">{{ app()->getLocale() == 'bn' ? 'আইটেম' : 'Item' }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center w-32">{{ app()->getLocale() == 'bn' ? 'পরিমাণ' : 'Qty' }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">{{ app()->getLocale() == 'bn' ? 'মূল্য' : 'Price' }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">{{ app()->getLocale() == 'bn' ? 'মোট' : 'Total' }}</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody id="pos-items" class="divide-y divide-gray-50">
                    <!-- Items injected via JS -->
                </tbody>
            </table>
            <div id="empty-cart-msg" class="p-12 text-center text-gray-400 italic">
                {{ app()->getLocale() == 'bn' ? 'কোনো ওষুধ যোগ করা হয়নি' : 'No items added yet' }}
            </div>
        </div>
    </div>

    <!-- Billing Summary Section -->
    <div class="lg:col-span-1">
        <div class="bg-white p-8 rounded-2xl shadow-xl border border-blue-50 sticky top-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">{{ app()->getLocale() == 'bn' ? 'বিলিং সামারি' : 'Billing Summary' }}</h3>
            
            <div class="space-y-4 mb-8">
                <div class="flex justify-between text-gray-600">
                    <span>{{ app()->getLocale() == 'bn' ? 'সাবটোটাল' : 'Subtotal' }}</span>
                    <span id="subtotal" class="font-bold">0.00</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>{{ app()->getLocale() == 'bn' ? 'ভ্যাট (৫%)' : 'VAT (5%)' }}</span>
                    <span id="tax" class="font-bold">0.00</span>
                </div>
                <div class="flex items-center justify-between text-gray-600">
                    <span>{{ app()->getLocale() == 'bn' ? 'ডিসকাউন্ট' : 'Discount' }}</span>
                    <input type="number" id="discount-input" value="0" class="w-24 text-right border rounded-lg px-2 py-1 outline-none focus:border-blue-500">
                </div>
                <div class="flex justify-between text-2xl font-black text-blue-600 pt-4 border-t border-dashed">
                    <span>{{ app()->getLocale() == 'bn' ? 'সর্বমোট' : 'Total' }}</span>
                    <span id="grand-total">0.00</span>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">{{ app()->getLocale() == 'bn' ? 'কাস্টমার নাম' : 'Customer Name' }}</label>
                    <input type="text" id="cust-name" class="w-full border rounded-xl px-4 py-3 focus:border-blue-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">{{ app()->getLocale() == 'bn' ? 'পেড এমাউন্ট' : 'Paid Amount' }}</label>
                    <input type="number" id="paid-input" class="w-full border-2 border-green-200 rounded-xl px-4 py-4 text-2xl font-bold text-green-700 focus:border-green-500 outline-none transition">
                </div>
                <div class="flex justify-between text-red-600 font-bold p-3 bg-red-50 rounded-xl">
                    <span>{{ app()->getLocale() == 'bn' ? 'বকেয়া / ডিউ' : 'Due Balance' }}</span>
                    <span id="due-amount">0.00</span>
                </div>
                <button onclick="processSale()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:scale-[1.02] active:scale-95 text-xl mt-4">
                    {{ app()->getLocale() == 'bn' ? 'বিল সম্পন্ন করুন' : 'Complete Billing' }}
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let cart = [];

    // Search functionality
    document.getElementById('medSearch').addEventListener('input', async (e) => {
        const term = e.target.value;
        const resultsDiv = document.getElementById('search-results');
        
        if (term.length < 2) {
            resultsDiv.classList.add('hidden');
            return;
        }

        const res = await fetch(`/sales/search-medicines?term=${term}`);
        const data = await res.json();

        resultsDiv.innerHTML = '';
        if (data.length > 0) {
            data.forEach(med => {
                const div = document.createElement('div');
                div.className = 'p-4 hover:bg-blue-50 cursor-pointer border-b last:border-0 transition';
                div.innerHTML = `
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="font-bold text-gray-900">${med.name} <small class="text-gray-500">${med.strength}</small></div>
                            <div class="text-xs text-blue-600">${med.generic_name}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-black text-gray-800">৳${med.sale_price}</div>
                            <div class="text-[10px] uppercase font-bold text-green-600">Stock: ${med.stock_qty}</div>
                        </div>
                    </div>
                `;
                div.onclick = () => addToCart(med);
                resultsDiv.appendChild(div);
            });
            resultsDiv.classList.remove('hidden');
        } else {
            resultsDiv.classList.add('hidden');
        }
    });

    function addToCart(med) {
        document.getElementById('search-results').classList.add('hidden');
        document.getElementById('medSearch').value = '';

        const existing = cart.find(i => i.id === med.id);
        if (existing) {
            existing.qty++;
        } else {
            cart.push({...med, qty: 1});
        }
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('pos-items');
        const emptyMsg = document.getElementById('empty-cart-msg');
        container.innerHTML = '';
        
        if (cart.length === 0) {
            emptyMsg.classList.remove('hidden');
        } else {
            emptyMsg.classList.add('hidden');
            cart.forEach((item, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">${item.name}</div>
                        <div class="text-xs text-gray-500">${item.generic_name}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center border rounded-lg overflow-hidden">
                            <button onclick="updateQty(${index}, -1)" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 font-bold">-</button>
                            <input type="text" readonly value="${item.qty}" class="w-12 text-center text-sm font-bold border-x">
                            <button onclick="updateQty(${index}, 1)" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 font-bold">+</button>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right font-medium">৳${item.sale_price}</td>
                    <td class="px-6 py-4 text-right font-black text-gray-900">৳${(item.sale_price * item.qty).toFixed(2)}</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="removeFromCart(${index})" class="text-red-400 hover:text-red-600 font-bold">✕</button>
                    </td>
                `;
                container.appendChild(row);
            });
        }
        calculateTotals();
    }

    function updateQty(index, delta) {
        cart[index].qty += delta;
        if (cart[index].qty < 1) cart.splice(index, 1);
        renderCart();
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function calculateTotals() {
        const subtotal = cart.reduce((acc, item) => acc + (item.sale_price * item.qty), 0);
        const discount = parseFloat(document.getElementById('discount-input').value) || 0;
        const tax = (subtotal - discount) * 0.05;
        const total = (subtotal - discount) + tax;
        const paid = parseFloat(document.getElementById('paid-input').value) || 0;
        const due = Math.max(0, total - paid);

        document.getElementById('subtotal').innerText = subtotal.toFixed(2);
        document.getElementById('tax').innerText = tax.toFixed(2);
        document.getElementById('grand-total').innerText = total.toFixed(2);
        document.getElementById('due-amount').innerText = due.toFixed(2);
    }

    document.getElementById('discount-input').addEventListener('input', calculateTotals);
    document.getElementById('paid-input').addEventListener('input', calculateTotals);

    async function processSale() {
        if (cart.length === 0) {
            alert('Cart is empty!');
            return;
        }

        const data = {
            customer_name: document.getElementById('cust-name').value,
            discount: parseFloat(document.getElementById('discount-input').value),
            paid: parseFloat(document.getElementById('paid-input').value),
            items: cart.map(i => ({id: i.id, qty: i.qty})),
            _token: "{{ csrf_token() }}"
        };

        const res = await fetch('/sales', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });

        const result = await res.json();
        if (result.success) {
            window.location.href = `/sales/${result.sale_id}`;
        } else {
            alert(result.message);
        }
    }
</script>
@endpush
@endsection
