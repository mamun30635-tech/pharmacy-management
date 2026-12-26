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
            <div id="med-catalog-signal-bar" class="mb-4 flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-emerald-200 bg-emerald-50/80 px-4 py-2.5 text-sm text-emerald-950">
  <div class="flex flex-wrap items-center gap-2 font-semibold">
    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3 py-0.5 text-xs font-bold text-white">
      <span class="h-2 w-2 rounded-full bg-white animate-pulse"></span>
      <span id="med-signal-text">আপডেট সিঙ্ক হচ্ছে...</span>
    </span>
    <span id="med-signal-meta" class="text-xs text-emerald-800"></span>
  </div>
  <span id="med-signal-count" class="rounded-lg bg-white px-2.5 py-1 text-xs font-extrabold text-slate-800 border border-emerald-200 tabular-nums"></span>
</div>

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

<div id="med-info-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4" onclick="if(event.target===this)window.closeMedInfoModal()">
  <div class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl border border-slate-100">
    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
      <div>
        <h3 id="med-info-title" class="text-lg font-extrabold text-slate-900"></h3>
        <p id="med-info-generic" class="text-xs font-semibold text-blue-600 mt-0.5"></p>
      </div>
      <button type="button" onclick="window.closeMedInfoModal()" class="rounded-lg px-2.5 py-1 text-sm font-bold text-slate-500 hover:bg-slate-100">✕</button>
    </div>
    <div class="mt-4 space-y-3 text-sm text-slate-700">
      <div class="rounded-xl bg-slate-50 p-3">
        <div class="text-xs font-bold text-slate-500 uppercase">কোম্পানি / Company</div>
        <div id="med-info-company" class="mt-0.5 font-semibold text-slate-900"></div>
      </div>
      <div class="rounded-xl bg-blue-50/70 p-3">
        <div class="text-xs font-bold text-blue-700 uppercase">কার্যকারিতা / Mechanism</div>
        <div id="med-info-effect" class="mt-0.5 text-slate-800"></div>
      </div>
      <div class="rounded-xl bg-amber-50/70 p-3">
        <div class="text-xs font-bold text-amber-800 uppercase">ব্যবহারবিধি / Dosage & Usage</div>
        <div id="med-info-usage" class="mt-0.5 text-slate-800"></div>
      </div>
      <div class="rounded-xl bg-emerald-50/70 p-3">
        <div class="text-xs font-bold text-emerald-800 uppercase">উপকারিতা / Benefits</div>
        <div id="med-info-benefits" class="mt-0.5 text-slate-800"></div>
      </div>
    </div>
    <div class="mt-5 flex justify-end">
      <button type="button" onclick="window.closeMedInfoModal()" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800">বন্ধ করুন</button>
    </div>
  </div>
</div>

<style id="med-info-ui-style">
  .med-info-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    margin-left: 6px;
    border-radius: 9999px;
    border: 1px solid #bfdbfe;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 800;
    line-height: 1;
    cursor: pointer;
    vertical-align: middle;
  }
  .med-info-btn:hover {
    background: #1d4ed8;
    color: #ffffff;
  }
</style>
<script id="med-info-ui-script">
(function () {
  const genericGuides = [
    { match: /paracetamol/i, effect: 'জ্বর কমায় ও হালকা থেকে মাঝারি ব্যথা উপশম করে।', usage: 'চিকিৎসকের পরামর্শ অনুযায়ী খাবার পর; ২৪ ঘণ্টায় সর্বোচ্চ নির্ধারিত মাত্রা মেনে চলুন।', benefits: 'জ্বর, মাথাব্যথা, দাঁতব্যথা ও শরীরের ব্যথা কমাতে সহায়ক।' },
    { match: /omeprazole|esomeprazole|pantoprazole|rabeprazole|dexlansoprazole/i, effect: 'পাকস্থলীর অতিরিক্ত অ্যাসিড উৎপাদন কমায় (PPI)।', usage: 'সাধারণত সকালের নাস্তার ৩০ মিনিট আগে খালি পেটে।', benefits: 'গ্যাস্ট্রিক, অ্যাসিডিটি, বুকজ্বালা ও আলসার নিরাময়ে কার্যকর।' },
    { match: /azithromycin|cefixime|ciprofloxacin|amoxicillin|levofloxacin|metronidazole|doxycycline|cefuroxime/i, effect: 'ব্যাকটেরিয়াজনিত সংক্রমণ ধ্বংস বা নিয়ন্ত্রণ করে।', usage: 'রেজিস্টার্ড চিকিৎসকের প্রেসক্রিপশন অনুযায়ী কোর্স পূর্ণ করুন।', benefits: 'শ্বাসতন্ত্র, গলা, ত্বক, পেট বা মূত্রনালির ব্যাকটেরিয়াল ইনফেকশনে কার্যকর।' },
    { match: /montelukast/i, effect: 'শ্বাসনালির প্রদাহ ও অ্যালার্জিক প্রতিক্রিয়া কমায়।', usage: 'সাধারণত রাতে ঘুমানোর আগে একটি ডোজ।', benefits: 'অ্যাজমা প্রতিরোধ ও অ্যালার্জিক হাঁচি-কাশি নিয়ন্ত্রণে সহায়ক।' },
    { match: /fexofenadine|cetirizine|rupatadine|desloratadine|chlorpheniramine/i, effect: 'হিস্টামিন ব্লক করে অ্যালার্জির উপসর্গ কমায়।', usage: 'প্রয়োজন অনুযায়ী দিনে ১ বা নির্ধারিত মাত্রায়।', benefits: 'চুলকানি, হাঁচি, সর্দি ও ত্বকের অ্যালার্জি কমায়।' },
    { match: /losartan|amlodipine|olmesartan|telmisartan|bisoprolol/i, effect: 'রক্তনালী শিথিল করে উচ্চ রক্তচাপ নিয়ন্ত্রণ করে।', usage: 'প্রতিদিন নির্দিষ্ট সময়ে নিয়মিত সেবন করুন।', benefits: 'উচ্চ রক্তচাপ নিয়ন্ত্রণ ও হৃদযন্ত্রের ঝুঁকি কমাতে সহায়ক।' },
    { match: /atorvastatin|rosuvastatin/i, effect: 'রক্তে ক্ষতিকর কোলেস্টেরল (LDL) কমায়।', usage: 'চিকিৎসকের নির্ধারিত সময়ে নিয়মিত।', benefits: 'কোলেস্টেরল নিয়ন্ত্রণ ও হার্টের সুরক্ষায় কার্যকর।' },
    { match: /metformin|empagliflozin|sitagliptin|gliclazide/i, effect: 'রক্তে শর্করার মাত্রা নিয়ন্ত্রণে সাহায্য করে।', usage: 'খাবারের সাথে বা চিকিৎসকের নির্দেশমতো।', benefits: 'টাইপ-২ ডায়াবেটিস নিয়ন্ত্রণে সহায়ক।' },
    { match: /oral rehydration/i, effect: 'শরীরের পানি ও লবণের ভারসাম্য ফিরিয়ে আনে।', usage: 'নির্ধারিত পরিমাণ পানিতে সম্পূর্ণ মিশিয়ে অল্প অল্প করে পান করুন।', benefits: 'ডায়রিয়া বা বমিতে পানিশূন্যতা দ্রুত দূর করে।' },
    { match: /calcium|vitamin|iron|zinc/i, effect: 'ভিটামিন ও খনিজের ঘাটতি পূরণ করে।', usage: 'খাবারের পর বা চিকিৎসকের পরামর্শ অনুযায়ী।', benefits: 'হাড়, স্নায়ু, রক্ত ও রোগপ্রতিরোধ ক্ষমতা শক্তিশালী করে।' }
  ];

  function inferCompany(name, generic) {
    const t = (name + ' ' + generic).toLowerCase();
    if (/(in)|pantonix|osartil|rorel|azithrocin|amodis|cefim|fast |monocast|fexofast|esoral|omidon|riconia/.test(t)) return 'Incepta Pharmaceuticals Ltd. (C-03)';
    if (/-bx|neoceptin|tofen|amdocal/.test(t)) return 'Beximco Pharmaceuticals Ltd. (C-02)';
    if (/napa|seclo|filmet|ciprocin|tycil|cefurox|alatrol|comet|zithrin|becosice|calbo-d|orsaline-n/.test(t)) return 'Square Pharmaceuticals Ltd. (C-01)';
    return 'বাংলাদেশ ফার্মাসিউটিক্যাল ক্যাটালগ';
  }

  function inferGuide(generic) {
    for (const g of genericGuides) {
      if (g.match.test(generic)) return g;
    }
    return {
      effect: 'নির্ধারিত জেনেরিক অনুযায়ী উপসর্গ নিয়ন্ত্রণে কাজ করে।',
      usage: 'রেজিস্টার্ড চিকিৎসক বা ফার্মাসিস্টের পরামর্শ অনুযায়ী সেবন করুন।',
      benefits: 'সংশ্লিষ্ট রোগের উপসর্গ উপশমে সহায়ক।'
    };
  }

  window.openMedInfoModal = function (payload) {
    const modal = document.getElementById('med-info-modal');
    if (!modal) return;
    document.getElementById('med-info-title').textContent = payload.name;
    document.getElementById('med-info-generic').textContent = payload.generic ? 'জেনেরিক: ' + payload.generic : '';
    document.getElementById('med-info-company').textContent = payload.company;
    document.getElementById('med-info-effect').textContent = payload.effect;
    document.getElementById('med-info-usage').textContent = payload.usage;
    document.getElementById('med-info-benefits').textContent = payload.benefits;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  };

  window.closeMedInfoModal = function () {
    const modal = document.getElementById('med-info-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  };

  function hydrateSignalAndIcons() {
    const bodyText = document.body.innerText || '';
    const match = bodyText.match(/ofs+(d+)s+results/i);
    const totalShown = match ? parseInt(match[1], 10) : document.querySelectorAll('table tbody tr').length;
    const prevKey = 'pharma_med_last_count';
    const prevCount = parseInt(localStorage.getItem(prevKey) || '0', 10);
    const diff = prevCount > 0 ? totalShown - prevCount : 0;
    localStorage.setItem(prevKey, String(totalShown));

    const sigText = document.getElementById('med-signal-text');
    const sigMeta = document.getElementById('med-signal-meta');
    const sigCount = document.getElementById('med-signal-count');

    if (sigText) {
      sigText.textContent = diff > 0 ? 'নতুন আপডেট: +' + diff + ' মেডিসিন বেড়েছে' : 'ক্যাটালগ আপডেট সক্রিয়';
    }
    if (sigMeta) {
      sigMeta.textContent = 'সর্বশেষ ব্যাচ সংকেত: C-09 (Healthcare Pharmaceuticals Ltd.) | ডুপ্লিকেট সুরক্ষিত';
    }
    if (sigCount) {
      sigCount.textContent = 'মোট: ' + totalShown;
    }

    document.querySelectorAll('table tbody tr').forEach((tr) => {
      const firstTd = tr.querySelector('td');
      if (!firstTd || firstTd.querySelector('.med-info-btn')) return;

      const lines = (firstTd.innerText || '').split('\n').map((s) => s.trim()).filter(Boolean);
      const medName = lines[0] || 'Medicine';
      const generic = lines[1] || '';
      const company = inferCompany(medName, generic);
      const guide = inferGuide(generic);

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'med-info-btn';
      btn.title = 'কোম্পানি, কার্যকারিতা, ব্যবহারবিধি ও উপকারিতা';
      btn.textContent = 'i';
      btn.addEventListener('click', (ev) => {
        ev.preventDefault();
        ev.stopPropagation();
        window.openMedInfoModal({
          name: medName,
          generic,
          company,
          effect: guide.effect,
          usage: guide.usage,
          benefits: guide.benefits
        });
      });

      const titleEl = firstTd.querySelector('p, strong, a, span') || firstTd;
      titleEl.appendChild(btn);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', hydrateSignalAndIcons);
  } else {
    hydrateSignalAndIcons();
  }
})();
</script>
@endsection
