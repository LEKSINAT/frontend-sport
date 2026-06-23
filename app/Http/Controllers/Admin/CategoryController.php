<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        Category::create($this->validatedData($request));

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validatedData($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }

    private function validatedData(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['name']).($category ? '-'.$category->id : '');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image_file')) {
            if ($category?->image && ! str_starts_with($category->image, 'http')) {
                Storage::disk('public')->delete($category->image);
            }

            $data['image'] = $request->file('image_file')->store('categories', 'public');
        } elseif ($request->filled('image')) {
            if ($category?->image && ! str_starts_with($category->image, 'http') && $category->image !== $request->string('image')->toString()) {
                Storage::disk('public')->delete($category->image);
            }

            $data['image'] = $request->string('image')->toString();
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
