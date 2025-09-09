<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if ($request->get('search')) {
            $products = Product::where('name', 'like', "%" . $request->search . "%")
                ->with('Category')->latest()->paginate(10)->withQueryString();
        } else {
            $products = Product::with('Category')->latest()->paginate(10)->withQueryString();
        }

        return view('pages.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('pages.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $rules = [
            "name" => "required|min:3",
            "description" => "nullable",
            "price" => "required|numeric",
            "stock" => "required|integer",
            "category_id" => "required|exists:categories,id",
            "sku" => "required",
        ];

        if ($request->hasFile('image')) {
            $rules['image'] = 'image|mimes:jpg,jpeg,png|max:2048';
        }

        $validator = Validator::make($request->all(), $rules, [
            "name.required" => "namanay apaan?!",
            "name.min" => "pendek amat",
            "price.required" => "BRP HARGANAY?!",
            "category.required" => "KATEGORINYA APA?!",
            "sku.required" => "SKU nya isi dulu",
            "image.image" => "yang diupload harus gambar",
            "image.mimes" => "gambar harus format jpg/jpeg/png",
            "image.max" => "ukuran gambar maksimal 2MB",
        ]);

        if ($validator->fails()) {
            return redirect()->route('pages.products.create')->withInput()->withErrors($validator);
        }

        $validated = $validator->validated();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $imageName = time() . '.' . $ext;
            $image->move(public_path('uploads/products'), $imageName);
            $validated['image'] = $imageName;
        }

        Product::create($validated);

        return redirect()->route('pages.products.index')->with('success', 'produk/barang baru guys');
    }

    public function edit($id)
    {
        $categories = Category::all();
        $product = Product::findOrFail($id);

        return view('pages.products.edit', compact('categories', 'product'));
    }

    public function update(Request $request, $id)
    {
        $rules = [
            "name" => "required|min:3",
            "description" => "nullable",
            "price" => "required|numeric",
            "stock" => "required|integer",
            "category_id" => "required|exists:categories,id",
            "sku" => "required",
        ];

        if ($request->hasFile('image')) {
            $rules['image'] = 'image|mimes:jpg,jpeg,png|max:2048';
        }

        $validator = Validator::make($request->all(), $rules, [
            "name.required" => "namanay apaan?!",
            "name.min" => "pendek amat",
            "price.required" => "BRP HARGANAY?!",
            "category.required" => "KATEGORINYA APA?!",
            "sku.required" => "SKU nya isi dulu",
            "image.image" => "yang diupload harus gambar",
            "image.mimes" => "gambar harus format jpg/jpeg/png",
            "image.max" => "ukuran gambar maksimal 2MB",
        ]);

        if ($validator->fails()) {
            return redirect()->route('pages.products.edit', $id)->withInput()->withErrors($validator);
        }

        $validated = $validator->validated();
        $product = Product::findOrFail($id);
        $product->update($validated);

        if ($request->hasFile('image')) {
            // Hapus gambar lama kalau ada
            if ($product->image && File::exists(public_path('uploads/products/' . $product->image))) {
                File::delete(public_path('uploads/products/' . $product->image));
            }

            // Simpan gambar baru
            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $imageName = time() . '.' . $ext;
            $image->move(public_path('uploads/products'), $imageName);

            $product->image = $imageName;
            $product->save();
        }

        return redirect()->route('pages.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus gambar
        if ($product->image && File::exists(public_path('uploads/products/' . $product->image))) {
            File::delete(public_path('uploads/products/' . $product->image));
        }

        $product->delete();

        return redirect()->route('pages.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
