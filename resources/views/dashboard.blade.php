<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ফার্মেসি ম্যানেজমেন্ট ড্যাশবোর্ড</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <!-- Top Navbar -->
    <nav class="bg-emerald-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold tracking-wide">💊 ফার্মেসি ম্যানেজমেন্ট</h1>
            <span class="text-sm bg-emerald-800 px-3 py-1 rounded-full">ড্যাশবোর্ড</span>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
                <p class="text-sm text-gray-500 mb-1">মোট ওষুধ</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalMedicines }}</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">
                <p class="text-sm text-gray-500 mb-1">মোট ক্যাটাগরি</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalCategories }}</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border-l-4 border-amber-500">
                <p class="text-sm text-gray-500 mb-1">মোট সাপ্লায়ার</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalSuppliers }}</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border-l-4 border-emerald-500">
                <p class="text-sm text-gray-500 mb-1">মোট বিক্রি</p>
                <p class="text-3xl font-bold text-emerald-700">৳ {{ number_format($totalSales, 2) }}</p>
            </div>
        </div>

        <!-- Low Stock Alert Table -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-800">⚠️ কম স্টকের ওষুধের তালিকা</h2>
                <span class="text-xs bg-red-100 text-red-700 px-2.5 py-1 rounded-full font-medium">
                    {{ $lowStockMedicines->count() }} টি আইটেম
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
                        <tr>
                            <th class="px-6 py-3">ওষুধের নাম</th>
                            <th class="px-6 py-3">ব্যাচ নং</th>
                            <th class="px-6 py-3">বর্তমান স্টক</th>
                            <th class="px-6 py-3">অ্যালার্ট সীমা</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @forelse($lowStockMedicines as $medicine)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 font-medium text-gray-900">{{ $medicine->name }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $medicine->batch_no ?? 'N/A' }}</td>
                                <td class="px-6 py-3 font-bold text-red-600">{{ $medicine->stock_qty }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $medicine->alert_qty }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                                    বর্তমানে কোনো ওষুধ কম স্টকে নেই।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
