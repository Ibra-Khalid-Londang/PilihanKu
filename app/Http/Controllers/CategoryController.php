<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', ['categories' => Category::withCount('products')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('categories.create', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new Category());
    }

    public function show(Category $category)
    {
        return redirect()->route('products.index', ['category' => $category->id]);
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        return $this->save($request, $category);
    }

    private function save(Request $request, Category $category)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255', Rule::unique('categories')->ignore($category)]]);
        $slug = Str::slug($data['name']);
        if ($slug === '' || Category::where('slug', $slug)->when($category->exists, fn ($q) => $q->where('id', '!=', $category->id))->exists()) {
            return back()->withInput()->withErrors(['name' => 'Pilih nama kategori lain agar alamat katalognya unik.']);
        }
        $category->fill(['name' => $data['name'], 'slug' => $slug])->save();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil disimpan.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('notice', 'Pindahkan produk ke kategori lain sebelum menghapus kategori ini.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
