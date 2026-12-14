<?php

namespace App\Http\Controllers\ProductMainImage;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductMainImage\ProductMainImageService;
use App\Http\Requests\ProductMainImage\ProductMainImageStoreRequest;
use App\Http\Requests\ProductMainImage\ProductMainImageUpdateRequest;
use Illuminate\Http\JsonResponse;

class ProductMainImageController extends Controller
{
    protected ProductMainImageService $mainImageService;

    public function __construct(
        ProductMainImageService $mainImageService
    ) {
        $this->mainImageService = $mainImageService;
    }

    public function show(Product $product): JsonResponse
{
    $mainImage = $product->mainImage()->firstOrFail();

    return response()->json(['message' => 'Gambar utama berhasil diambil.','data' => $mainImage,], 200);
}

    public function store(
    ProductMainImageStoreRequest $request,
    Product $product
): JsonResponse {

    $mainImage = $this->mainImageService->create(
        $product,
        $request->file('image')
    );

    return response()->json([
        'message' => 'Gambar utama berhasil ditambahkan.',
        'data' => $mainImage,
    ], 201);
}

    public function update(
    ProductMainImageUpdateRequest $request,
    Product $product
): JsonResponse {

    $mainImage = $this->mainImageService->update(
        $product,
        $request->file('image')
    );

    return response()->json([
        'message' => 'Gambar utama berhasil diperbarui.',
        'data' => $mainImage,
    ], 200);
}

   public function destroy(Product $product): JsonResponse
{
    $this->mainImageService->delete($product);

    return response()->json([
        'message' => 'Gambar utama berhasil dihapus.',
    ], 200);
}
    
}
