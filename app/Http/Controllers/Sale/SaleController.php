<?php

namespace App\Http\Controllers\Sale;

use App\Models\Sale;
use App\Http\Controllers\Controller;
use App\Services\Sale\SaleService;
use App\Http\Requests\Sale\SaleStoreRequest;

class SaleController extends Controller
{
    protected SaleService $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

    // Mengambil seluruh transaksi
    public function index()
    {
        return response()->json([
            'message' => 'Data transaksi berhasil diambil.',
            'data' => $this->saleService->get(),
        ], 200);
    }

    // Membuat transaksi penjualan
    public function store(SaleStoreRequest $request)
    {
        $sale = $this->saleService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Transaksi berhasil dibuat.',
            'data' => $sale,
        ], 201);
    }

    public function show(Sale $sale)
    {
        return response()->json([
            'message' => 'Detail transaksi berhasil diambil.',
            'data' => $this->saleService->show($sale),
        ], 200);
    }
}