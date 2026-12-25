@extends("layouts.app")

@section("content")
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-black">রোগীর তালিকা / Patients List</h1>
            <p class="text-sm text-gray-800 mt-1">সকল নিবন্ধিত রোগীর আইডি, বয়স, ব্লাড গ্রুপ ও যোগাযোগের তথ্য</p>
        </div>
        <button onclick="document.getElementById('addPatientModal').classList.remove('hidden')"
                class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded">
            + নতুন রোগী / Add Patient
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

    <form method="GET" action="{{ route('patients.index') }}" class="mb-5 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="রোগীর আইডি, নাম বা ফোন দিয়ে খুঁজুন / Search by ID, name or phone..."
               class="border border-gray-500 rounded px-3 py-2 w-96 bg-white text-black">
        <button type="submit" class="bg-black text-white px-5 py-2 rounded font-semibold">খুঁজুন / Search</button>
        @if(request('search'))
            <a href="{{ route('patients.index') }}" class="bg-gray-200 text-black px-4 py-2 rounded font-semibold">রিসেট / Reset</a>
        @endif
    </form>

    <div class="bg-white border border-gray-300 rounded overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-4 py-3">রোগীর আইডি / ID</th>
                    <th class="px-4 py-3">নাম / Name</th>
                    <th class="px-4 py-3">ফোন / Phone</th>
                    <th class="px-4 py-3">বয়স / Age</th>
                    <th class="px-4 py-3">লিঙ্গ / Gender</th>
                    <th class="px-4 py-3">ব্লাড গ্রুপ / Blood</th>
                    <th class="px-4 py-3 text-right">অ্যাকশন / Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono font-bold text-black">{{ $patient->patient_id ?? ("PT-" . $patient->id) }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $patient->name }}</td>
                        <td class="px-4 py-3 font-mono">{{ $patient->phone ?? "-" }}</td>
                        <td class="px-4 py-3 font-mono">{{ $patient->age ?? "-" }}</td>
                        <td class="px-4 py-3 capitalize">{{ $patient->gender ?? "-" }}</td>
                        <td class="px-4 py-3 font-mono font-bold text-red-700">{{ $patient->blood_group ?? "-" }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <button onclick="openEditPatientModal({{ $patient->id }}, @js($patient->name), @js($patient->phone), @js($patient->age), @js($patient->gender), @js($patient->blood_group), @js($patient->address), @js($patient->notes))"
                                    class="bg-amber-500 hover:bg-amber-600 text-black font-semibold px-3 py-1 rounded mr-1">
                                এডিট / Edit
                            </button>
                            <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="inline"
                                  onsubmit="return confirm('আপনি কি এই রোগীর তথ্য মুছে ফেলতে চান? / Delete this patient?')">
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
                            কোনো রোগী পাওয়া যায়নি / No patients found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $patients->links() }}
    </div>
</div>

<!-- Add Patient Modal -->
<div id="addPatientModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-lg p-6 border border-gray-300">
        <h2 class="text-xl font-bold mb-4">নতুন রোগী নিবন্ধন / Add Patient</h2>
        <form action="{{ route('patients.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block mb-1">নাম / Name *</label>
                <input type="text" name="name" required class="w-full border rounded px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block mb-1">ফোন / Phone</label>
                    <input type="text" name="phone" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1">বয়স / Age</label>
                    <input type="number" min="0" max="150" name="age" class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block mb-1">লিঙ্গ / Gender</label>
                    <select name="gender" class="w-full border rounded px-3 py-2">
                        <option value="">নির্বাচন করুন / Select</option>
                        <option value="male">পুরুষ / Male</option>
                        <option value="female">মহিলা / Female</option>
                        <option value="other">অন্যান্য / Other</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1">ব্লাড গ্রুপ / Blood Group</label>
                    <input type="text" name="blood_group" placeholder="e.g. A+, O+" class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block mb-1">ঠিকানা / Address</label>
                <textarea name="address" rows="2" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div>
                <label class="block mb-1">নোটস / Notes</label>
                <textarea name="notes" rows="2" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('addPatientModal').classList.add('hidden')"
                        class="bg-gray-200 text-black px-4 py-2 rounded font-semibold">বাতিল / Cancel</button>
                <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded font-semibold">সংরক্ষণ / Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Patient Modal -->
<div id="editPatientModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-lg p-6 border border-gray-300">
        <h2 class="text-xl font-bold mb-4">রোগীর তথ্য আপডেট / Edit Patient</h2>
        <form id="editPatientForm" method="POST" class="space-y-3">
            @csrf
            @method("PUT")
            <div>
                <label class="block mb-1">নাম / Name *</label>
                <input type="text" id="p_edit_name" name="name" required class="w-full border rounded px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block mb-1">ফোন / Phone</label>
                    <input type="text" id="p_edit_phone" name="phone" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1">বয়স / Age</label>
                    <input type="number" min="0" max="150" id="p_edit_age" name="age" class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block mb-1">লিঙ্গ / Gender</label>
                    <select id="p_edit_gender" name="gender" class="w-full border rounded px-3 py-2">
                        <option value="">নির্বাচন করুন / Select</option>
                        <option value="male">পুরুষ / Male</option>
                        <option value="female">মহিলা / Female</option>
                        <option value="other">অন্যান্য / Other</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1">ব্লাড গ্রুপ / Blood Group</label>
                    <input type="text" id="p_edit_blood" name="blood_group" class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block mb-1">ঠিকানা / Address</label>
                <textarea id="p_edit_address" name="address" rows="2" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div>
                <label class="block mb-1">নোটস / Notes</label>
                <textarea id="p_edit_notes" name="notes" rows="2" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('editPatientModal').classList.add('hidden')"
                        class="bg-gray-200 text-black px-4 py-2 rounded font-semibold">বাতিল / Cancel</button>
                <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded font-semibold">আপডেট / Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditPatientModal(id, name, phone, age, gender, blood, address, notes) {
    document.getElementById("editPatientForm").action = "/patients/" + id;
    document.getElementById("p_edit_name").value = name || "";
    document.getElementById("p_edit_phone").value = phone || "";
    document.getElementById("p_edit_age").value = age || "";
    document.getElementById("p_edit_gender").value = gender || "";
    document.getElementById("p_edit_blood").value = blood || "";
    document.getElementById("p_edit_address").value = address || "";
    document.getElementById("p_edit_notes").value = notes || "";
    document.getElementById("editPatientModal").classList.remove("hidden");
}
</script>
@endsection
