<?php

namespace App\Services\Sale;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function get()
    {
    return Sale::with('details')->latest()->get();
    }

    public function create(array $data)
    {
    return DB::transaction(function () use ($data) {

        // Membuat transaksi penjualan
        $sale = Sale::create([
            'invoice_number' => 'INV-' . Str::uuid(),
            'transaction_date' => now(),
            'total_price' => 0,
        ]);

        $total = 0;

        foreach ($data['items'] as $item) {

            // Mengambil dan mengunci record produk
            $product = Product::lockForUpdate()
                ->findOrFail($item['product_id']);

            $quantity = $item['quantity'];

            // Memeriksa ketersediaan stok
            if ($product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'stock' => 'Stok ' . $product->name
                        . ' tidak mencukupi.',
                ]);
            }

            // Menghitung harga dalam satuan 1/100 rupiah
            $price = (int) round($product->price * 100);
            $subtotal = $price * $quantity;

            // Membuat detail transaksi
            $sale->details()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
                'subtotal' => number_format(
                    $subtotal / 100, 2, '.', ''
                ),
            ]);

            // Mengurangi stok produk
            $product->decrement('stock', $quantity);

            // Menambahkan subtotal ke total transaksi
            $total += $subtotal;
        }

        // Memperbarui total harga transaksi
        $sale->update([
            'invoice_number' => 'INV-' . str_pad($sale->id, 6, '0', STR_PAD_LEFT),
            'total_price' => number_format($total / 100, 2, '.', ''),
    ]);

        return $sale->load('details');
    });
    }

    public function show(Sale $sale)
    {
    return $sale->load('details.product');
    }

    public function __construct()
    {
        //
    }
}
