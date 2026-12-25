<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'bn' ? 'ltr' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    
    <title>@yield('title') - {{ config('app.name', 'Pharmacy Management') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
            background-color: #f3f4f6;
            min-width: 1200px;
            font-size: 16px;
            color: #111827;
        }
        /* High Contrast & Large Text for Pharmacy Environment */
        .btn-primary {
            background-color: #1d4ed8;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .text-pharmacy-dark { color: #111827; }

        /* Fixed Desktop View Scaling */
        .container-fluid {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
        }

        /* Typography Scale */
        h1, h2, h3, h4 { color: #000; font-weight: 700; }
        table th { font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em; }
        table td { font-size: 16px; }
    </style>
    <!-- Fixed Desktop View Scaling -->
    <meta name="viewport" content="width=1280, user-scalable=yes">
    <!-- Google Fonts: Noto Sans Bengali, Roboto, Roboto Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Roboto+Mono:wght@400;500;600;700&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --font-sans: "Roboto", "Noto Sans Bengali", sans-serif;
            --font-bn: "Noto Sans Bengali", "Roboto", sans-serif;
            --font-mono: "Roboto Mono", monospace;
            --text-strong: #000000;
            --text-main: #111827;
        }
        html, body {
            min-width: 1200px;
            font-family: var(--font-sans) !important;
            color: var(--text-main) !important;
            font-size: 16px;
            line-height: 1.5;
            background-color: #f9fafb;
            -webkit-font-smoothing: antialiased;
        }
        :lang(bn), .font-bn, [lang="bn"] { font-family: var(--font-bn) !important; }
        code, pre, .font-mono, .invoice-no, .code-text {
            font-family: var(--font-mono) !important;
            font-weight: 600;
            color: #000000 !important;
        }
        h1, h2, h3, h4, h5, h6 { color: var(--text-strong) !important; font-weight: 700 !important; }
        .text-gray-400, .text-gray-500, .text-gray-600, .text-muted { color: var(--text-main) !important; }
        table th { font-size: 14px !important; font-weight: 700 !important; color: var(--text-strong) !important; text-transform: uppercase; letter-spacing: 0.03em; }
        table td { font-size: 16px !important; font-weight: 500 !important; color: var(--text-main) !important; }
        label, .form-label { font-size: 15px !important; font-weight: 700 !important; color: var(--text-strong) !important; }
        input, select, textarea, .form-control { font-size: 16px !important; font-weight: 500 !important; color: var(--text-strong) !important; border-color: #6b7280 !important; }
        nav a, .btn, button { font-weight: 600 !important; }
        .container-fluid, .max-w-7xl { min-width: 1200px !important; max-width: 1280px !important; margin: 0 auto !important; }
    </style>
</head>
<body class="antialiased overflow-x-hidden w-full">
    <div class="min-h-screen flex flex-col">
        <!-- Top Navigation Bar -->
        <header class="w-full max-w-full overflow-x-hidden bg-gradient-to-r from-[#064e3b] via-[#0f766e] to-[#0d9488] text-white shadow-sm sticky top-0 z-50">
            <!-- Upper Header: Logo, Language & User -->
            <div class="border-b">
                <div class="flex justify-between items-center h-16 px-4 md:px-8">
                    <div class="flex items-center">
                        <h1 class="text-xl md:text-2xl font-bold tracking-wider text-blue-600">PHARMA <span class="text-slate-800">PRO</span></h1>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Language Switcher -->
                        <div class="flex bg-gray-100 rounded-lg p-1 text-xs md:text-sm">
                            <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded {{ app()->getLocale() == 'en' ? 'bg-white shadow-sm font-bold text-blue-600' : 'text-gray-500' }}">EN</a>
                            <a href="{{ route('lang.switch', 'bn') }}" class="px-3 py-1 rounded {{ app()->getLocale() == 'bn' ? 'bg-white shadow-sm font-bold text-blue-600' : 'text-gray-500' }}">বাংলা</a>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="text-gray-700 font-medium text-sm md:text-base border-l pl-4">
                            {{ auth()->user()->name ?? 'Admin User' }}
    <a href="{{ route('profile.edit') }}" class="px-3 py-1 rounded-lg bg-black/20 hover:bg-white/25 text-white text-xs font-bold border border-white/25 transition">প্রোফাইল</a>
    <a href="{{ route('settings.index') }}" class="px-3 py-1 rounded-lg bg-black/20 hover:bg-white/25 text-white text-xs font-bold border border-white/25 transition mr-1">সেটিংস</a>
    <form method="POST" action="{{ route('logout') }}" class="inline-flex items-center">
      @csrf
      <button type="submit" class="px-3 py-1 rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-extrabold shadow-sm transition cursor-pointer">
        লগআউট
      </button>
    </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lower Header: Horizontal Scrollable Menu -->
            <nav class="bg-[#0b2e33] text-teal-50 overflow-x-auto border-b border-emerald-500/25 shadow-sm">
                <div class="flex items-center h-12 px-4 md:px-8 space-x-6 md:space-x-8 whitespace-nowrap">
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold hover:text-blue-300 transition {{ request()->routeIs('dashboard') ? 'text-blue-400 border-b-2 border-blue-400' : '' }}">
                        {{ __('messages.dashboard') }}
                    </a>
                    <a href="{{ route('categories.index') }}" class="text-sm font-semibold hover:text-blue-300 transition {{ request()->routeIs('categories.*') ? 'text-blue-400 border-b-2 border-blue-400' : '' }}">
                        {{ __('messages.categories') }}
                    </a>
                    <a href="{{ route('medicines.index') }}" class="text-sm font-semibold hover:text-blue-300 transition {{ request()->routeIs('medicines.*') ? 'text-blue-400 border-b-2 border-blue-400' : '' }}">
                        {{ __('messages.medicines') }}
                    </a>
                    <a href="{{ route('sales.pos') }}" class="text-sm font-semibold hover:text-blue-300 transition {{ request()->routeIs('sales.pos') ? 'text-blue-400 border-b-2 border-blue-400' : '' }}">
                        {{ __('messages.sales_pos') }}
                    </a>
                    <a href="{{ route('prescriptions.index') }}" class="text-sm font-semibold hover:text-blue-300 transition {{ request()->routeIs('prescriptions.*') ? 'text-blue-400 border-b-2 border-blue-400' : '' }}">
                        {{ __('messages.prescriptions') }}
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="text-sm font-semibold hover:text-blue-300 transition {{ request()->routeIs('suppliers.*') ? 'text-blue-400 border-b-2 border-blue-400' : '' }}">
                        {{ __('messages.suppliers') }}
                    </a>
        <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'text-blue-400 font-bold border-b-2 border-blue-400' : 'text-white hover:text-blue-300' }} px-2 py-1 text-sm">
            {{ app()->getLocale() == 'bn' ? 'কাস্টমার' : 'Customers' }}
        </a>
        <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'text-blue-400 font-bold border-b-2 border-blue-400' : 'text-white hover:text-blue-300' }} px-2 py-1 text-sm">
            {{ app()->getLocale() == 'bn' ? 'রোগী' : 'Patients' }}
        </a>
                    <a href="{{ route('reports.index') }}" class="text-sm font-semibold hover:text-blue-300 transition {{ request()->routeIs('reports.*') ? 'text-blue-400 border-b-2 border-blue-400' : '' }}">
                        {{ __('messages.reports') }}
                    </a>
                </div>
            </nav>
        </header>

        <!-- Main Content -->
        <main class="flex-1 w-full p-4 md:p-8">
            <div class="mb-6 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">@yield('page_title')</h2>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="w-full">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t p-4 text-center text-gray-600 text-sm">
            &copy; {{ date('Y') }} PharmaPro Management System. Developed for Excellence.
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
