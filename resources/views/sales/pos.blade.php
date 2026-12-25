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
    window.__posCart = window.__posCart || []; var cart = window.__posCart;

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
                        <input type="number" inputmode="numeric" min="1" max="${item.stock}" value="${item.qty}" data-item-id="${item.id}" class="pos-qty-input w-20 text-center border rounded-lg py-1 font-bold">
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
            /* due allowed directly */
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
    const inputs = Array.from(document.querySelectorAll("input"));
    const medInput = inputs.find(el => {
        const p = (el.placeholder || "").toLowerCase();
        return p.includes("napa") || p.includes("medicine") || p.includes("ওষুধ") || p.includes("পণ্য") || p.includes("search medicine");
    }) || inputs.find(el => (el.type === "search") || !(el.placeholder || "").toLowerCase().includes("customer"));

    if (!medInput) return;

    const medWrap = document.createElement("div");
    medWrap.className = "relative w-full";
    medInput.parentNode.insertBefore(medWrap, medInput);
    medWrap.appendChild(medInput);

    const medBox = document.createElement("div");
    medBox.id = "posMedDropdown";
    medBox.className = "hidden absolute left-0 right-0 top-full mt-1 bg-white border border-gray-300 rounded shadow-xl max-h-64 overflow-y-auto z-50 text-black";
    medWrap.appendChild(medBox);

    window.__posCart = window.__posCart || []; var cart = window.__posCart;
    const tbody = document.querySelector("table tbody");

    function renderCartLegacy() { if (typeof window.__origRenderCart === 'function') return window.__origRenderCart();
        if (!tbody) return;
        if (!cart.length) {
            tbody.innerHTML = "<tr><td colspan=\"4\" class=\"text-center py-6 text-gray-500\">কোনো ফলাফল পাওয়া যায়নি</td></tr>";
            return;
        }
        tbody.innerHTML = cart.map((item, idx) => `
            <tr class="border-b">
                <td class="px-4 py-3 font-semibold">${item.name}</td>
                <td class="px-4 py-3">
                    <input type="number" inputmode="numeric" min="1" max="${item.stock}" value="${item.qty}" data-item-id="${item.id}" class="pos-qty-input w-20 text-center border rounded-lg py-1 font-bold">
                </td>
                <td class="px-4 py-3 font-mono">${item.price.toFixed(2)}</td>
                <td class="px-4 py-3 font-mono font-bold">${(item.price * item.qty).toFixed(2)}</td>
            </tr>
        `).join("");
    }

    let timer = null;
    function runMedSearch() {
        const q = medInput.value.trim();
        if (!q) { medBox.classList.add("hidden"); return; }
        fetch("/pos/search-medicine?q=" + encodeURIComponent(q), { headers: { "X-Requested-With": "XMLHttpRequest" } })
            .then(r => r.json())
            .then(items => {
                if (!Array.isArray(items) || !items.length) {
                    medBox.innerHTML = "<div class=\"px-3 py-2 text-sm text-gray-600\">কোনো ওষুধ পাওয়া যায়নি / No medicine found</div>";
                } else {
                    medBox.innerHTML = items.map(it => `
                        <button type="button" class="w-full text-left px-3 py-2.5 hover:bg-blue-50 border-b flex items-center justify-between text-sm pos-med-item"
                                data-id="${it.id}" data-name="${String(it.name).replace(/"/g, "&quot;")}" data-price="${Number(it.price || 0)}">
                            <span><strong>${it.name}</strong> <span class="text-xs text-gray-600">(Stock: ${it.stock ?? 0})</span></span>
                            <span class="font-mono font-bold text-blue-700">৳${Number(it.price || 0).toFixed(2)}</span>
                        </button>
                    `).join("");
                }
                medBox.classList.remove("hidden");
            })
            .catch(() => {
                medBox.innerHTML = "<div class=\"px-3 py-2 text-sm text-red-600\">Search failed</div>";
                medBox.classList.remove("hidden");
            });
    }

    medInput.addEventListener("input", () => { clearTimeout(timer); timer = setTimeout(runMedSearch, 180); });
    medInput.addEventListener("focus", () => { if (medInput.value.trim()) runMedSearch(); });

    medBox.addEventListener("click", function (e) {
        const btn = e.target.closest(".pos-med-item");
        if (!btn) return;
        const name = btn.dataset.name;
        const price = parseFloat(btn.dataset.price) || 0;
        const found = cart.find(c => c.name === name);
        if (found) found.qty += 1;
        else cart.push({ name, price, qty: 1 });
        renderCart();
        medBox.classList.add("hidden");
        medInput.value = "";
    });

    document.addEventListener("input", function (e) {
        if (!e.target.classList.contains("pos-qty")) return;
        const idx = parseInt(e.target.dataset.cartIdx, 10);
        if (cart[idx]) {
            cart[idx].qty = Math.max(1, parseInt(e.target.value, 10) || 1);
            renderCart();
        }
    });

    document.addEventListener("click", function (e) {
        if (!medWrap.contains(e.target)) medBox.classList.add("hidden");
    });
});
</script>


<script id="posPartySearchInit">
document.addEventListener("DOMContentLoaded", function () {
    const inputs = Array.from(document.querySelectorAll("input"));
    const partyInput = inputs.find(el => {
        const p = (el.placeholder || "").toLowerCase();
        const n = (el.name || "").toLowerCase();
        const id = (el.id || "").toLowerCase();
        return p.includes("customer") || p.includes("patient") || p.includes("কাস্টমার") || p.includes("রোগী") || n.includes("customer") || n.includes("patient") || id.includes("customer") || id.includes("patient");
    });

    if (!partyInput) return;

    const partyWrap = document.createElement("div");
    partyWrap.className = "relative w-full";
    partyInput.parentNode.insertBefore(partyWrap, partyInput);
    partyWrap.appendChild(partyInput);

    const partyBox = document.createElement("div");
    partyBox.id = "posPartyDropdown";
    partyBox.className = "hidden absolute left-0 right-0 top-full mt-1 bg-white border border-gray-300 rounded shadow-xl max-h-64 overflow-y-auto z-50 text-black";
    partyWrap.appendChild(partyBox);

    let typeInput = document.querySelector('input[name="party_type"], input[name="customer_type"]');
    let idInput = document.querySelector('input[name="customer_id"], input[name="party_id"]');
    let patientIdInput = document.querySelector('input[name="patient_id"]');

    let timer = null;
    function runPartySearch() {
        const q = partyInput.value.trim();
        if (!q) { partyBox.classList.add("hidden"); return; }
        fetch("/pos/search-party?q=" + encodeURIComponent(q), { headers: { "X-Requested-With": "XMLHttpRequest" } })
            .then(r => r.json())
            .then(items => {
                if (!Array.isArray(items) || !items.length) {
                    partyBox.innerHTML = "<div class=\"px-3 py-2 text-sm text-gray-600\">কোনো কাস্টমার বা রোগী পাওয়া যায়নি / No customer or patient found</div>";
                } else {
                    partyBox.innerHTML = items.map(it => {
                        const isPatient = it.type === "patient";
                        const badge = isPatient ? "রোগী / Patient" : "কাস্টমার / Customer";
                        const badgeCls = isPatient ? "bg-emerald-100 text-emerald-800" : "bg-blue-100 text-blue-800";
                        return `
                            <button type="button" class="w-full text-left px-3 py-2.5 hover:bg-blue-50 border-b flex items-center justify-between text-sm pos-party-item"
                                    data-id="${it.id}" data-type="${it.type}" data-name="${String(it.name || "").replace(/"/g, "&quot;")}" data-phone="${String(it.phone || "").replace(/"/g, "&quot;")}">
                                <div>
                                    <strong>${it.name}</strong>
                                    <span class="text-xs text-gray-600 font-mono ml-1">${it.phone || ""}</span>
                                </div>
                                <span class="text-xs px-2 py-0.5 rounded font-semibold ${badgeCls}">${badge}</span>
                            </button>
                        `;
                    }).join("");
                }
                partyBox.classList.remove("hidden");
            })
            .catch(() => {
                partyBox.innerHTML = "<div class=\"px-3 py-2 text-sm text-red-600\">Search failed</div>";
                partyBox.classList.remove("hidden");
            });
    }

    partyInput.addEventListener("input", () => {
        if (typeInput) typeInput.value = "";
        if (idInput) idInput.value = "";
        if (patientIdInput) patientIdInput.value = "";
        clearTimeout(timer);
        timer = setTimeout(runPartySearch, 180);
    });
    partyInput.addEventListener("focus", () => { if (partyInput.value.trim()) runPartySearch(); });

    partyBox.addEventListener("click", function (e) {
        const btn = e.target.closest(".pos-party-item");
        if (!btn) return;
        const name = btn.dataset.name || "";
        const phone = btn.dataset.phone || "";
        partyInput.value = phone ? `${name} (${phone})` : name;
        if (typeInput) typeInput.value = btn.dataset.type || "";
        if (btn.dataset.type === "patient") {
            if (patientIdInput) patientIdInput.value = btn.dataset.id || "";
            if (idInput) idInput.value = "";
        } else {
            if (idInput) idInput.value = btn.dataset.id || "";
            if (patientIdInput) patientIdInput.value = "";
        }
        partyBox.classList.add("hidden");
    });

    document.addEventListener("click", function (e) {
        if (!partyWrap.contains(e.target)) partyBox.classList.add("hidden");
    });
});
</script>





<script id="posBillingSync">
document.addEventListener("DOMContentLoaded", function () {
    // Remove duplicate extra summary panel if present
    document.querySelectorAll("#posLiveSummaryPanel").forEach(el => el.remove());

    const partyBox = document.getElementById("posPartyDropdown");
    const tbody = document.querySelector("table tbody");
    const discountInput = document.querySelector('input[name="discount"], input[id*="discount"]');
    const paidInput = document.querySelector('input[name="paid_amount"], input[name="paid"], input[id*="paid"]');
    const form = tbody ? tbody.closest("form") : document.querySelector("form");

    window.__posCart = window.__posCart || []; var cart = window.__posCart;
    let selectedParty = { type: "", id: "", name: "", phone: "", prev_due: 0 };

    // Insert compact Previous Due & Memory lines inside the existing billing box (right above due/submit)
    const dueRow = Array.from(document.querySelectorAll("div, p, tr")).find(el =>
        el.children.length <= 2 && (el.textContent || "").includes("বকেয়া")
    );
    let ledgerRow = document.getElementById("posPrevDueInline");
    if (!ledgerRow && dueRow && dueRow.parentNode) {
        ledgerRow = document.createElement("div");
        ledgerRow.id = "posPrevDueInline";
        ledgerRow.className = "mt-2 mb-2 px-3 py-2 rounded bg-gray-50 border border-gray-200 text-xs text-black space-y-1";
        ledgerRow.innerHTML = `
            <div class="flex justify-between"><span>পূর্বের বকেয়া / Prev Due</span><span id="posPrevDueVal" class="font-mono font-semibold">0.00</span></div>
            <div id="posMemoryLine" class="text-gray-700">মেমোরি: হিসাব সম্পূর্ণ সমান (0.00)</div>
        `;
        dueRow.parentNode.insertBefore(ledgerRow, dueRow);
    }

    function dedupeEmptyRows() {
        if (!tbody) return;
        const emptyRows = Array.from(tbody.querySelectorAll("tr")).filter(tr =>
            (tr.textContent || "").includes("কোনো ফলাফল পাওয়া যায়নি")
        );
        if (cart.length > 0) {
            emptyRows.forEach(tr => tr.remove());
        } else if (emptyRows.length > 1) {
            emptyRows.slice(1).forEach(tr => tr.remove());
        }
    }

    function recalc() {
        const subtotal = cart.reduce((s, it) => s + (it.price * it.qty), 0);
        const vat = subtotal * 0.05;
        const discount = parseFloat(discountInput ? discountInput.value : 0) || 0;
        const grandTotal = Math.max(0, subtotal + vat - discount);
        const prevDue = parseFloat(selectedParty.prev_due || 0) || 0;
        const paid = parseFloat(paidInput ? paidInput.value : 0) || 0;
        const netBalance = (grandTotal + prevDue) - paid;

        if (tbody && cart.length > 0) {
            tbody.innerHTML = cart.map((item, idx) => `
                <tr class="border-b">
                    <td class="px-4 py-3 font-semibold">${item.name}</td>
                    <td class="px-4 py-3"><input type="number" inputmode="numeric" min="1" max="${item.stock}" value="${item.qty}" data-item-id="${item.id}" class="pos-qty-input w-20 text-center border rounded-lg py-1 font-bold"></td>
                    <td class="px-4 py-3 font-mono">${item.price.toFixed(2)}</td>
                    <td class="px-4 py-3 font-mono font-bold">${(item.price * item.qty).toFixed(2)}</td>
                </tr>
            `).join("");
        }
        dedupeEmptyRows();

        document.querySelectorAll("div, tr, p").forEach(row => {
            if (row.children.length === 2) {
                const k = row.children[0].textContent.trim();
                const v = row.children[1];
                if (k.includes("সাবটোটাল")) v.textContent = subtotal.toFixed(2);
                else if (k.includes("ভ্যাট")) v.textContent = vat.toFixed(2);
                else if (k === "মোট") v.textContent = grandTotal.toFixed(2);
                else if (k.includes("বকেয়া")) v.textContent = netBalance.toFixed(2);
            }
        });

        const prevEl = document.getElementById("posPrevDueVal");
        if (prevEl) prevEl.textContent = prevDue.toFixed(2);

        const memEl = document.getElementById("posMemoryLine");
        if (memEl) {
            if (netBalance > 0) memEl.textContent = "মেমোরি: বিল শেষে বকেয়া " + netBalance.toFixed(2) + " টাকা";
            else if (netBalance < 0) memEl.textContent = "মেমোরি: অতিরিক্ত জমা / অ্যাডভান্স " + Math.abs(netBalance).toFixed(2) + " টাকা";
            else memEl.textContent = "মেমোরি: হিসাব সম্পূর্ণ সমান (0.00)";
        }
    }

    document.addEventListener("click", function (e) {
        const medBtn = e.target.closest(".pos-med-item");
        if (medBtn) {
            const name = medBtn.dataset.name;
            const price = parseFloat(medBtn.dataset.price) || 0;
            const found = cart.find(c => c.name === name);
            if (found) found.qty += 1;
            else cart.push({ name, price, qty: 1 });
            recalc();
            return;
        }
        const partyBtn = e.target.closest(".pos-party-item");
        if (partyBtn) {
            selectedParty = {
                type: partyBtn.dataset.type || "",
                id: partyBtn.dataset.id || "",
                name: partyBtn.dataset.name || "",
                phone: partyBtn.dataset.phone || "",
                prev_due: parseFloat(partyBtn.dataset.prevDue || 0) || 0,
            };
            if (selectedParty.phone && !partyBtn.dataset.prevDue) {
                fetch("/pos/search-party?q=" + encodeURIComponent(selectedParty.phone))
                    .then(r => r.json())
                    .then(list => {
                        const match = (list || []).find(x => String(x.id) === String(selectedParty.id) && x.type === selectedParty.type);
                        if (match) { selectedParty.prev_due = parseFloat(match.prev_due || 0) || 0; recalc(); }
                    }).catch(() => {});
            }
            recalc();
        }
    });

    if (partyBox) {
        const obs = new MutationObserver(() => {
            const qInput = partyBox.parentNode ? partyBox.parentNode.querySelector("input") : null;
            const q = qInput ? qInput.value.trim() : "";
            if (!q) return;
            fetch("/pos/search-party?q=" + encodeURIComponent(q))
                .then(r => r.json())
                .then(list => {
                    partyBox.querySelectorAll(".pos-party-item").forEach((btn, i) => {
                        if (list[i]) btn.dataset.prevDue = list[i].prev_due ?? 0;
                    });
                }).catch(() => {});
        });
        obs.observe(partyBox, { childList: true });
    }

    document.addEventListener("input", function (e) {
        if (e.target.classList.contains("pos-sync-qty")) {
            const idx = parseInt(e.target.dataset.syncIdx, 10);
            if (cart[idx]) {
                cart[idx].qty = Math.max(1, parseInt(e.target.value, 10) || 1);
                recalc();
            }
        } else if (e.target === discountInput || e.target === paidInput) {
            recalc();
        }
    });

    if (form) {
        form.addEventListener("submit", function () {
            const subtotal = cart.reduce((s, it) => s + (it.price * it.qty), 0);
            const vat = subtotal * 0.05;
            const discount = parseFloat(discountInput ? discountInput.value : 0) || 0;
            const grandTotal = Math.max(0, subtotal + vat - discount);
            const prevDue = parseFloat(selectedParty.prev_due || 0) || 0;
            const paid = parseFloat(paidInput ? paidInput.value : 0) || 0;
            const newBalance = (grandTotal + prevDue) - paid;
            const key = "pos_party_ledger_" + (selectedParty.type || "guest") + "_" + (selectedParty.phone || selectedParty.name || "default");
            try {
                localStorage.setItem(key, JSON.stringify({
                    name: selectedParty.name,
                    phone: selectedParty.phone,
                    balance: newBalance,
                    updated_at: new Date().toISOString()
                }));
            } catch (_) {}
        });
    }

    recalc();
});
</script>

@endsection


<script id="posUnifiedFix">
(function () {
  function parseNum(v) {
    const n = parseFloat(String(v || "").replace(/[^0-9.]/g, ""));
    return Number.isFinite(n) ? n : 0;
  }
  function syncRow(tr) {
    if (!tr) return 0;
    const qtyInput = tr.querySelector('input[type="number"]');
    if (!qtyInput) return 0;
    const cells = Array.from(tr.children);
    if (cells.length < 4) return 0;
    const raw = qtyInput.value.trim();
    const qty = raw === "" ? 0 : Math.max(0, parseNum(raw));
    const price = parseNum(cells[2].textContent);
    const lineTotal = qty * price;
    cells[3].textContent = "৳" + lineTotal.toFixed(2);
    return lineTotal;
  }
  function syncAllTotals() {
    let subtotal = 0;
    document.querySelectorAll("table tbody tr").forEach((tr) => {
      subtotal += syncRow(tr);
    });
    const subEl = document.getElementById("subtotal");
    if (subEl) subEl.innerText = "৳" + subtotal.toFixed(2);
    const discEl = document.getElementById("discount-input");
    const discount = discEl ? Math.min(subtotal, Math.max(0, parseNum(discEl.value))) : 0;
    const vat = (subtotal - discount) * 0.05;
    const grand = Math.max(0, (subtotal - discount) + vat);
    const grandEl = document.getElementById("grand-total");
    if (grandEl) grandEl.innerText = "৳" + grand.toFixed(2);
    if (typeof window.updateTotals === "function") {
      try { window.updateTotals(subtotal, vat, grand); } catch (e) {}
    }
  }
  document.addEventListener("input", function (e) {
    const el = e.target;
    if (!el || !el.matches('input[type="number"]')) return;
    const tr = el.closest("tr");
    if (!tr) return;
    if (Array.isArray(window.__posCart)) {
      const id = el.dataset.itemId;
      const idx = el.dataset.cartIdx !== undefined ? parseInt(el.dataset.cartIdx, 10) : -1;
      const item = (idx >= 0 && window.__posCart[idx]) ? window.__posCart[idx] : window.__posCart.find(x => String(x.id) === String(id));
      if (item) item.qty = el.value.trim() === "" ? 0 : Math.max(0, parseNum(el.value));
    }
    syncAllTotals();
  }, true);
  document.addEventListener("focusout", function (e) {
    const el = e.target;
    if (!el || !el.matches('input[type="number"]')) return;
    if (el.value.trim() === "" || parseNum(el.value) < 1) {
      el.value = "1";
      const tr = el.closest("tr");
      if (tr && Array.isArray(window.__posCart)) {
        const id = el.dataset.itemId;
        const idx = el.dataset.cartIdx !== undefined ? parseInt(el.dataset.cartIdx, 10) : -1;
        const item = (idx >= 0 && window.__posCart[idx]) ? window.__posCart[idx] : window.__posCart.find(x => String(x.id) === String(id));
        if (item) item.qty = 1;
      }
    }
    syncAllTotals();
  }, true);
  document.addEventListener("submit", function (e) {
    const form = e.target;
    if (!form || form.id === "quickCustomerForm") return;
    const rows = Array.from(document.querySelectorAll("table tbody tr")).filter(tr => tr.querySelector('input[type="number"]'));
    if (rows.length > 0 && (!Array.isArray(window.__posCart) || window.__posCart.length === 0)) {
      window.__posCart = rows.map((tr, i) => {
        const qtyInput = tr.querySelector('input[type="number"]');
        const cells = tr.children;
        return {
          id: qtyInput.dataset.itemId || (i + 1),
          name: (cells[0]?.textContent || "").trim(),
          qty: Math.max(1, parseNum(qtyInput.value) || 1),
          price: parseNum(cells[2]?.textContent || "0")
        };
      });
    }
    syncAllTotals();
  }, true);
  const obs = new MutationObserver(() => syncAllTotals());
  obs.observe(document.body, { childList: true, subtree: true });
  window.addEventListener("load", syncAllTotals);
})();
</script>


<style id="posTableAlignFix">
  #posCartTable, table.pos-items-table, table {
    table-layout: fixed;
    width: 100%;
    border-collapse: collapse;
  }
  table th, table td {
    box-sizing: border-box;
    vertical-align: middle;
    padding-top: 10px;
    padding-bottom: 10px;
  }
  table th:nth-child(1), table td:nth-child(1) { width: 38%; text-align: left; }
  table th:nth-child(2), table td:nth-child(2) { width: 20%; text-align: center; }
  table th:nth-child(3), table td:nth-child(3) { width: 21%; text-align: right; font-variant-numeric: tabular-nums; }
  table th:nth-child(4), table td:nth-child(4) { width: 21%; text-align: right; font-variant-numeric: tabular-nums; }
  table td:nth-child(2) input[type="number"] {
    width: 64px;
    margin: 0 auto;
    display: block;
    text-align: center;
  }
</style>

<script id="posTableAlignFix">
(function () {
  function num(v) {
    const n = parseFloat(String(v || "").replace(/[^0-9.]/g, ""));
    return Number.isFinite(n) ? n : 0;
  }
  function alignAndFill() {
    document.querySelectorAll("table").forEach((tbl) => {
      const ths = Array.from(tbl.querySelectorAll("thead th"));
      if (ths.length < 4) return;
      const labels = ths.map((t) => (t.textContent || "").trim().toLowerCase());
      if (!labels.some((x) => x.includes("qty") || x.includes("price") || x.includes("total"))) return;

      tbl.style.tableLayout = "fixed";
      tbl.style.width = "100%";

      tbl.querySelectorAll("tbody tr").forEach((tr) => {
        const qtyInput = tr.querySelector('input[type="number"]');
        if (!qtyInput) return;

        // 4টি কলামের বাইরে extra/orphan text বা td থাকলে ঠিক করা
        const tds = Array.from(tr.children).filter((el) => el.tagName === "TD");
        if (tds.length > 4) {
          for (let i = 4; i < tds.length; i++) tds[i].remove();
        }
        while (tr.querySelectorAll("td").length < 4) {
          const td = document.createElement("td");
          tr.appendChild(td);
        }

        const c = Array.from(tr.children).filter((el) => el.tagName === "TD");
        const qty = qtyInput.value.trim() === "" ? 0 : Math.max(0, num(qtyInput.value));

        // দাম কোথায় আছে তা খুঁজে বের করা (c[2] বা c[1]-এর পরের সংখ্যা)
        let price = num(c[2].textContent);
        if (price === 0 && c[3] && num(c[3].textContent) > 0 && !c[3].textContent.includes("৳")) {
          price = num(c[3].textContent);
        }
        if (price === 0) {
          const m = (tr.textContent || "").match(/৳s*([0-9]+(?:.[0-9]+)?)/);
          if (m) price = num(m[1]);
        }

        const lineTotal = qty * price;
        c[0].style.textAlign = "left";
        c[1].style.textAlign = "center";
        c[2].style.textAlign = "right";
        c[3].style.textAlign = "right";

        c[2].textContent = "৳" + price.toFixed(2);
        c[3].textContent = "৳" + lineTotal.toFixed(2);
      });
    });
  }

  document.addEventListener("input", () => setTimeout(alignAndFill, 0), true);
  document.addEventListener("focusout", () => setTimeout(alignAndFill, 0), true);
  window.addEventListener("load", alignAndFill);
  new MutationObserver(alignAndFill).observe(document.body, { childList: true, subtree: true });
})();
</script>


<script id="posItemIdFix">
(function () {
  function num(v) {
    const n = parseFloat(String(v || "").replace(/[^0-9.]/g, ""));
    return Number.isFinite(n) ? n : 0;
  }

  function extractRowsCart() {
    const rows = Array.from(document.querySelectorAll("table tbody tr"))
      .filter((tr) => tr.querySelector('input[type="number"]'));
    return rows.map((tr, i) => {
      const inp = tr.querySelector('input[type="number"]');
      const cells = Array.from(tr.children).filter((el) => el.tagName === "TD");
      const rawId =
        tr.dataset.id ||
        tr.dataset.medicineId ||
        tr.getAttribute("data-id") ||
        tr.getAttribute("data-medicine-id") ||
        inp?.dataset?.id ||
        inp?.dataset?.itemId ||
        inp?.dataset?.medicineId ||
        inp?.getAttribute("data-id") ||
        inp?.getAttribute("data-medicine-id") ||
        "";
      const idNum = parseInt(String(rawId).replace(/[^0-9]/g, ""), 10);
      const name = (cells[0]?.textContent || "").trim();
      const qty = Math.max(1, num(inp?.value) || 1);
      const price = num(cells[2]?.textContent || "0");
      return {
        id: Number.isFinite(idNum) && idNum > 0 ? idNum : (i + 1),
        medicine_id: Number.isFinite(idNum) && idNum > 0 ? idNum : (i + 1),
        name,
        qty,
        price
      };
    });
  }

  function syncCartIds() {
    const domCart = extractRowsCart();
    if (!domCart.length) return;

    if (Array.isArray(window.__posCart) && window.__posCart.length > 0) {
      window.__posCart = window.__posCart.map((item, i) => {
        const d = domCart[i] || {};
        const resolvedId = item?.id || item?.medicine_id || d.id || (i + 1);
        return Object.assign({}, item, {
          id: resolvedId,
          medicine_id: item?.medicine_id || resolvedId,
          qty: Math.max(1, num(item?.qty ?? d.qty) || 1),
          price: num(item?.price ?? d.price)
        });
      });
    } else {
      window.__posCart = domCart;
    }

    if (Array.isArray(window.cart) && window.cart.length > 0) {
      window.cart = window.cart.map((item, i) => {
        const d = domCart[i] || {};
        const resolvedId = item?.id || item?.medicine_id || d.id || (i + 1);
        return Object.assign({}, item, {
          id: resolvedId,
          medicine_id: item?.medicine_id || resolvedId
        });
      });
    }
  }

  // fetch পেলোডে items[i].id ফাঁকা থাকলে সিঙ্ক করা আইটেম থেকে বসানো
  if (typeof window.fetch === "function" && !window.__posFetchIdPatched) {
    const origFetch = window.fetch.bind(window);
    window.__posFetchIdPatched = true;
    window.fetch = function (url, opts) {
      try {
        syncCartIds();
        if (opts && typeof opts.body === "string" && opts.body.includes('"items"')) {
          const parsed = JSON.parse(opts.body);
          if (parsed && Array.isArray(parsed.items)) {
            const fallback = Array.isArray(window.__posCart) ? window.__posCart : extractRowsCart();
            parsed.items = parsed.items.map((it, idx) => {
              const fb = fallback[idx] || {};
              const idVal = it?.id || it?.medicine_id || fb.id;
              return Object.assign({}, it, {
                id: idVal,
                medicine_id: it?.medicine_id || idVal
              });
            });
            opts = Object.assign({}, opts, { body: JSON.stringify(parsed) });
          }
        }
      } catch (e) {}
      return origFetch(url, opts);
    };
  }

  document.addEventListener("click", function (e) {
    const btn = e.target?.closest("button");
    if (btn && /complete billing/i.test(btn.textContent || "")) {
      syncCartIds();
    }
  }, true);

  document.addEventListener("submit", function (e) {
    const form = e.target;
    if (!form || form.id === "quickCustomerForm") return;
    syncCartIds();
    const cart = Array.isArray(window.__posCart) ? window.__posCart : extractRowsCart();
    if (!cart.length) return;

    // ফর্মে hidden items[i][id] না থাকলে যুক্ত করা
    form.querySelectorAll('input[name^="items["]').forEach((el) => el.remove());
    cart.forEach((it, idx) => {
      const idVal = it.id || it.medicine_id || (idx + 1);
      const fields = {
        id: idVal,
        medicine_id: it.medicine_id || idVal,
        qty: it.qty || 1,
        price: it.price || 0
      };
      Object.entries(fields).forEach(([k, v]) => {
        const inp = document.createElement("input");
        inp.type = "hidden";
        inp.name = "items[" + idx + "][" + k + "]";
        inp.value = String(v);
        form.appendChild(inp);
      });
    });
  }, true);

  window.addEventListener("load", syncCartIds);
  new MutationObserver(syncCartIds).observe(document.body, { childList: true, subtree: true });
})();
</script>
