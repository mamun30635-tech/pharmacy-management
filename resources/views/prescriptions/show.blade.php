@extends('layouts.app')

@section('title', 'Prescription Details')
@section('page_title', 'Prescription Details')

@section('content')
<div class="bg-white p-8 rounded-2xl shadow-sm border max-w-3xl mx-auto space-y-6">
    <div class="flex justify-between items-center border-b pb-4">
        <div>
            <h3 class="text-xl font-bold text-blue-600">PharmaPro Prescription</h3>
            <p class="text-xs text-gray-500">Date: {{ $prescription->created_at->format('d M, Y') }}</p>
        </div>
        <div class="text-right">
            <h4 class="font-bold text-gray-800">Dr. {{ $prescription->doctor_name ?? 'N/A' }}</h4>
            <p class="text-xs text-gray-500">Registered Physician</p>
        </div>
    </div>

    <div class="bg-blue-50 p-4 rounded-xl flex justify-between">
        <div>
            <span class="text-xs font-bold text-gray-500 uppercase block">Patient Name</span>
            <span class="font-bold text-gray-800 text-lg">{{ $prescription->customer->name ?? 'N/A' }}</span>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-500 uppercase block">Phone</span>
            <span class="font-semibold text-gray-700">{{ $prescription->customer->phone ?? 'N/A' }}</span>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-500 uppercase block">Follow Up</span>
            <span class="font-semibold text-gray-700">{{ $prescription->follow_up_date ?? 'N/A' }}</span>
        </div>
    </div>

    @if($prescription->diagnosis)
    <div>
        <span class="text-xs font-bold text-gray-400 uppercase block mb-1">Diagnosis / Symptoms</span>
        <p class="p-3 bg-gray-50 rounded-xl text-gray-700">{{ $prescription->diagnosis }}</p>
    </div>
    @endif

    <div>
        <h4 class="font-bold text-gray-800 mb-3">Rx (Prescribed Medicines)</h4>
        <table class="w-full text-left border rounded-xl overflow-hidden">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-3 text-xs uppercase text-gray-500">Medicine</th>
                    <th class="p-3 text-xs uppercase text-gray-500">Dosage</th>
                    <th class="p-3 text-xs uppercase text-gray-500">Instruction</th>
                    <th class="p-3 text-xs uppercase text-gray-500">Duration</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($prescription->items as $item)
                <tr>
                    <td class="p-3 font-bold text-gray-800">{{ $item->medicine->name ?? '' }} ({{ $item->medicine->strength ?? '' }})</td>
                    <td class="p-3 font-semibold text-blue-600">{{ $item->dosage ?? '-' }}</td>
                    <td class="p-3 text-gray-600">{{ $item->instruction ?? '-' }}</td>
                    <td class="p-3 text-gray-600">{{ $item->days ? $item->days . ' days' : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($prescription->advice)
    <div>
        <span class="text-xs font-bold text-gray-400 uppercase block mb-1">Advice</span>
        <p class="p-3 bg-gray-50 rounded-xl text-gray-700">{{ $prescription->advice }}</p>
    </div>
    @endif

    <div class="flex justify-between pt-6 border-t">
        <a href="{{ route('prescriptions.index') }}" class="px-5 py-2.5 rounded-xl border text-gray-600 font-bold">Back</a>
        <button onclick="window.print()" class="px-6 py-2.5 rounded-xl bg-blue-600 text-white font-bold shadow">Print Prescription</button>
    </div>
</div>
@endsection
