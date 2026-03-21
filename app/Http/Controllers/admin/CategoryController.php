<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return Inertia::render('Admin/Configure/Category', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|unique:categories,category_name',
            'category_desc' => 'nullable'
        ]);

        Category::create($validated);

        return redirect()->route('admin.configure.category');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'category_name' => 'required|unique:categories,category_name,' . $category->id,
            'category_desc' => 'nullable'
        ]);

        $category->update($data);

        return redirect()->route('admin.configure.category');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return redirect()->route('admin.configure.category');
    }
}
