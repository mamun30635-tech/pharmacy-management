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
  $candidates = [
      public_path($cleanRel),
      base_path($cleanRel),
      base_path('public/' . $cleanRel),
      storage_path('app/banners/' . basename($cleanRel)),
      public_path('images/dashboard-banner.png'),
  ];
  $ver = time();
  foreach ($candidates as $c) {
      if (file_exists($c)) { $ver = filemtime($c); break; }
  }
  $bannerUrl = \Illuminate\Support\Str::startsWith($bannerRel, ['http://', 'https://'])
      ? $bannerRel
      : route('settings.banner.image') . '?v=' . $ver;
@endphp

<div class="w-full px-2 sm:px-4 lg:px-6 py-3 sm:py-5">
  <div class="w-full rounded-2xl sm:rounded-3xl overflow-hidden border border-teal-200/80 bg-[#064e3b] shadow-sm">
    <img
      src="{{ $bannerUrl }}"
      alt="Smart Pharmacy Inventory Management System"
      class="w-full h-auto max-h-[78vh] object-contain mx-auto block bg-white"
    >
  </div>
</div>
@endsection
