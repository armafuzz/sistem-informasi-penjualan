<?php

namespace App\Http\Controllers\ProductGalleryImage;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductGalleryImage\ProductGalleryImageService;
use App\Http\Requests\ProductGalleryImage\ProductGalleryImageStoreRequest;
use App\Http\Requests\ProductGalleryImage\ProductGalleryImageUpdateRequest;
use Illuminate\Http\JsonResponse;

class ProductGalleryImageController extends Controller
{
    protected ProductGalleryImageService $galleryService;

    public function __construct(
        ProductGalleryImageService $galleryService
    ) {
        $this->galleryService = $galleryService;
    }

    // Mengambil semua gambar gallery
    public function index(Product $product): JsonResponse
    {
        return response()->json([
            'message' => 'Gallery berhasil diambil.',
            'data' => $this->galleryService->get($product),
        ], 200);
    }

    // Menambahkan gambar gallery
    public function store(
        ProductGalleryImageStoreRequest $request,
        Product $product
    ): JsonResponse {

        $gallery = $this->galleryService->create(
            $product,
            $request->file('image')
        );

        return response()->json([
            'message' => 'Gallery berhasil ditambahkan.',
            'data' => $gallery,
        ], 201);
    }

    // Memperbarui gambar gallery
    public function update(
        ProductGalleryImageUpdateRequest $request,
        Product $product,
        int $gallery
    ): JsonResponse {

        $galleryImage = $product->galleries()
            ->findOrFail($gallery);

        $updatedGallery = $this->galleryService->update(
            $galleryImage,
            $request->file('image')
        );

        return response()->json([
            'message' => 'Gallery berhasil diperbarui.',
            'data' => $updatedGallery,
        ], 200);
    }

    // Menghapus gambar gallery
    public function destroy(
        Product $product,
        int $gallery
    ): JsonResponse {

        $galleryImage = $product->galleries()
            ->findOrFail($gallery);

        if (!$this->galleryService->delete($galleryImage)) {
            return response()->json([
                'message' => 'Gallery gagal dihapus.',
            ], 500);
        }

        return response()->json([
            'message' => 'Gallery berhasil dihapus.',
        ], 200);
    }
}