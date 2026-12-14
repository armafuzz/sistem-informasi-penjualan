<?php

namespace App\Services\ProductGalleryImage;

use App\Models\Product;
use App\Models\ProductGalleryImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductGalleryImageService
{
    public function get(Product $product)
    {
    return $product->galleries()->get();
    }

    public function create(
    Product $product,
    UploadedFile $image
): ProductGalleryImage {

    // Simpan file gambar
    $imagePath = $image->store('products/gallery', 'public');

    // Pastikan gambar berhasil disimpan
    if (!$imagePath) {throw new \RuntimeException('Gagal menyimpan gambar.');}

    try {

        // Simpan referensi gambar ke database
        return $product->galleries()->create([
            'image_url' => $imagePath,
        ]);

    } catch (\Throwable $e) {

        // Hapus file jika penyimpanan database gagal
        Storage::disk('public')->delete($imagePath);

        throw $e;
    }
    }


    public function update(
    ProductGalleryImage $gallery,
    UploadedFile $image
): ProductGalleryImage {

    // Ambil path gambar lama
    $oldImage = $gallery->image_url;

    // Simpan gambar baru
    $newImage = $image->store('products/gallery', 'public');

    if (!$newImage) {
        throw new \RuntimeException('Gagal menyimpan gambar.');
    }

    try {

        // Update referensi gambar
        if (!$gallery->update([
            'image_url' => $newImage,
        ])) {
            throw new \RuntimeException('Gagal memperbarui gambar.');
        }

    } catch (\Throwable $e) {

        // Hapus gambar baru jika update gagal
        Storage::disk('public')->delete($newImage);

        throw $e;
    }

    // Hapus gambar lama
    if ($oldImage && $oldImage !== $newImage) {
        Storage::disk('public')->delete($oldImage);
    }

    return $gallery;
}

    public function delete(ProductGalleryImage $gallery): bool
{
    // Ambil path gambar
    $imagePath = $gallery->image_url;

    // Hapus record dari database
    $deleted = $gallery->delete();

    if (!$deleted) {
        return false;
    }

    // Hapus file dari storage
    if ($imagePath) {
        Storage::disk('public')->delete($imagePath);
    }

    return true;
}

    public function __construct()
    {
        //
    }
}
