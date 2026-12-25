@extends("layouts.app")

@section("content")
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-black">কাস্টমার তালিকা / Customers List</h1>
            <p class="text-sm text-gray-800 mt-1">সকল কাস্টমারের তথ্য, যোগাযোগ ও বকেয়া ব্যবস্থাপনা</p>
        </div>
        <button onclick="document.getElementById('addCustomerModal').classList.remove('hidden')"
                class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded">
            + নতুন কাস্টমার / Add Customer
        </button>
    </div>

    @if(session("success"))
        <div class="mb-4 p-3 rounded bg-green-100 border border-green-400 text-green-900 font-semibold">
            {{ session("success") }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 border border-red-400 text-red-900">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('customers.index') }}" class="mb-5 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="নাম, ফোন বা ইমেইল দিয়ে খুঁজুন / Search by name, phone or email..."
               class="border border-gray-500 rounded px-3 py-2 w-96 bg-white text-black">
        <button type="submit" class="bg-black text-white px-5 py-2 rounded font-semibold">খুঁজুন / Search</button>
        @if(request('search'))
            <a href="{{ route('customers.index') }}" class="bg-gray-200 text-black px-4 py-2 rounded font-semibold">রিসেট / Reset</a>
        @endif
    </form>

    <div class="bg-white border border-gray-300 rounded overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">নাম / Name</th>
                    <th class="px-4 py-3">ফোন / Phone</th>
                    <th class="px-4 py-3">ইমেইল / Email</th>
                    <th class="px-4 py-3">ঠিকানা / Address</th>
                    <th class="px-4 py-3">বকেয়া / Opening Due</th>
                    <th class="px-4 py-3 text-right">অ্যাকশন / Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $index => $customer)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono">{{ $customers->firstItem() + $index }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $customer->name }}</td>
                        <td class="px-4 py-3 font-mono">{{ $customer->phone ?? "-" }}</td>
                        <td class="px-4 py-3">{{ $customer->email ?? "-" }}</td>
                        <td class="px-4 py-3">{{ $customer->address ?? "-" }}</td>
                        <td class="px-4 py-3 font-mono">{{ number_format($customer->opening_due ?? 0, 2) }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <button onclick="openEditModal({{ $customer->id }}, @js($customer->name), @js($customer->phone), @js($customer->email), @js($customer->address), {{ $customer->opening_due ?? 0 }})"
                                    class="bg-amber-500 hover:bg-amber-600 text-black font-semibold px-3 py-1 rounded mr-1">
                                এডিট / Edit
                            </button>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline"
                                  onsubmit="return confirm('আপনি কি এই কাস্টমারটি মুছে ফেলতে চান? / Delete this customer?')">
                                @csrf
                                @method("DELETE")
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-3 py-1 rounded">
                                    মুছুন / Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-800 font-semibold">
                            কোনো কাস্টমার পাওয়া যায়নি / No customers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $customers->links() }}
    </div>
</div>

<!-- Add Customer Modal -->
<div id="addCustomerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-lg p-6 border border-gray-300">
        <h2 class="text-xl font-bold mb-4">নতুন কাস্টমার যুক্ত করুন / Add Customer</h2>
        <form action="{{ route('customers.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block mb-1">নাম / Name *</label>
                <input type="text" name="name" required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block mb-1">ফোন / Phone</label>
                <input type="text" name="phone" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block mb-1">ইমেইল / Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block mb-1">ঠিকানা / Address</label>
                <textarea name="address" rows="2" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div>
                <label class="block mb-1">শুরুর বকেয়া / Opening Due</label>
                <input type="number" step="0.01" min="0" name="opening_due" value="0" class="w-full border rounded px-3 py-2">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('addCustomerModal').classList.add('hidden')"
                        class="bg-gray-200 text-black px-4 py-2 rounded font-semibold">বাতিল / Cancel</button>
                <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded font-semibold">সংরক্ষণ / Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Customer Modal -->
<div id="editCustomerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-lg p-6 border border-gray-300">
        <h2 class="text-xl font-bold mb-4">কাস্টমার তথ্য আপডেট করুন / Edit Customer</h2>
        <form id="editCustomerForm" method="POST" class="space-y-3">
            @csrf
            @method("PUT")
            <div>
                <label class="block mb-1">নাম / Name *</label>
                <input type="text" id="edit_name" name="name" required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block mb-1">ফোন / Phone</label>
                <input type="text" id="edit_phone" name="phone" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block mb-1">ইমেইল / Email</label>
                <input type="email" id="edit_email" name="email" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block mb-1">ঠিকানা / Address</label>
                <textarea id="edit_address" name="address" rows="2" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div>
                <label class="block mb-1">শুরুর বকেয়া / Opening Due</label>
                <input type="number" step="0.01" min="0" id="edit_opening_due" name="opening_due" class="w-full border rounded px-3 py-2">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('editCustomerModal').classList.add('hidden')"
                        class="bg-gray-200 text-black px-4 py-2 rounded font-semibold">বাতিল / Cancel</button>
                <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded font-semibold">আপডেট / Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, name, phone, email, address, due) {
    document.getElementById("editCustomerForm").action = "/customers/" + id;
    document.getElementById("edit_name").value = name || "";
    document.getElementById("edit_phone").value = phone || "";
    document.getElementById("edit_email").value = email || "";
    document.getElementById("edit_address").value = address || "";
    document.getElementById("edit_opening_due").value = due || 0;
    document.getElementById("editCustomerModal").classList.remove("hidden");
}
</script>
@endsection
