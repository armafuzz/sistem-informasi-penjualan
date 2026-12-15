<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Services\Sale\SaleService;
use App\Services\Product\ProductService;
use App\Http\Requests\Sale\SaleStoreRequest;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    protected SaleService $saleService;

    public function index()
    {
    $sales = $this->saleService->get();

    return view('sales.index', compact('sales'));
    }

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

    public function create(ProductService $productService)
    {
        $products = $productService->get();

        return view('sales.create', compact('products'));
    }

    public function store(SaleStoreRequest $request)
    {
        $this->saleService->create(
            $request->validated()
        );

        return redirect()
            ->route('sales.create')
            ->with('success', 'Transaksi berhasil dibuat.');
    }

    public function show(Sale $sale)
    {
    $sale = $this->saleService->show($sale);

    return view('sales.show', compact('sale'));
    }
}
