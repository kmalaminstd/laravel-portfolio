<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return back()->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        $pageTitle = 'Edit Category';
        $breadcrumbs = [
            ['label' => 'Categories', 'url' => url('/admin/category')],
            ['label' => $category->name],
        ];

        return view('admin.category-edit', compact('category', 'pageTitle', 'breadcrumbs'));
    }

    public function update(Category $category, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect('/admin/category')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect('/admin/category')->with('success', 'Category deleted.');
    }
}
