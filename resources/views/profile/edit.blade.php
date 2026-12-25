<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>প্রোফাইল ও পাসওয়ার্ড — PharmaPro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
  <div class="max-w-2xl mx-auto p-4 sm:p-6">
    <div class="flex items-center justify-between mb-5">
      <div>
        <h1 class="text-xl font-extrabold">অ্যাকাউন্ট সেটিংস</h1>
        <p class="text-xs text-slate-500">রোল: {{ $user->role ?? 'user' }}</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ url('/dashboard') }}" class="px-3 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-bold">ড্যাশবোর্ড</a>
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold">লগআউট</button>
        </form>
      </div>
    </div>

    @if (session('status'))
      <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-semibold">
        {{ session('status') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200 space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">নাম</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">ইউজারনেম</label>
        <input type="text" name="username" value="{{ old('username', $user->username) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">ইমেইল</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
      </div>

      <hr class="my-2 border-slate-200">
      <p class="text-xs font-bold text-slate-500">পাসওয়ার্ড পরিবর্তন করতে চাইলে নিচের ঘরগুলো পূরণ করুন</p>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">বর্তমান পাসওয়ার্ড</label>
        <input type="password" name="current_password"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">নতুন পাসওয়ার্ড</label>
          <input type="password" name="password"
                 class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">নতুন পাসওয়ার্ড নিশ্চিত করুন</label>
          <input type="password" name="password_confirmation"
                 class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
      </div>

      <button type="submit" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 py-2.5 text-sm font-bold text-white">
        পরিবর্তন সংরক্ষণ করুন
      </button>
    </form>
  </div>
</body>
</html>
