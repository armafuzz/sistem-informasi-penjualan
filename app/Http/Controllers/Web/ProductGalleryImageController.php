<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductGalleryImage\ProductGalleryImageService;
use App\Http\Requests\ProductGalleryImage\ProductGalleryImageStoreRequest;

use Illuminate\Http\Request;

class ProductGalleryImageController extends Controller
{
    protected ProductGalleryImageService $galleryService;

    public function __construct(
        ProductGalleryImageService $galleryService
    ) {
        $this->galleryService = $galleryService;
    }

    public function store(
        ProductGalleryImageStoreRequest $request,
        Product $product
    ) {
        $this->galleryService->create(
            $product,
            $request->file('image')
        );

        return redirect()
            ->route('products.edit', $product->id)
            ->with('success', 'Gambar galeri berhasil ditambahkan.');
    }

    public function destroy(Product $product, int $gallery)
{
    $galleryImage = $product->galleries()
        ->findOrFail($gallery);

    $deleted = $this->galleryService->delete($galleryImage);

    if ($deleted === false) {
        return back()
            ->with('error', 'Gambar galeri gagal dihapus.');
    }

    return redirect()
        ->route('products.edit', $product->id)
        ->with('success', 'Gambar galeri berhasil dihapus.');
}
}
