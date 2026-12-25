@extends('layouts.app')

@section('content')
@php
  $settingsFile = storage_path('app/pharmacy_settings.json');
  $bannerRel = config('pharmacy.dashboard_banner', 'images/dashboard-banner.png');
  if (file_exists($settingsFile)) {
      $decoded = json_decode(file_get_contents($settingsFile), true);
      if (is_array($decoded) && !empty($decoded['dashboard_banner'])) {
          $bannerRel = $decoded['dashboard_banner'];
      }
  }
  $cleanRel = ltrim($bannerRel, '/');
  $fullPath = public_path($cleanRel);
  $ver = file_exists($fullPath) ? filemtime($fullPath) : time();
  $bannerUrl = \Illuminate\Support\Str::startsWith($bannerRel, ['http://', 'https://'])
      ? $bannerRel
      : asset($cleanRel) . '?v=' . $ver;
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
  <div class="rounded-3xl overflow-hidden border border-teal-200/80 bg-[#064e3b] shadow-sm">
    <img
      src="{{ $bannerUrl }}"
      alt="Smart Pharmacy Inventory Management System"
      class="w-full h-[64vh] min-h-[340px] object-cover object-center block"
    >
  </div>
</div>
@endsection
