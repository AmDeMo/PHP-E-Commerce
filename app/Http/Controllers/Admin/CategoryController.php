<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        $slug = Str::slug($data['name']);
        if ($slug === '' || Category::where('slug', $slug)->exists()) {
            return back()
                ->withErrors(['name' => 'A category with a matching slug already exists.'])
                ->withInput();
        }

        Category::create([
            'name' => $data['name'],
            'slug' => $slug,
        ]);

        return back()->with('success', 'Category created.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Delete or reassign products in this category first.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}
