@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
  <div class="rounded-3xl overflow-hidden border border-teal-200/70 bg-slate-50 shadow-sm">
    <img
      src="{{ asset('images/dashboard-hero.svg') }}"
      alt="PharmaPro Dashboard"
      class="w-full h-[62vh] min-h-[340px] object-cover object-center block"
    >
  </div>
</div>
@endsection
