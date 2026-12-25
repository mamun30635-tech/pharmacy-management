@extends('layouts.app')

@section('title', __('messages.prescriptions'))
@section('page_title', __('messages.prescriptions'))

@section('content')
<div class="bg-white p-12 rounded-3xl shadow-sm border border-gray-100 text-center">
    <div class="text-6xl mb-6">📝</div>
    <h2 class="text-3xl font-black text-gray-800 mb-4">{{ __('messages.prescriptions') }}</h2>
    <p class="text-gray-500 text-lg">This module is under development. Coming soon!</p>
</div>
@endsection
