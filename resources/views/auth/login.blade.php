<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PharmaPro — লগইন</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-100">
    <div class="mb-6 text-center">
      <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-600 text-white font-extrabold text-xl">P</div>
      <h1 class="mt-3 text-2xl font-extrabold text-slate-900">PharmaPro Login</h1>
      <p class="mt-1 text-xs text-slate-500">Super Admin, Admin এবং Staff লগইন প্যানেল</p>
    </div>

    @if ($errors->any())
      <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ url('/login') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">ইমেইল বা ইউজারনেম</label>
        <input type="text" name="login" value="{{ old('login') }}" required autofocus
               placeholder="superadmin বা superadmin@polar-saddlebrown-barracuda-07.hostingersite.com"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">পাসওয়ার্ড</label>
        <input type="password" name="password" required
               placeholder="••••••••••••"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">
      </div>
      <label class="flex items-center gap-2 text-xs text-slate-600">
        <input type="checkbox" name="remember" class="rounded border-slate-300">
        মনে রাখুন
      </label>
      <button type="submit" class="w-full rounded-xl bg-emerald-600 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">
        লগইন করুন
      </button>
    </form>

    <div class="mt-5 rounded-xl bg-slate-50 p-3 text-[11px] text-slate-600 space-y-1">
      <div><strong>Super Admin:</strong> superadmin / SuperAdmin@2026#</div>
      <div><strong>Admin:</strong> admin / Admin@2026#</div>
      <div><strong>Staff:</strong> staff / Staff@2026#</div>
    </div>
  </div>
</body>
</html>
