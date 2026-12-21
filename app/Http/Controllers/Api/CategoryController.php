<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Category::withCount('books');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('name', 'like', "%{$search}%");
        }

        $categories = $query->orderBy('name')->get();

        return $this->successResponse($categories, 'Daftar kategori berhasil diambil.');
    }

    public function show(Category $category): JsonResponse
    {
        return $this->successResponse(
            $category->load('books'),
            'Detail kategori berhasil diambil.',
        );
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $name = $request->validated('name');

        $category = Category::create([
            'name' => $name,
            'slug' => Str::slug($name),
        ]);

        return $this->successResponse($category, 'Kategori berhasil ditambahkan.', 201);
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $name = $request->validated('name');

        $category->update([
            'name' => $name,
            'slug' => Str::slug($name),
        ]);

        return $this->successResponse($category->fresh(), 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): JsonResponse
    {
        if ($category->books()->exists()) {
            return $this->errorResponse(
                'Kategori tidak dapat dihapus karena masih digunakan oleh data buku.',
                422,
            );
        }

        $category->delete();

        return $this->successResponse(null, 'Kategori berhasil dihapus.');
    }
}
