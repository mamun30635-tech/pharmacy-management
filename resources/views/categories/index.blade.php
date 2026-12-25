@extends('layouts.app')

@section('title', app()->getLocale() == 'bn' ? 'ক্যাটাগরি ম্যানেজমেন্ট' : 'Category Management')
@section('page_title', app()->getLocale() == 'bn' ? 'ক্যাটাগরি ম্যানেজমেন্ট' : 'Category Management')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-pharmacy-dark">
            {{ app()->getLocale() == 'bn' ? '📁 ক্যাটাগরি তালিকা' : '📁 Category List' }}
            <span class="ml-2 text-sm font-normal text-gray-500 bg-gray-200 px-3 py-1 rounded-full">
                {{ app()->getLocale() == 'bn' ? 'মোট: ' : 'Total: ' }}{{ $totalCategories }}
            </span>
        </h2>
        <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-200">
            {{ app()->getLocale() == 'bn' ? '➕ নতুন ক্যাটাগরি' : '➕ Add New Category' }}
        </button>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('categories.index') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search }}" 
                       placeholder="{{ app()->getLocale() == 'bn' ? 'নাম বা বিবরণ দিয়ে খুঁজুন...' : 'Search by name or description...' }}"
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none transition">
            </div>
            <button type="submit" class="bg-gray-800 text-white px-8 py-2 rounded-lg font-bold hover:bg-black transition">
                {{ app()->getLocale() == 'bn' ? 'খুঁজুন' : 'Search' }}
            </button>
            @if($search)
                <a href="{{ route('categories.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg flex items-center">✕</a>
            @endif
        </form>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">#</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">{{ app()->getLocale() == 'bn' ? 'নাম' : 'Name' }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">{{ app()->getLocale() == 'bn' ? 'বিবরণ' : 'Description' }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-center">{{ app()->getLocale() == 'bn' ? 'ওষুধ সংখ্যা' : 'Medicines' }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-right">{{ app()->getLocale() == 'bn' ? 'অ্যাকশন' : 'Action' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $category->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-100 text-blue-700 font-bold px-3 py-1 rounded-full text-sm">
                                    {{ $category->medicines_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick="openEditModal({{ $category->id }}, {{ json_encode($category->name) }}, {{ json_encode($category->description ?? '') }})"
                                        class="text-blue-600 hover:text-blue-800 font-bold">
                                    {{ app()->getLocale() == 'bn' ? 'এডিট' : 'Edit' }}
                                </button>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirmDelete(event)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold">
                                        {{ app()->getLocale() == 'bn' ? 'ডিলিট' : 'Delete' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                {{ app()->getLocale() == 'bn' ? 'কোনো ক্যাটাগরি পাওয়া যায়নি।' : 'No categories found.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="categoryModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all">
        <div class="bg-blue-600 p-6 text-white flex justify-between items-center">
            <h3 id="modalTitle" class="text-xl font-bold"></h3>
            <button onclick="closeModal()" class="text-2xl hover:text-gray-200">✕</button>
        </div>
        <form id="categoryForm" method="POST" class="p-8 space-y-6">
            @csrf
            <div id="methodField"></div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">{{ app()->getLocale() == 'bn' ? 'ক্যাটাগরির নাম' : 'Category Name' }} *</label>
                <input type="text" id="catName" name="name" required 
                       class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">{{ app()->getLocale() == 'bn' ? 'বিবরণ' : 'Description' }}</label>
                <textarea id="catDescription" name="description" rows="3"
                          class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-blue-500 focus:outline-none transition"></textarea>
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-100 text-gray-600 font-bold py-3 rounded-xl hover:bg-gray-200 transition">
                    {{ app()->getLocale() == 'bn' ? 'বাতিল' : 'Cancel' }}
                </button>
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                    {{ app()->getLocale() == 'bn' ? 'সেভ করুন' : 'Save' }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const modal = document.getElementById('categoryModal');
    const form = document.getElementById('categoryForm');
    const title = document.getElementById('modalTitle');
    const methodField = document.getElementById('methodField');

    function openAddModal() {
        title.innerText = "{{ app()->getLocale() == 'bn' ? '➕ নতুন ক্যাটাগরি' : '➕ Add Category' }}";
        form.action = "{{ route('categories.store') }}";
        methodField.innerHTML = '';
        document.getElementById('catName').value = '';
        document.getElementById('catDescription').value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(id, name, description) {
        title.innerText = "{{ app()->getLocale() == 'bn' ? '✏️ ক্যাটাগরি এডিট' : '✏️ Edit Category' }}";
        form.action = "/categories/" + id;
        methodField.innerHTML = '@method("PUT")';
        document.getElementById('catName').value = name;
        document.getElementById('catDescription').value = description;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmDelete(e) {
        e.preventDefault();
        Swal.fire({
            title: "{{ app()->getLocale() == 'bn' ? 'আপনি কি নিশ্চিত?' : 'Are you sure?' }}",
            text: "{{ app()->getLocale() == 'bn' ? 'এটি ডিলিট করলে আর ফিরে পাওয়া যাবে না!' : 'This action cannot be undone!' }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: "{{ app()->getLocale() == 'bn' ? 'হ্যাঁ, ডিলিট করুন' : 'Yes, delete it' }}",
            cancelButtonText: "{{ app()->getLocale() == 'bn' ? 'বাতিল' : 'Cancel' }}"
        }).then((result) => {
            if (result.isConfirmed) e.target.submit();
        });
    }
</script>
@endpush
@endsection
