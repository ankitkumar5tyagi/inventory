<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

/** Manages the category lookup records used by inventory items. */
class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('category.index', ['categories' => $categories]);
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $field = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);

        $category = Category::create($field);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $category->id,
                'name' => $category->name,
            ], 201);
        }

        return redirect()->route('category.index');
    }

    public function show(Category $category)
    {
        $items = $category->item()->with(['uom', 'group'])->get();

        return view('category.show', compact('category', 'items'));
    }

    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $field = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);

        $category->update($field);

        return redirect()->route('category.index');
    }

    public function destroy(Category $category)
    {
        if (! $this->deleteUnlessReferenced($category)) {
            return back()->with('error', 'This category is in use and cannot be deleted.');
        }

        return redirect()->route('category.index')->with('success', 'Category deleted successfully.');
    }
}
