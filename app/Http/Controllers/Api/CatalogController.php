<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function categories()
    {
        return Category::where('is_active', true)->withCount('products')->orderBy('name')->get();
    }

    public function products(Request $request)
    {
        return Product::with('category')
            ->where('is_active', true)
            ->when($request->category_id, fn ($query) => $query->where('category_id', $request->category_id))
            ->when($request->search, fn ($query) => $query->where('name', 'like', '%'.$request->search.'%'))
            ->latest()
            ->paginate(12);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return $product->load('category', 'reviews.user');
    }
}
