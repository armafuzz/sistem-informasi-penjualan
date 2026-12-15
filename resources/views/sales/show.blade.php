@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')

    <h2>Detail Penjualan</h2>
    <p class="text-muted">Informasi transaksi penjualan</p>

    <a href="{{ route('sales.index') }}"
       class="btn btn-secondary mb-3">
        Kembali
    </a>

    {{-- Informasi transaksi --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <p>
                <strong>Nomor Invoice:</strong>
                {{ $sale->invoice_number }}
            </p>

            <p>
                <strong>Tanggal Transaksi:</strong>
                {{ $sale->transaction_date }}
            </p>

            <p>
                <strong>Total Item:</strong>
                {{ $sale->details->sum('quantity') }}
            </p>

        </div>
    </div>

    {{-- Detail produk --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <h5>Produk yang Dibeli</h5>

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($sale->details as $detail)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $detail->product?->name ?? '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format($detail->price, 2, ',', '.') }}
                                </td>

                                <td>{{ $detail->quantity }}</td>

                                <td>
                                    Rp{{ number_format($detail->subtotal, 2, ',', '.') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak ada detail transaksi
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="text-end mt-3">
                <h6>Total Pembayaran</h6>

                <h3 class="text-success">
                    Rp{{ number_format($sale->total_price, 2, ',', '.') }}
                </h3>
            </div>

        </div>
    </div>

@endsection