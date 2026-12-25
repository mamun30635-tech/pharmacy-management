@extends('layouts.app')

@section('title', 'Prescriptions')
@section('page_title', __('messages.prescriptions'))

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl shadow-sm border">
        <h3 class="text-lg font-bold text-gray-800">Prescription History</h3>
        <a href="{{ route('prescriptions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow">+ {{ __('messages.add_new') }}</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">{{ __('messages.customer_patient') }}</th>
                    <th class="px-6 py-4">{{ __('messages.doctor_name') }}</th>
                    <th class="px-6 py-4">{{ __('messages.diagnosis') }}</th>
                    <th class="px-6 py-4">{{ __('messages.follow_up_date') }}</th>
                    <th class="px-6 py-4 text-right">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($prescriptions as $p)
                <tr>
                    <td class="px-6 py-4 font-bold">#{{ $p->id }}</td>
                    <td class="px-6 py-4">{{ $p->customer->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 font-semibold text-blue-600">{{ $p->doctor_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4">{{ $p->diagnosis ?? 'N/A' }}</td>
                    <td class="px-6 py-4">{{ $p->follow_up_date ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('prescriptions.show', $p->id) }}" class="text-blue-600 hover:underline font-bold">View / Print</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-12 text-center text-gray-400 italic">{{ __('messages.no_results') }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $prescriptions->links() }}
        </div>
    </div>
</div>
@endsection
