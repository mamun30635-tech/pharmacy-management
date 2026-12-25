@extends('layouts.app')

@section('title', 'Create Prescription')
@section('page_title', __('messages.create_prescription'))

@section('content')
<div class="bg-white p-8 rounded-2xl shadow-sm border max-w-4xl mx-auto">
    <form action="{{ route('prescriptions.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">{{ __('messages.patients') }}</label>
                <select name="customer_id" required class="w-full border rounded-xl px-4 py-3 outline-none focus:border-blue-500">
                    <option value="">Select Patient</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->phone }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">{{ __('messages.doctor_name') }}</label>
                <input type="text" name="doctor_name" class="w-full border rounded-xl px-4 py-3 outline-none focus:border-blue-500" placeholder="Dr. ...">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">{{ __('messages.diagnosis') }}</label>
                <textarea name="diagnosis" rows="3" class="w-full border rounded-xl px-4 py-3 outline-none focus:border-blue-500" placeholder="Symptoms / Diagnosis..."></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">{{ __('messages.advice') }}</label>
                <textarea name="advice" rows="3" class="w-full border rounded-xl px-4 py-3 outline-none focus:border-blue-500" placeholder="General advice..."></textarea>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-gray-500 mb-1">{{ __('messages.follow_up_date') }}</label>
            <input type="date" name="follow_up_date" class="w-full md:w-1/2 border rounded-xl px-4 py-3 outline-none focus:border-blue-500">
        </div>

        <hr class="my-6">

        <h4 class="text-lg font-bold text-gray-800">Prescribed Medicines</h4>
        <div id="prescription-items" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 bg-gray-50 rounded-xl items-center">
                <div class="md:col-span-1">
                    <select name="items[0][medicine_id]" required class="w-full border rounded-xl px-3 py-2">
                        <option value="">Select Medicine</option>
                        @foreach($medicines as $med)
                            <option value="{{ $med->id }}">{{ $med->name }} ({{ $med->strength }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <input type="text" name="items[0][dosage]" placeholder="Dosage (e.g. 1+0+1)" class="w-full border rounded-xl px-3 py-2">
                </div>
                <div>
                    <input type="text" name="items[0][instruction]" placeholder="Instruction (After food)" class="w-full border rounded-xl px-3 py-2">
                </div>
                <div>
                    <input type="number" name="items[0][days]" placeholder="Days (e.g. 5)" class="w-full border rounded-xl px-3 py-2">
                </div>
            </div>
        </div>

        <button type="button" onclick="addItemRow()" class="text-sm font-bold text-blue-600 hover:underline">+ Add Another Medicine</button>

        <div class="flex justify-end pt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl shadow-lg">Save Prescription</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let rowIndex = 1;
    function addItemRow() {
        let container = document.getElementById('prescription-items');
        let html = `
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 bg-gray-50 rounded-xl items-center">
                <div class="md:col-span-1">
                    <select name="items[${rowIndex}][medicine_id]" required class="w-full border rounded-xl px-3 py-2">
                        <option value="">Select Medicine</option>
                        @foreach($medicines as $med)
                            <option value="{{ $med->id }}">{{ $med->name }} ({{ $med->strength }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <input type="text" name="items[${rowIndex}][dosage]" placeholder="Dosage (e.g. 1+0+1)" class="w-full border rounded-xl px-3 py-2">
                </div>
                <div>
                    <input type="text" name="items[${rowIndex}][instruction]" placeholder="Instruction (After food)" class="w-full border rounded-xl px-3 py-2">
                </div>
                <div>
                    <input type="number" name="items[${rowIndex}][days]" placeholder="Days (e.g. 5)" class="w-full border rounded-xl px-3 py-2">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        rowIndex++;
    }
</script>
@endpush
@endsection
