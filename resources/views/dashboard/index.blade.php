@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h2 class="mb-1">Dashboard</h2>
    <p class="text-muted">Ringkasan sistem penjualan</p>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Kategori</h6>
                    <h3>{{ $summary['total_categories'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Produk</h6>
                    <h3>{{ $summary['total_products'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Transaksi</h6>
                    <h3>{{ $summary['total_sales'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Penjualan</h6>
                    <h4>
                        Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

@endsection     