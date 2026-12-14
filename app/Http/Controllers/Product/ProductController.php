<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductStoreRequest;
use App\Http\Requests\Product\ProductUpdateRequest;
use App\Models\Product;
use App\Services\Product\ProductService;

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

      return response()->json([
        'message' => 'Product berhasil diambil.',
        'data' => $products
    ]);
    }
    
    public function store(ProductStoreRequest $request)
    {
        $data = $request->validated();

        $product = $this->productService->create($data);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product
        ], 201);
    }

    public function update(ProductUpdateRequest $request, Product $product)
    {
        $data = $request->validated();

        $product = $this->productService->update($product, $data);

        return response()->json([
            'message' => 'Product berhasil diperbarui.',
            'data' => $product
        ]);
    }

    public function destroy(Product $product)
    {
        $this->productService->delete($product);

        return response()->json([
            'message' => 'Product berhasil dihapus.'
        ]);
    }

}
