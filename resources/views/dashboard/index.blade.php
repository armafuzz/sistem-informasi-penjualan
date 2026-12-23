
@extends('layouts.tailwind')

@section('title', 'Dashboard')

@section('content')

    {{-- Header Dashboard --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Dashboard
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Ringkasan sistem informasi penjualan.
        </p>
    </div>

    {{-- Ringkasan Data --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <x-dashboard-card
            label="Total Kategori"
            :value="$summary['total_categories']"
        />

        <x-dashboard-card
            label="Total Produk"
            :value="$summary['total_products']"
        />

        <x-dashboard-card
            label="Total Transaksi"
            :value="$summary['total_sales']"
        />

        <x-dashboard-card
            label="Total Penjualan"
            :value="'Rp' . number_format($summary['total_revenue'], 2, ',', '.')"
        />

    </div>

@endsection
