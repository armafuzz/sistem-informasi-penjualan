@extends('layouts.app')

@section('title', 'Riwayat Penjualan')

@section('content')

    <h2>Riwayat Penjualan</h2>
    <p class="text-muted">Daftar seluruh transaksi penjualan</p>

    <a href="{{ route('sales.create') }}"
       class="btn btn-primary mb-3">
        + Transaksi Baru
    </a>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Invoice</th>
                            <th>Tanggal Transaksi</th>
                            <th>Jumlah Item</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

    @forelse ($sales as $sale)

        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $sale->invoice_number }}</td>

            <td>{{ $sale->transaction_date }}</td>

            <td>{{ $sale->details->sum('quantity') }}</td>

            <td>
                Rp{{ number_format($sale->total_price, 2, ',', '.') }}
            </td>

            <td>
                <a href="{{ route('sales.show', $sale->id) }}"
                   class="btn btn-info btn-sm">
                    Detail
                </a>
            </td>

        </tr>

    @empty

        <tr>
            <td colspan="6" class="text-center">
                Belum ada transaksi penjualan
            </td>
        </tr>

    @endforelse

</tbody>

                </table>

            </div>

        </div>
    </div>

@endsection