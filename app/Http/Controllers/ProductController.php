<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductClick;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();
        $products = Product::with('category')
            ->when($category !== '', fn ($q) => $q->where('category_id', $category))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%$search%"))
            ->latest()->orderByDesc('id')->paginate(12)->withQueryString();

        return view('products.index', [
            'products' => $products, 'categories' => Category::orderBy('name')->get(),
            'search' => $search, 'category' => $category,
        ]);
    }

    public function create()
    {
        return view('products.create', ['product' => new Product(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new Product());
    }

    public function show(Product $product)
    {
        return redirect()->route('products.edit', $product);
    }

    public function edit(Product $product)
    {
        return view('products.edit', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        return $this->save($request, $product);
    }

    private function save(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'affiliate_link' => ['required', 'url:http,https'],
            'image' => [$product->exists ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);
        $oldImage = $product->image;
        unset($validated['image']);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
            abort_unless($validated['image'], 500, 'Foto gagal disimpan.');
        }
        try {
            $product->fill($validated);
            $product->updated_at = now();
            $product->save();
        } catch (\Throwable $exception) {
            if (isset($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }
            throw $exception;
        }
        if ($oldImage && isset($validated['image'])) {
            Storage::disk('public')->delete($oldImage);
        }
        return redirect()->route('products.index')->with('success', 'Produk berhasil disimpan.');
    }

    public function destroy(Product $product)
    {
        $image = $product->image;
        $product->delete();
        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function visit(Product $product)
    {
        DB::transaction(function () use ($product) {
            ProductClick::create(['product_id' => $product->id]);
            // Traffic must not reset the seven-day link review reminder.
            DB::table('products')->where('id', $product->id)->increment('click_count');
        });
        return redirect()->away($product->affiliate_link);
    }
}
