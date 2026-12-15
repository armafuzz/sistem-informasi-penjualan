<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductMainImage\ProductMainImageService;
use App\Http\Requests\ProductMainImage\ProductMainImageStoreRequest;
use App\Http\Requests\ProductMainImage\ProductMainImageUpdateRequest;
use Illuminate\Http\Request;

class ProductMainImageController extends Controller
{
    protected ProductMainImageService $mainImageService;

    public function __construct(ProductMainImageService $mainImageService)
    {
        $this->mainImageService = $mainImageService;
    }

    // Tambah Gambar Utama
    public function store(
        ProductMainImageStoreRequest $request,
        Product $product
    ) {
        if ($product->mainImage()->exists()) {
            return back()
                ->with('error', 'Produk sudah memiliki gambar utama.');
        }

        $this->mainImageService->create(
            $product,
            $request->file('image')
        );

        return redirect()
            ->route('products.edit', $product->id)
            ->with('success', 'Gambar utama berhasil ditambahkan.');
    }

    // Update Gambar Utama
    public function update(ProductMainImageUpdateRequest $request,Product $product) {
    $this->mainImageService->update(
        $product,
        $request->file('image')
    );

    return redirect()
        ->route('products.edit', $product->id)
        ->with('success', 'Gambar utama berhasil diperbarui.');
    }

    // Delete Gambar Utama
    public function destroy(Product $product)
    {
    $this->mainImageService->delete($product);

    return redirect()
        ->route('products.edit', $product->id)
        ->with('success', 'Gambar utama berhasil dihapus.');
    }
}
