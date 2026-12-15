<?php

namespace App\Services\ProductMainImage;

use App\Models\Product;
use App\Models\ProductMainImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductMainImageService
{
        public function create(
            Product $product,
            UploadedFile $image
        ): ProductMainImage {

        // Periksa apakah produk sudah memiliki gambar utama
        if ($product->mainImage()->exists()) {
            throw ValidationException::withMessages([
                'image' => 'Produk sudah memiliki gambar utama.',
            ]);
        }

        // Simpan file gambar
        $imagePath = $image->store('products', 'public');

        if (!$imagePath) {
            throw new \RuntimeException(
                'Gagal menyimpan gambar.'
            );
        }

        try {
            // Simpan referensi gambar ke database
            return $product->mainImage()->create([
                'image_url' => $imagePath,
            ]);

        } catch (\Throwable $e) {

            // Hapus file jika penyimpanan database gagal
            Storage::disk('public')->delete($imagePath);

            throw $e;
        }
    }

        public function update(
        Product $product,
        UploadedFile $image,
        bool $deleteOldImage = true
    ):  ProductMainImage {

        // Ambil record gambar utama
        $mainImage = $product->mainImage()->firstOrFail();

        // Simpan path gambar lama
        $oldImage = $mainImage->image_url;

        // Simpan gambar baru
        $newImage = $image->store('products', 'public');

        // Pastikan penyimpanan berhasil
        if (!$newImage) {
            throw new \RuntimeException('Gagal menyimpan gambar baru.');
    }

         try {

            // Update referensi gambar pada database
            if (!$mainImage->update([
                'image_url' => $newImage,
            ])) {
                throw new \RuntimeException('Gagal memperbarui gambar utama.');
        }

    } catch (\Throwable $e) {

        // Hapus gambar baru jika update gagal
        Storage::disk('public')->delete($newImage);
        throw $e;
    }

         // Hapus gambar lama jika diizinkan
        if ($deleteOldImage && $oldImage && $oldImage !== $newImage) {
            Storage::disk('public')->delete($oldImage);
    }

        return $mainImage;
    }
        public function delete(Product $product): bool
    {
            // Ambil data gambar utama
            $mainImage = $product->mainImage()->firstOrFail();

            // Simpan path gambar
            $imagePath = $mainImage->image_url;

            // Hapus data gambar utama dari database
            $deleted = $mainImage->delete();

            if (!$deleted) {
            return false;
    }

             // Hapus file gambar dari storage
            if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
    }

        return true;
    }
}
