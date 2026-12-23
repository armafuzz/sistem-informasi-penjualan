<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Services\ProductMainImage\ProductMainImageService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductService
{
    protected ProductMainImageService $mainImageService;

    public function __construct(
        ProductMainImageService $mainImageService
    ) {
        $this->mainImageService = $mainImageService;
    }
    
    // Mengambil semua produk
    private function query(?string $search = null)
    {
    return Product::with(['category', 'mainImage', 'galleries'])
        ->when($search !== null && $search !== '', function ($query) use ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        })
        ->latest();
    }

    public function get(?string $search = null)
    {
    return $this->query($search)->get();
    }

    public function paginate(?string $search = null)
    {
    return $this->query($search)->paginate(5);
    }

    // Menambahkan produk
    public function create(array $data)
    {
    // Ambil file gambar
    $image = $data['image'] ?? null;

    // Pisahkan gambar dari informasi produk
    unset($data['image']);

    $imagePath = null;

    try {
        return DB::transaction(
            function () use ($data, $image, &$imagePath) {

                // Membuat produk
                $product = Product::create($data);

                // Panggil Main Image Service
                if ($image) {
                    $mainImage = $this->mainImageService
                        ->create($product, $image);

                    $imagePath = $mainImage->image_url;
                }

                // Mengembalikan produk beserta gambar
                return $product->load('mainImage');
            }
        );

    } catch (\Throwable $e) {

        // Bersihkan file jika transaksi utama gagal
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        throw $e;
    }
}
    public function update(Product $product, array $data)
    {
 // Ambil file gambar baru
    $image = $data['image'] ?? null;

    // Pisahkan gambar dari data produk
    unset($data['image']);

    // Ambil path gambar lama
    $oldImage = $product->mainImage?->image_url;

    $newImage = null;

    try {
        $updatedProduct = DB::transaction(
            function () use ($product, $data, $image, &$newImage) {

                // Update informasi produk
                $product->update($data);

                // Periksa apakah terdapat gambar baru
                if ($image) {

                    if ($product->mainImage()->exists()) {

                        // Update gambar utama
                        $mainImage = $this->mainImageService
                            ->update($product, $image, false);

                    } else {

                        // Buat gambar utama
                        $mainImage = $this->mainImageService
                            ->create($product, $image);
                    }

                    $newImage = $mainImage->image_url;
                }

                return $product->load('mainImage');
            }
        );

        } catch (\Throwable $e) {

        // Bersihkan gambar baru jika transaksi gagal
        if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        // Hapus gambar lama setelah transaksi berhasil
        if ($newImage && $oldImage && $oldImage !== $newImage) {
            Storage::disk('public')->delete($oldImage);
        }

         return $updatedProduct;
    }

public function delete(Product $product): bool
{
    // Ambil path gambar utama
    $mainImage = $product->mainImage()->value('image_url');

    // Ambil seluruh path gambar gallery
    $galleryImages = $product->galleries()->pluck('image_url');

    // Hapus produk dari database
    if (!$product->delete()) {
        return false;
    }

    // Hapus file gambar utama
    if ($mainImage) {
        Storage::disk('public')->delete($mainImage);
    }

    // Hapus seluruh file gambar gallery
    foreach ($galleryImages as $image) {
        Storage::disk('public')->delete($image);
    }

    return true;
}
 
}