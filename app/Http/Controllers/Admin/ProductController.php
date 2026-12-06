<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, fn($q, $s) => $q->where('product_name', 'like', "%{$s}%"))
            ->latest('product_id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('category_name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $data['user_id'] = Auth::id();

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('category_name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->orderDetails()->exists()) {
            return back()->with('error', 'Produk tidak bisa dihapus karena sudah pernah dipesan.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'product_name' => 'required|string|max:100',
            'category_id'  => 'required|exists:categories,category_id',
            'description'  => 'nullable|string|max:1000',
            'price'        => 'required|integer|min:0|max:100000000',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'product_name.required' => 'Nama produk wajib diisi.',
            'category_id.required'  => 'Pilih kategori.',
            'category_id.exists'    => 'Kategori tidak valid.',
            'price.required'        => 'Harga wajib diisi.',
            'price.integer'         => 'Harga harus berupa angka bulat.',
            'price.min'             => 'Harga tidak boleh negatif.',
            'image.image'           => 'File harus berupa gambar.',
            'image.mimes'           => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max'             => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
