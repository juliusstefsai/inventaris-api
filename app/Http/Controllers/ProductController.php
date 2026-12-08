<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // READ: Menampilkan seluruh produk
    public function index(Request $request)
    {
        $validated = $request->validate([
            'per_page' => 'sometimes|integer|min:1|max:100',
            'page' => 'sometimes|integer|min:1',
        ]);

        $perPage = $validated['per_page'] ?? 10;

        $products = Product::with('category')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    // CREATE: Menambahkan produk
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer|min:1|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0|max:2147483647',
            'stock' => 'required|integer|min:0|max:2147483647',
        ]);

        $product = Product::create($validated);

        return (new ProductResource(
            $product->load('category')
        ))->response()->setStatusCode(201);
    }

    // READ: Menampilkan detail produk
    public function show(Product $product)
    {
        return new ProductResource(
            $product->load('category')
        );
    }

    // UPDATE: Mengubah produk
    public function update(Request $request, Product $product)
    {
        $required = $request->isMethod('patch')
            ? 'sometimes|required'
            : 'required';

        $validated = $request->validate([
            'category_id' => $required . '|integer|min:1|exists:categories,id',
            'name' => $required . '|string|max:255',
            'description' => 'nullable|string',
            'price' => $required . '|integer|min:0|max:2147483647',
            'stock' => $required . '|integer|min:0|max:2147483647',
        ]);

        $product->update($validated);

        return new ProductResource(
            $product->load('category')
        );
    }

    // DELETE: Menghapus produk
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->noContent();
    }
}
