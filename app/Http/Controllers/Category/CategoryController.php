<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CategoryRequest;
use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(CategoryService $service): JsonResponse
    {
        return response()->json([
            'message' => 'Category berhasil diambil.',
            'data' => $service->get(),
        ]);
    }

    public function store(CategoryRequest $request, CategoryService $service): JsonResponse
    {
        return response()->json([
            'message' => 'Category berhasil dibuat.',
            'data' => $service->create($request->validated()),
        ]);
    }

    public function update(CategoryRequest $request, Category $category, CategoryService $service): JsonResponse
    {
        return response()->json([
            'message' => 'Category berhasil diperbarui.',
            'data' => $service->update($category, $request->validated()),
        ]);
    }

    public function destroy(Category $category, CategoryService $service): JsonResponse
    {
        $service->delete($category);

        return response()->json([
            'message' => ' Category berhasil dihapus.',
        ]);
    }
}