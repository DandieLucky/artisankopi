<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'category_id'   => 'required|exists:categories,id',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_bestseller' => 'nullable|boolean',
            'is_active'     => 'nullable|boolean',
        ]);

        $data = $request->except('image');
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);
        $data['is_bestseller'] = $request->boolean('is_bestseller');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->saveImage($request->file('image'));
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'category_id'   => 'required|exists:categories,id',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_bestseller' => 'nullable|boolean',
            'is_active'     => 'nullable|boolean',
        ]);

        $data = $request->except('image');
        $data['is_bestseller'] = $request->boolean('is_bestseller');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->saveImage($request->file('image'));
        }

        $oldImage = $product->image_path;
        $product->update($data);
        if (isset($data['image_path'])) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $oldImage = $product->image_path;
        $product->delete();
        $this->deleteImage($oldImage);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    private function saveImage(UploadedFile $file): string
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return $file->store('products', 'public');
        }
        $filename = $file->hashName();
        DB::table('product_photos')->insert([
            'filename' => $filename, 'mime' => $file->getMimeType(),
            'encoded' => base64_encode($file->getContent()),
        ]);
        return 'images/uploads/'.$filename;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/uploads/')) {
            DB::table('product_photos')->where('filename', basename($path))->delete();
        } elseif ($path && str_starts_with($path, 'products/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
