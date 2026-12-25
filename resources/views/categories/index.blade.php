@extends('layouts.app')

@section('title', __('messages.categories'))
@section('page_title', __('messages.categories'))

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-pharmacy-dark">
            📁 {{ __('messages.categories') }}
            <span class="ml-2 text-sm font-normal text-gray-500 bg-gray-200 px-3 py-1 rounded-full">
                {{ __('messages.total') }}: {{ locale_num($totalCategories) }}
            </span>
        </h2>
        <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-200">
            ➕ {{ __('messages.add_new') }}
        </button>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('categories.index') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search }}" 
                       placeholder="{{ __('messages.search') }}..."
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none transition">
            </div>
            <button type="submit" class="bg-gray-800 text-white px-8 py-2 rounded-lg font-bold hover:bg-black transition">
                {{ __('messages.search') }}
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
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">{{ __('messages.name') }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">{{ __('messages.description') }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-center">{{ __('messages.medicines') }}</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-right">{{ __('messages.action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-6 py-4 text-gray-500">{{ locale_num($categories->firstItem() + $loop->index) }}</td>
                            <td class="px-6 py-4 font-bold text-gray-900">{{ dynamic_name($category) }}</td>
                            <td class="px-6 py-4 text-gray-600 text-sm">{{ dynamic_name($category, 'description') }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-100 text-blue-700 font-bold px-3 py-1 rounded-full text-sm">
                                    {{ locale_num($category->medicines_count) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick="openEditModal({{ $category->id }}, {{ json_encode($category->name_en ?? $category->name) }}, {{ json_encode($category->name_bn ?? '') }}, {{ json_encode($category->description_en ?? $category->description) }}, {{ json_encode($category->description_bn ?? '') }})"
                                        class="text-blue-600 hover:text-blue-800 font-bold">
                                    {{ __('messages.edit') }}
                                </button>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirmDelete(event)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold">
                                        {{ __('messages.delete') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                {{ __('messages.no_results') ?? 'No results found.' }}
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
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden transform transition-all">
        <div class="bg-blue-600 p-6 text-white flex justify-between items-center">
            <h3 id="modalTitle" class="text-xl font-bold"></h3>
            <button onclick="closeModal()" class="text-2xl hover:text-gray-200">✕</button>
        </div>
        <form id="categoryForm" method="POST" class="p-8 space-y-4">
            @csrf
            <div id="methodField"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Name (English) *</label>
                    <input type="text" id="catNameEn" name="name_en" required 
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">নাম (বাংলা) *</label>
                    <input type="text" id="catNameBn" name="name_bn" required 
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Description (English)</label>
                <textarea id="catDescEn" name="description_en" rows="2"
                          class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">বিবরণ (বাংলা)</label>
                <textarea id="catDescBn" name="description_bn" rows="2"
                          class="w-full border-2 border-gray-200 rounded-xl px-4 py-2 focus:border-blue-500 focus:outline-none transition"></textarea>
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-100 text-gray-600 font-bold py-3 rounded-xl hover:bg-gray-200 transition">
                    {{ __('messages.cancel') }}
                </button>
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                    {{ __('messages.save') }}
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
        title.innerText = "➕ {{ __('messages.add_new') }}";
        form.action = "{{ route('categories.store') }}";
        methodField.innerHTML = '';
        document.getElementById('catNameEn').value = '';
        document.getElementById('catNameBn').value = '';
        document.getElementById('catDescEn').value = '';
        document.getElementById('catDescBn').value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(id, nameEn, nameBn, descEn, descBn) {
        title.innerText = "✏️ {{ __('messages.edit') }}";
        form.action = "/categories/" + id;
        methodField.innerHTML = '@method("PUT")';
        document.getElementById('catNameEn').value = nameEn;
        document.getElementById('catNameBn').value = nameBn;
        document.getElementById('catDescEn').value = descEn;
        document.getElementById('catDescBn').value = descBn;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    function confirmDelete(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                e.target.submit();
            }
        })
    }
</script>
@endpush
@endsection
