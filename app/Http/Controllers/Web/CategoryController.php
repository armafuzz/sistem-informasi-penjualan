<?php

namespace App\Http\Controllers\Web;

use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Services\Category\CategoryService;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
     protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $categories = $this->categoryService->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
    $data = $request->validate(['name' => 'required|string|max:100|unique:categories,name',]);

    $this->categoryService->create($data);

    return redirect()
        ->route('categories.index')
        ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
    return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
    $data = $request->validate([
        'name' => ['required','string','max:100',
            Rule::unique('categories', 'name')
                ->ignore($category->id),
        ],
    ]);

    $this->categoryService->update($category, $data);

    return redirect()
        ->route('categories.index')
        ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
    if ($category->products()->exists()) {
        return redirect()
            ->route('categories.index')
            ->with('error', 'Kategori masih digunakan oleh produk.');
    }

    $this->categoryService->delete($category);

    return redirect()
        ->route('categories.index')
        ->with('success', 'Kategori berhasil dihapus.');
    }
}
