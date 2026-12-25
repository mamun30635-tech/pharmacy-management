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
                      ->orWhere('name_bn', 'like', "%{$search}%")
                      ->orWhere('name_en', 'like', "%{$search}%")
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
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
        ]);

        $data = $request->all();
        $data['name'] = $request->name_en; // Default name as fallback
        $data['description'] = $request->description_en;

        Category::create($data);

        return redirect()->route('categories.index')->with('success', app()->getLocale() == 'bn' ? 'সফলভাবে যুক্ত হয়েছে!' : 'Added successfully!');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
        ]);

        $data = $request->all();
        $data['name'] = $request->name_en;
        $data['description'] = $request->description_en;

        $category->update($data);

        return redirect()->route('categories.index')->with('success', app()->getLocale() == 'bn' ? 'সফলভাবে আপডেট হয়েছে!' : 'Updated successfully!');
    }

    public function destroy(Category $category)
    {
        if ($category->medicines()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Cannot delete category with medicines!');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Deleted successfully!');
    }
}
