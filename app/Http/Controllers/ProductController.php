<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('image')->orderBy('created_at', 'desc')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'manufacturer' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|file|image|max:5120',
        ]);

        $imageId = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('uploads/products');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);

            $image = Image::create(['filename' => 'uploads/products/' . $filename]);
            $imageId = $image->id;
        }

        $product = Product::create([
            'name' => $data['name'],
            'price' => $data['price'],
            'image_id' => $imageId,
            'quantity' => $data['quantity'],
            'manufacturer' => $data['manufacturer'] ?? null,
            'rating' => $data['rating'],
        ]);

        return redirect()->route('products.index')->with('success', 'Produs creat');
    }

    public function destroy(Product $product)
    {
        // delete image file and image record if exists
        if ($product->image) {
            $path = public_path($product->image->filename);
            if (file_exists($path)) {
                @unlink($path);
            }
            $product->image->delete();
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produs șters');
    }
}
