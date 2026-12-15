<?php

namespace App\Http\Controllers\Web;

use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Services\Product\ProductService;
use App\Services\Category\CategoryService;
use App\Http\Requests\Product\ProductStoreRequest;
use App\Http\Requests\Product\ProductUpdateRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $products = $this->productService->get();

        return view('products.index', compact('products'));
    }

    public function create(CategoryService $categoryService)
    {
        $categories = $categoryService->get();

        return view('products.create', compact('categories'));
    }

    public function store(ProductStoreRequest $request)
    {
        $this->productService->create(
        $request->validated()
    );

    return redirect()
        ->route('products.index')
        ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product, CategoryService $categoryService)
    {
    $categories = $categoryService->get();

    return view('products.edit', compact(
        'product',
        'categories'
    ));
    }

    public function update(ProductUpdateRequest $request,Product $product) {
    $this->productService->update(
        $product,
        $request->validated()
    );

    return redirect()
        ->route('products.index')
        ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
    if ($product->saleDetails()->exists()) {
        return redirect()
            ->route('products.index')
            ->with('error', 'Produk sudah digunakan dalam transaksi penjualan.');
    }

    $this->productService->delete($product);

    return redirect()
        ->route('products.index')
        ->with('success', 'Produk berhasil dihapus.');
    }
}
