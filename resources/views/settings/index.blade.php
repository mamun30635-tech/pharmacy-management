@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-6">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
      <h1 class="text-2xl font-extrabold text-slate-900">সিস্টেম সেটিংস</h1>
      <p class="text-xs text-slate-500 mt-0.5">ড্যাশবোর্ডের ব্যানার ছবি যেকোনো সময় এখান থেকেই পরিবর্তন করুন</p>
    </div>
    <a href="{{ url('/dashboard') }}" class="px-3.5 py-2 rounded-xl bg-[#0f766e] hover:bg-[#064e3b] text-white text-xs font-bold transition">
      ড্যাশবোর্ডে ফিরুন
    </a>
  </div>

  @if (session('status'))
    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
      {{ session('status') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
      {{ $errors->first() }}
    </div>
  @endif

  <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 space-y-5">
    <div>
      <div class="text-xs font-bold text-slate-600 mb-2">বর্তমান ড্যাশবোর্ড ছবি</div>
      <div class="rounded-2xl overflow-hidden border border-teal-100 bg-[#064e3b]">
        <img src="{{ $bannerUrl }}" alt="Current Dashboard Banner" class="w-full h-64 object-cover object-center block">
      </div>
      <div class="mt-2 text-[11px] font-mono text-slate-500">
        Path: {{ $settings['dashboard_banner'] ?? 'images/dashboard-banner.png' }}
      </div>
    </div>

    <form method="POST" action="{{ route('settings.banner.update') }}" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">নতুন ছবি নির্বাচন করুন (PNG / JPG / WEBP, সর্বোচ্চ ৫ MB)</label>
        <input type="file" name="banner" accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp" required
               class="block w-full text-sm text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-800 hover:file:bg-teal-100 border border-slate-300 rounded-xl p-2">
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0f766e] hover:bg-[#064e3b] text-white text-sm font-bold transition cursor-pointer">
          ছবি সেভ করুন
        </button>
      </div>
    </form>

    <form method="POST" action="{{ route('settings.banner.reset') }}" class="pt-3 border-t border-slate-100">
      @csrf
      <button type="submit" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition cursor-pointer">
        ডিফল্ট ফার্মেসি ব্যানারে রিসেট করুন
      </button>
    </form>
  </div>
</div>
@endsection
