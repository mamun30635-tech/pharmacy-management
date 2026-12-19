<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() == 'bn' ? 'ক্যাটাগরি ম্যানেজমেন্ট' : 'Category Management' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <nav class="bg-emerald-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-wide">
                💊 {{ app()->getLocale() == 'bn' ? 'ফার্মেসি ম্যানেজমেন্ট' : 'Pharmacy Management' }}
            </a>
            <div class="flex items-center space-x-2 text-sm">
                <a href="{{ route('dashboard') }}" class="bg-emerald-800 hover:bg-emerald-900 px-3 py-1 rounded-full">
                    {{ app()->getLocale() == 'bn' ? 'ড্যাশবোর্ড' : 'Dashboard' }}
                </a>
                <a href="{{ route('lang.switch', app()->getLocale() == 'bn' ? 'en' : 'bn') }}"
                   class="bg-white text-emerald-800 font-semibold px-3 py-1 rounded-full hover:bg-gray-100">
                    {{ app()->getLocale() == 'bn' ? 'English' : 'বাংলা' }}
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Category Form -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h2 class="text-lg font-bold mb-4 text-gray-800">
                {{ app()->getLocale() == 'bn' ? '➕ নতুন ক্যাটাগরি যুক্ত করুন' : '➕ Add New Category' }}
            </h2>
            <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ app()->getLocale() == 'bn' ? 'ক্যাটাগরির নাম' : 'Category Name' }} *
                    </label>
                    <input type="text" name="name" required placeholder="{{ app()->getLocale() == 'bn' ? 'যেমন: Tablet, Syrup' : 'e.g., Tablet, Syrup' }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ app()->getLocale() == 'bn' ? 'বিবরণ (ঐচ্ছিক)' : 'Description (Optional)' }}
                    </label>
                    <input type="text" name="description"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-2 rounded-lg shadow">
                    {{ app()->getLocale() == 'bn' ? 'সেভ করুন' : 'Save Category' }}
                </button>
            </form>
        </div>

        <!-- Categories List -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ app()->getLocale() == 'bn' ? 'ক্যাটাগরি তালিকা' : 'Categories List' }}
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">{{ app()->getLocale() == 'bn' ? 'নাম' : 'Name' }}</th>
                            <th class="px-6 py-3">{{ app()->getLocale() == 'bn' ? 'বিবরণ' : 'Description' }}</th>
                            <th class="px-6 py-3 text-right">{{ app()->getLocale() == 'bn' ? 'অ্যাকশন' : 'Action' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @forelse($categories as $category)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $loop->iteration }}</td>
                                <td class="px-6 py-3 font-medium text-gray-900">{{ $category->name }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $category->description ?? '-' }}</td>
                                <td class="px-6 py-3 text-right">
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                            {{ app()->getLocale() == 'bn' ? 'ডিলিট' : 'Delete' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                                    {{ app()->getLocale() == 'bn' ? 'এখনো কোনো ক্যাটাগরি যুক্ত করা হয়নি।' : 'No categories added yet.' }}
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
