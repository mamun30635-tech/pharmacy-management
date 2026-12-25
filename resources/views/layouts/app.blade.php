<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'bn' ? 'ltr' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
        }
        .sidebar-link-active {
            background-color: #1e40af;
            color: white;
        }
        /* High Contrast & Large Text for Pharmacy Environment */
        .btn-primary {
            background-color: #1d4ed8;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .text-pharmacy-dark { color: #111827; }
        .bg-pharmacy-sidebar { background-color: #0f172a; }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <nav class="w-64 bg-pharmacy-sidebar text-white hidden md:block">
            <div class="p-6">
                <h1 class="text-2xl font-bold tracking-wider text-blue-400">PHARMA <span class="text-white">PRO</span></h1>
            </div>
            <div class="mt-6">
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">
                    <span class="mr-3">📊</span> {{ __('messages.dashboard') }}
                </a>
                <a href="{{ route('categories.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition {{ request()->routeIs('categories.*') ? 'sidebar-link-active' : '' }}">
                    <span class="mr-3">📁</span> {{ __('messages.categories') }}
                </a>
                <a href="{{ route('medicines.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition {{ request()->routeIs('medicines.*') ? 'sidebar-link-active' : '' }}">
                    <span class="mr-3">💊</span> {{ __('messages.medicines') }}
                </a>
                <a href="{{ route('sales.pos') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition {{ request()->routeIs('sales.pos') ? 'sidebar-link-active' : '' }}">
                    <span class="mr-3">🛒</span> {{ __('messages.sales_pos') }}
                </a>
                <a href="{{ route('prescriptions.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition {{ request()->routeIs('prescriptions.*') ? 'sidebar-link-active' : '' }}">
                    <span class="mr-3">📝</span> {{ __('messages.prescriptions') }}
                </a>
                <a href="{{ route('suppliers.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition {{ request()->routeIs('suppliers.*') ? 'sidebar-link-active' : '' }}">
                    <span class="mr-3">🚛</span> {{ __('messages.suppliers') }}
                </a>
                <a href="{{ route('reports.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition {{ request()->routeIs('reports.*') ? 'sidebar-link-active' : '' }}">
                    <span class="mr-3">📈</span> {{ __('messages.reports') }}
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8">
                <div class="flex items-center">
                    <button class="md:hidden mr-4 text-gray-600">☰</button>
                    <h2 class="text-xl font-semibold text-gray-800">@yield('page_title')</h2>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Language Switcher -->
                    <div class="flex bg-gray-100 rounded-lg p-1">
                        <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded {{ app()->getLocale() == 'en' ? 'bg-white shadow-sm font-bold text-blue-600' : 'text-gray-500' }}">EN</a>
                        <a href="{{ route('lang.switch', 'bn') }}" class="px-3 py-1 rounded {{ app()->getLocale() == 'bn' ? 'bg-white shadow-sm font-bold text-blue-600' : 'text-gray-500' }}">বাংলা</a>
                    </div>
                    <div class="relative">
                        <button class="flex items-center text-gray-700 font-medium">
                            {{ auth()->user()->name ?? 'Admin User' }} ▼
                        </button>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-8 flex-1">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t p-4 text-center text-gray-600 text-sm">
                &copy; {{ date('Y') }} PharmaPro Management System. Developed for Excellence.
            </footer>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
