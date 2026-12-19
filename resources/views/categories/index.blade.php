<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() == 'bn' ? 'ক্যাটাগরি ম্যানেজমেন্ট' : 'Category Management' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-emerald-700 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-lg sm:text-xl font-bold tracking-wide">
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

    <main class="max-w-6xl mx-auto px-4 py-8">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-lg mb-6 flex justify-between items-center">
                <span>✅ {{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg mb-6 flex justify-between items-center">
                <span>⚠️ {{ session('error') }}</span>
            </div>
        @endif

        <!-- Add Category Form -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold text-gray-800">
                    {{ app()->getLocale() == 'bn' ? '➕ নতুন ক্যাটাগরি যুক্ত করুন' : '➕ Add New Category' }}
                </h2>
                <span class="text-xs bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-semibold">
                    {{ app()->getLocale() == 'bn' ? 'মোট: ' : 'Total: ' }}{{ $totalCategories }}
                </span>
            </div>

            <form action="{{ route('categories.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                @csrf
                <div class="md:col-span-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ app()->getLocale() == 'bn' ? 'ক্যাটাগরির নাম' : 'Category Name' }} *
                    </label>
                    <input type="text" name="name" required value="{{ old('name') }}"
                           placeholder="{{ app()->getLocale() == 'bn' ? 'যেমন: Tablet, Syrup' : 'e.g., Tablet, Syrup' }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="md:col-span-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ app()->getLocale() == 'bn' ? 'বিবরণ (ঐচ্ছিক)' : 'Description (Optional)' }}
                    </label>
                    <input type="text" name="description" value="{{ old('description') }}"
                           placeholder="{{ app()->getLocale() == 'bn' ? 'সংক্ষিপ্ত বিবরণ লিখুন...' : 'Short description...' }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
                        {{ app()->getLocale() == 'bn' ? 'সেভ করুন' : 'Save' }}
                    </button>
                </div>
            </form>
            @error('name')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Categories List & Search -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ app()->getLocale() == 'bn' ? 'ক্যাটাগরি তালিকা' : 'Categories List' }}
                </h2>

                <!-- Search Bar -->
                <form action="{{ route('categories.index') }}" method="GET" class="flex w-full sm:w-auto gap-2">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="{{ app()->getLocale() == 'bn' ? 'নাম দিয়ে খুঁজুন...' : 'Search categories...' }}"
                           class="w-full sm:w-64 border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-sm px-4 py-1.5 rounded-lg">
                        {{ app()->getLocale() == 'bn' ? 'খুঁজুন' : 'Search' }}
                    </button>
                    @if($search)
                        <a href="{{ route('categories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm px-3 py-1.5 rounded-lg">
                            ✕
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-xs sm:text-sm uppercase">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">{{ app()->getLocale() == 'bn' ? 'নাম' : 'Name' }}</th>
                            <th class="px-6 py-3">{{ app()->getLocale() == 'bn' ? 'বিবরণ' : 'Description' }}</th>
                            <th class="px-6 py-3 text-center">{{ app()->getLocale() == 'bn' ? 'ওষুধ সংখ্যা' : 'Medicines' }}</th>
                            <th class="px-6 py-3 text-right">{{ app()->getLocale() == 'bn' ? 'অ্যাকশন' : 'Action' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @forelse($categories as $category)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-gray-500">{{ $categories->firstItem() + $loop->index }}</td>
                                <td class="px-6 py-3 font-semibold text-gray-900">{{ $category->name }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $category->description ?? '-' }}</td>
                                <td class="px-6 py-3 text-center">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                        {{ $category->medicines_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right whitespace-nowrap">
                                    <button type="button"
                                            onclick="openEditModal({{ $category->id }}, {{ json_encode($category->name) }}, {{ json_encode($category->description ?? '') }})"
                                            class="text-blue-600 hover:text-blue-800 font-medium mr-3">
                                        {{ app()->getLocale() == 'bn' ? 'এডিট' : 'Edit' }}
                                    </button>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete(this)" class="text-red-600 hover:text-red-800 font-medium">
                                            {{ app()->getLocale() == 'bn' ? 'ডিলিট' : 'Delete' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    {{ app()->getLocale() == 'bn' ? 'কোনো ক্যাটাগরি পাওয়া যায়নি।' : 'No categories found.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($categories->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 px-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">
                    {{ app()->getLocale() == 'bn' ? '✏️ ক্যাটাগরি এডিট করুন' : '✏️ Edit Category' }}
                </h3>
                <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
            </div>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ app()->getLocale() == 'bn' ? 'ক্যাটাগরির নাম' : 'Category Name' }} *
                    </label>
                    <input type="text" id="editName" name="name" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ app()->getLocale() == 'bn' ? 'বিবরণ (ঐচ্ছিক)' : 'Description (Optional)' }}
                    </label>
                    <input type="text" id="editDescription" name="description"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeEditModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg text-sm font-medium">
                        {{ app()->getLocale() == 'bn' ? 'বাতিল' : 'Cancel' }}
                    </button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm font-semibold">
                        {{ app()->getLocale() == 'bn' ? 'আপডেট করুন' : 'Update' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, name, description) {
            document.getElementById('editForm').action = '/categories/' + id;
            document.getElementById('editName').value = name;
            document.getElementById('editDescription').value = description;
            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function confirmDelete(button) {
            const isBn = "{{ app()->getLocale() }}" === "bn";
            Swal.fire({
                title: isBn ? 'আপনি কি নিশ্চিত?' : 'Are you sure?',
                text: isBn ? 'এই ক্যাটাগরিটি স্থায়ীভাবে ডিলিট হয়ে যাবে!' : 'This category will be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: isBn ? 'হ্যাঁ, ডিলিট করুন!' : 'Yes, delete it!',
                cancelButtonText: isBn ? 'বাতিল' : 'Cancel',
                background: '#ffffff',
                borderRadius: '1rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            });
        }
    </script>

</body>
</html>

