<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $categories = Category::withCount('medicines')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCategories = Category::count();

        return view('categories.index', compact('categories', 'search', 'totalCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create($request->only('name', 'description'));

        $msg = app()->getLocale() == 'bn'
            ? 'ক্যাটাগরি সফলভাবে যুক্ত করা হয়েছে!'
            : 'Category added successfully!';

        return redirect()->route('categories.index')->with('success', $msg);
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
        ]);

        $category->update($request->only('name', 'description'));

        $msg = app()->getLocale() == 'bn'
            ? 'ক্যাটাগরি সফলভাবে আপডেট করা হয়েছে!'
            : 'Category updated successfully!';

        return redirect()->route('categories.index')->with('success', $msg);
    }

    public function destroy(Category $category)
    {
        if ($category->medicines()->count() > 0) {
            $msg = app()->getLocale() == 'bn'
                ? 'এই ক্যাটাগরিতে ওষুধ যুক্ত থাকায় এটি ডিলিট করা যাবে না!'
                : 'Cannot delete this category because it has associated medicines!';

            return redirect()->route('categories.index')->with('error', $msg);
        }

        $category->delete();

        $msg = app()->getLocale() == 'bn'
            ? 'ক্যাটাগরি সফলভাবে ডিলিট করা হয়েছে!'
            : 'Category deleted successfully!';

        return redirect()->route('categories.index')->with('success', $msg);
    }
}
