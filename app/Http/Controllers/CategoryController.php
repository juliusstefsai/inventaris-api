<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // READ: Menampilkan seluruh kategori
    public function index(Request $request)
    {
        $validated = $request->validate([
            'per_page' => 'sometimes|integer|min:1|max:100',
            'page' => 'sometimes|integer|min:1',
        ]);

        $perPage = $validated['per_page'] ?? 10;

        $categories = Category::with('products')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return CategoryResource::collection($categories);
    }

    // CREATE: Menambahkan kategori
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($validated);

        return (new CategoryResource(
            $category->load('products')
        ))->response()->setStatusCode(201);
    }

    // READ: Menampilkan detail kategori
    public function show(Category $category)
    {
        return new CategoryResource(
            $category->load('products')
        );
    }

    // UPDATE: Mengubah kategori
    public function update(Request $request, Category $category)
    {
        $required = $request->isMethod('patch')
            ? 'sometimes'
            : 'required';

        $validated = $request->validate([
            'name' => [
                $required,
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')
                    ->ignore($category->id),
            ],
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return new CategoryResource(
            $category->load('products')
        );
    }

    // DELETE: Menghapus kategori
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return response()->json([
                'message' => 'Kategori tidak dapat dihapus karena masih memiliki produk.'
            ], 409);
        }

        $category->delete();

        return response()->noContent();
    }
}
