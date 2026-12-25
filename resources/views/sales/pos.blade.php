@extends('layouts.app')

@section('title', 'POS - Point of Sale')
@section('page_title', __('messages.sales_pos'))

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- POS Selection Section -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Search Medicine -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="relative">
                <input type="text" id="medSearch" 
                       placeholder="{{ __('messages.search') }} (Name / Generic / Code)..."
                       class="w-full border-2 border-blue-100 rounded-xl px-12 py-4 text-lg focus:border-blue-500 outline-none transition shadow-sm">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-2xl">🔍</span>
                <div id="search-results" class="absolute z-50 w-full bg-white mt-2 rounded-xl shadow-2xl border border-gray-100 hidden overflow-hidden max-h-80 overflow-y-auto">
                    <!-- Results injected here -->
                </div>
            </div>
        </div>

        <!-- Cart Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">{{ __('messages.items') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center w-32">{{ __('messages.qty') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">{{ __('messages.price') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">{{ __('messages.total') }}</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody id="pos-items" class="divide-y divide-gray-50">
                    <!-- Items injected via JS -->
                </tbody>
            </table>
            <div id="empty-cart-msg" class="p-12 text-center text-gray-400 italic">
                {{ __('messages.no_results') ?? 'No items added yet' }}
            </div>
        </div>
    </div>

    <!-- Billing Summary Section -->
    <div class="lg:col-span-1">
        <div class="bg-white p-8 rounded-2xl shadow-xl border border-blue-50 sticky top-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">{{ __('messages.complete_billing') }}</h3>
            
            <!-- Customer / Patient Selection -->
            <div class="mb-6 space-y-3">
                <div class="flex justify-between items-center">
                    <label class="block text-xs font-bold text-gray-500 uppercase">{{ __('messages.customer_patient') }}</label>
                    <button onclick="openCustomerModal()" class="text-xs font-bold text-blue-600 hover:underline">+ {{ __('messages.add_new') }}</button>
                </div>
                <div class="relative">
                    <input type="text" id="custSearch" placeholder="Search customer/patient..." class="w-full border rounded-xl px-4 py-3 text-sm focus:border-blue-500 outline-none">
                    <div id="cust-results" class="absolute z-40 w-full bg-white mt-1 rounded-xl shadow-lg border hidden max-h-48 overflow-y-auto"></div>
                </div>
                <input type="hidden" id="selected_customer_id">
                <div id="selected-customer-badge" class="hidden p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs font-bold text-blue-800 flex justify-between items-center">
                    <span id="cust-badge-text"></span>
                    <button onclick="clearCustomer()" class="text-red-500 font-bold">&times;</button>
                </div>
            </div>

            <div class="space-y-4 mb-8">
                <div class="flex justify-between text-gray-600">
                    <span>{{ __('messages.subtotal') }}</span>
                    <span id="subtotal" class="font-bold">0.00</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>{{ __('messages.vat') }} (5%)</span>
                    <span id="tax" class="font-bold">0.00</span>
                </div>
                <div class="flex items-center justify-between text-gray-600">
                    <span>{{ __('messages.discount') }}</span>
                    <input type="number" id="discount-input" value="0" class="w-24 text-right border rounded-lg px-2 py-1 outline-none focus:border-blue-500">
                </div>
                <div class="flex justify-between text-2xl font-black text-blue-600 pt-4 border-t border-dashed">
                    <span>{{ __('messages.total') }}</span>
                    <span id="grand-total">0.00</span>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">{{ __('messages.paid_amount') }}</label>
                    <input type="number" id="paid-input" class="w-full border-2 border-green-200 rounded-xl px-4 py-4 text-2xl font-bold text-green-700 focus:border-green-500 outline-none transition">
                </div>
                <div class="flex justify-between text-red-600 font-bold p-3 bg-red-50 rounded-xl">
                    <span>{{ __('messages.due_balance') }}</span>
                    <span id="due-amount">0.00</span>
                </div>
                <button onclick="processSale()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:scale-[1.02] active:scale-95 text-xl mt-4">
                    {{ __('messages.complete_billing') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Customer Modal -->
<div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl max-w-md w-full p-8 shadow-2xl">
        <h3 class="text-xl font-bold mb-4">{{ __('messages.registered_customer') }} / {{ __('messages.patients') }}</h3>
        <form id="quickCustomerForm" onsubmit="saveCustomer(event)" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">{{ __('messages.name') }}</label>
                <input type="text" name="name" required class="w-full border rounded-xl px-4 py-2 outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">{{ __('messages.phone') }}</label>
                <input type="text" name="phone" class="w-full border rounded-xl px-4 py-2 outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">{{ __('messages.type') }}</label>
                <select name="type" class="w-full border rounded-xl px-4 py-2 outline-none focus:border-blue-500">
                    <option value="customer">Customer</option>
                    <option value="patient">Patient</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeCustomerModal()" class="px-5 py-2 rounded-xl border text-gray-600 font-bold">{{ __('messages.cancel') }}</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold">{{ __('messages.save') }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let cart = [];

    // Live Medicine Search
    document.getElementById('medSearch').addEventListener('input', function() {
        let term = this.value;
        let resultsBox = document.getElementById('search-results');
        if (term.length < 1) {
            resultsBox.classList.add('hidden');
            return;
        }

        fetch(`/sales/search-medicines?term=${encodeURIComponent(term)}`)
            .then(res => res.json())
            .then(data => {
                resultsBox.innerHTML = '';
                if (data.length === 0) {
                    resultsBox.innerHTML = `<div class="p-4 text-gray-400 italic">{{ __('messages.no_results') }}</div>`;
                } else {
                    data.forEach(med => {
                        resultsBox.innerHTML += `
                            <div onclick='addToCart(${JSON.stringify(med)})' class="p-4 hover:bg-blue-50 cursor-pointer border-b flex justify-between items-center transition">
                                <div>
                                    <div class="font-bold text-gray-800">${med.name} (${med.strength})</div>
                                    <div class="text-xs text-gray-500">${med.generic_name || ''} | Code: ${med.code || 'N/A'}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-blue-600">৳${med.sale_price}</div>
                                    <div class="text-xs text-green-600 font-semibold">Stock: ${med.stock_qty}</div>
                                </div>
                            </div>
                        `;
                    });
                }
                resultsBox.classList.remove('hidden');
            });
    });

    function addToCart(med) {
        let existing = cart.find(item => item.id === med.id);
        if (existing) {
            if (existing.qty < med.stock_qty) {
                existing.qty++;
            } else {
                alert('Insufficient stock!');
            }
        } else {
            cart.push({
                id: med.id,
                name: `${med.name} (${med.strength})`,
                price: parseFloat(med.sale_price),
                qty: 1,
                stock: med.stock_qty
            });
        }
        document.getElementById('medSearch').value = '';
        document.getElementById('search-results').classList.add('hidden');
        renderCart();
    }

    function updateQty(id, qty) {
        let item = cart.find(i => i.id === id);
        if (item) {
            let q = parseInt(qty);
            if (q > item.stock) {
                alert('Insufficient stock!');
                item.qty = item.stock;
            } else if (q < 1) {
                item.qty = 1;
            } else {
                item.qty = q;
            }
            renderCart();
        }
    }

    function removeItem(id) {
        cart = cart.filter(i => i.id !== id);
        renderCart();
    }

    function renderCart() {
        let tbody = document.getElementById('pos-items');
        let emptyMsg = document.getElementById('empty-cart-msg');
        tbody.innerHTML = '';

        if (cart.length === 0) {
            emptyMsg.classList.remove('hidden');
            updateTotals(0, 0, 0);
            return;
        }

        emptyMsg.classList.add('hidden');
        let subtotal = 0;

        cart.forEach(item => {
            let total = item.price * item.qty;
            subtotal += total;
            tbody.innerHTML += `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-bold text-gray-800">${item.name}</td>
                    <td class="px-6 py-4 text-center">
                        <input type="number" value="${item.qty}" min="1" max="${item.stock}" onchange="updateQty(${item.id}, this.value)" class="w-20 text-center border rounded-lg py-1 font-bold">
                    </td>
                    <td class="px-6 py-4 text-right font-semibold">৳${item.price.toFixed(2)}</td>
                    <td class="px-6 py-4 text-right font-bold text-blue-600">৳${total.toFixed(2)}</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="removeItem(${item.id})" class="text-red-500 font-bold hover:text-red-700">&times;</button>
                    </td>
                </tr>
            `;
        });

        let discount = parseFloat(document.getElementById('discount-input').value) || 0;
        let tax = (subtotal - discount) * 0.05;
        let grandTotal = (subtotal - discount) + tax;
        updateTotals(subtotal, tax, grandTotal);
    }

    document.getElementById('discount-input').addEventListener('input', renderCart);
    document.getElementById('paid-input').addEventListener('input', function() {
        let grandTotal = parseFloat(document.getElementById('grand-total').innerText.replace('৳', '')) || 0;
        let paid = parseFloat(this.value) || 0;
        let due = Math.max(0, grandTotal - paid);
        document.getElementById('due-amount').innerText = '৳' + due.toFixed(2);
    });

    function updateTotals(subtotal, tax, grandTotal) {
        document.getElementById('subtotal').innerText = '৳' + subtotal.toFixed(2);
        document.getElementById('tax').innerText = '৳' + tax.toFixed(2);
        document.getElementById('grand-total').innerText = '৳' + grandTotal.toFixed(2);
        
        let paid = parseFloat(document.getElementById('paid-input').value) || 0;
        let due = Math.max(0, grandTotal - paid);
        document.getElementById('due-amount').innerText = '৳' + due.toFixed(2);
    }

    // Customer Search
    document.getElementById('custSearch').addEventListener('input', function() {
        let term = this.value;
        let resultsBox = document.getElementById('cust-results');
        if (term.length < 1) {
            resultsBox.classList.add('hidden');
            return;
        }

        fetch(`/customers/search?term=${encodeURIComponent(term)}`)
            .then(res => res.json())
            .then(data => {
                resultsBox.innerHTML = '';
                if (data.length === 0) {
                    resultsBox.innerHTML = `<div class="p-3 text-gray-400 italic">No customer found</div>`;
                } else {
                    data.forEach(cust => {
                        resultsBox.innerHTML += `
                            <div onclick='selectCustomer(${JSON.stringify(cust)})' class="p-3 hover:bg-blue-50 cursor-pointer border-b text-xs">
                                <div class="font-bold text-gray-800">${cust.name} (${cust.phone || 'No phone'})</div>
                                <div class="text-gray-500 uppercase">${cust.type}</div>
                            </div>
                        `;
                    });
                }
                resultsBox.classList.remove('hidden');
            });
    });

    function selectCustomer(cust) {
        document.getElementById('selected_customer_id').value = cust.id;
        document.getElementById('cust-badge-text').innerText = `${cust.name} (${cust.phone || 'N/A'}) - [${cust.type.toUpperCase()}]`;
        document.getElementById('selected-customer-badge').classList.remove('hidden');
        document.getElementById('custSearch').value = '';
        document.getElementById('cust-results').classList.add('hidden');
    }

    function clearCustomer() {
        document.getElementById('selected_customer_id').value = '';
        document.getElementById('selected-customer-badge').classList.add('hidden');
    }

    function openCustomerModal() {
        document.getElementById('customerModal').classList.remove('hidden');
    }

    function closeCustomerModal() {
        document.getElementById('customerModal').classList.add('hidden');
    }

    function saveCustomer(e) {
        e.preventDefault();
        let form = document.getElementById('quickCustomerForm');
        let formData = new FormData(form);

        fetch('/customers', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                selectCustomer(data.customer);
                closeCustomerModal();
                form.reset();
            } else {
                alert('Error saving customer');
            }
        });
    }

    function processSale() {
        if (cart.length === 0) {
            alert('Cart is empty!');
            return;
        }

        let paid = parseFloat(document.getElementById('paid-input').value) || 0;
        let grandTotal = parseFloat(document.getElementById('grand-total').innerText.replace('৳', '')) || 0;

        if (paid < grandTotal) {
            if (!confirm('Paid amount is less than total. Proceed with due?')) return;
        }

        let customer_id = document.getElementById('selected_customer_id').value;

        let payload = {
            customer_id: customer_id || null,
            items: cart.map(i => ({ id: i.id, qty: i.qty })),
            discount: parseFloat(document.getElementById('discount-input').value) || 0,
            paid: paid,
            _token: '{{ csrf_token() }}'
        };

        fetch('/sales', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Sale completed successfully!');
                window.location.href = `/sales/${data.sale_id}`;
            } else {
                alert(data.message || 'Error processing sale');
            }
        });
    }
</script>
@endpush

<script id="posLiveSearchInit">
document.addEventListener("DOMContentLoaded", function () {
    // Live Customer / Patient Phone & Name Search
    const partyInput = document.querySelector('input[placeholder*="customer"], input[placeholder*="patient"], input[placeholder*="কাস্টমার"], input[placeholder*="রোগী"]');
    if (partyInput) {
        let partyBox = document.createElement("div");
        partyBox.className = "bg-white border border-gray-300 rounded shadow-lg mt-1 max-h-56 overflow-y-auto hidden z-50";
        partyBox.style.position = "absolute";
        partyBox.style.width = partyInput.offsetWidth ? partyInput.offsetWidth + "px" : "100%";
        partyInput.parentNode.style.position = "relative";
        partyInput.parentNode.appendChild(partyBox);

        partyInput.addEventListener("input", function () {
            const q = this.value.trim();
            if (q.length < 1) { partyBox.classList.add("hidden"); return; }
            fetch("/pos/search-party?q=" + encodeURIComponent(q))
                .then(r => r.json())
                .then(items => {
                    if (!items.length) {
                        partyBox.innerHTML = '<div class="px-3 py-2 text-sm text-gray-600">No result found / কোনো ফলাফল পাওয়া যায়নি</div>';
                    } else {
                        partyBox.innerHTML = items.map(it =>
                            `<div class="px-3 py-2 hover:bg-blue-50 cursor-pointer border-b text-sm" data-name="${it.name}" data-phone="${it.phone || ""}" data-type="${it.type}" data-id="${it.id}">
                                <strong>${it.name}</strong> <span class="text-gray-600 font-mono">${it.phone || ""}</span>
                                <span class="text-xs ml-1 px-1.5 py-0.5 rounded bg-gray-200">${it.type === "patient" ? "রোগী/Patient" : "কাস্টমার/Customer"}</span>
                            </div>`
                        ).join("");
                    }
                    partyBox.classList.remove("hidden");
                }).catch(() => {});
        });

        partyBox.addEventListener("click", function (e) {
            const row = e.target.closest("[data-id]");
            if (!row) return;
            partyInput.value = row.dataset.name + (row.dataset.phone ? " (" + row.dataset.phone + ")" : "");
            partyBox.classList.add("hidden");
        });
    }

    // Live Medicine / Product Search
    const medInput = document.querySelector('input[placeholder*="Napa"], input[placeholder*="medicine"], input[placeholder*="ওষুধ"], input[type="search"]');
    if (medInput) {
        let medBox = document.createElement("div");
        medBox.className = "bg-white border border-gray-300 rounded shadow-lg mt-1 max-h-56 overflow-y-auto hidden z-50";
        medBox.style.position = "absolute";
        medBox.style.width = "100%";
        medInput.parentNode.style.position = "relative";
        medInput.parentNode.appendChild(medBox);

        medInput.addEventListener("input", function () {
            const q = this.value.trim();
            if (q.length < 1) { medBox.classList.add("hidden"); return; }
            fetch("/pos/search-medicine?q=" + encodeURIComponent(q))
                .then(r => r.json())
                .then(items => {
                    if (!items.length) {
                        medBox.innerHTML = '<div class="px-3 py-2 text-sm text-gray-600">No medicine found / কোনো ওষুধ পাওয়া যায়নি</div>';
                    } else {
                        medBox.innerHTML = items.map(it =>
                            `<div class="px-3 py-2 hover:bg-blue-50 cursor-pointer border-b text-sm flex justify-between" data-name="${it.name}">
                                <span><strong>${it.name}</strong> (Stock: ${it.stock})</span>
                                <span class="font-mono font-bold">৳${Number(it.price).toFixed(2)}</span>
                            </div>`
                        ).join("");
                    }
                    medBox.classList.remove("hidden");
                }).catch(() => {});
        });

        medBox.addEventListener("click", function (e) {
            const row = e.target.closest("[data-name]");
            if (!row) return;
            medInput.value = row.dataset.name;
            medBox.classList.add("hidden");
        });
    }
});
</script>


<script id="posCartHelper">
document.addEventListener("DOMContentLoaded", function () {
    const medInput = document.querySelector('input[placeholder*="Napa"], input[placeholder*="medicine"], input[placeholder*="ওষুধ"], input[type="search"]');
    if (!medInput) return;

    let cart = [];
    const tbody = document.querySelector("table tbody");

    function renderCart() {
        if (!tbody) return;
        if (cart.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center py-6 text-gray-500">কোনো ফলাফল পাওয়া যায়নি</td></tr>';
        } else {
            tbody.innerHTML = cart.map((item, i) => `
                <tr class="border-b">
                    <td class="px-4 py-3 font-semibold">${item.name}</td>
                    <td class="px-4 py-3">
                        <input type="number" min="1" value="${item.qty}" data-idx="${i}" class="pos-qty border rounded px-2 py-1 w-20 text-center">
                    </td>
                    <td class="px-4 py-3 font-mono">${item.price.toFixed(2)}</td>
                    <td class="px-4 py-3 font-mono font-bold">${(item.price * item.qty).toFixed(2)}</td>
                </tr>
            `).join("");
        }
        const subtotal = cart.reduce((s, it) => s + it.price * it.qty, 0);
        const vat = subtotal * 0.05;
        const total = subtotal + vat;
        document.querySelectorAll("div, span, td").forEach(el => {
            if (el.children.length === 0 && el.textContent.trim() === "0.00") {
                // leave safe fallback
            }
        });
    }

    document.addEventListener("click", function (e) {
        const row = e.target.closest("[data-name]");
        if (!row || !row.closest("div.shadow-lg")) return;
        const name = row.dataset.name;
        const priceText = row.querySelector(".font-mono")?.textContent || "0";
        const price = parseFloat(priceText.replace(/[^0-9.]/g, "")) || 0;
        const existing = cart.find(c => c.name === name);
        if (existing) existing.qty += 1;
        else cart.push({ name, price, qty: 1 });
        renderCart();
    });

    document.addEventListener("input", function (e) {
        if (!e.target.classList.contains("pos-qty")) return;
        const idx = parseInt(e.target.dataset.idx, 10);
        cart[idx].qty = Math.max(1, parseInt(e.target.value, 10) || 1);
        renderCart();
    });
});
</script>

@endsection
