<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request, ?Category $category = null)
    {
        $search = $request->string('search')->trim()->toString();
        $slug = $category?->slug ?? $request->string('category')->toString();
        $categories = Category::orderBy('name')->get();
        $query = Product::with('category')->latest()->orderByDesc('id');
        if ($slug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }
        foreach (preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $query->where(fn ($q) => $q->where('title', 'like', "%$word%")
                ->orWhere('description', 'like', "%$word%")
                ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', "%$word%")));
        }
        $products = $query->get();
        $featured = $search === '' && $slug === ''
            ? $products->whereNotNull('image')->sortByDesc('click_count')->unique('category_id')->take(3)->values()
            : collect();

        return view('welcome', compact('products', 'categories', 'featured', 'search', 'slug'));
    }
}
