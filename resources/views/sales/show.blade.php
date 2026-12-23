
@extends('layouts.tailwind')

@section('title', 'Detail Penjualan')

@section('content')

    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Detail Penjualan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi lengkap transaksi penjualan.
            </p>
        </div>

        <a href="{{ route('sales.index') }}"
           class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
            Kembali
        </a>
    </div>

    {{-- Informasi Transaksi --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-slate-800">
            Informasi Transaksi
        </h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

            <div>
                <p class="text-sm font-medium text-slate-500">
                    Nomor Invoice
                </p>
                <p class="mt-2 break-all font-semibold text-slate-800">
                    {{ $sale->invoice_number }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-slate-500">
                    Tanggal Transaksi
                </p>
                <p class="mt-2 font-semibold text-slate-800">
                    {{ \Carbon\Carbon::parse($sale->transaction_date)->format('d/m/Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-slate-500">
                    Total Item
                </p>
                <p class="mt-2 font-semibold text-slate-800">
                    {{ $sale->details->sum('quantity') }} item
                </p>
            </div>

        </div>

    </div>

    {{-- Detail Produk --}}
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-5">
            <h3 class="text-lg font-semibold text-slate-800">
                Produk yang Dibeli
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Daftar produk dalam transaksi ini.
            </p>
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-200">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">No</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Nama Produk</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Harga Satuan</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Jumlah</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($sale->details as $detail)

                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $detail->product?->name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                Rp{{ number_format($detail->price, 2, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $detail->quantity }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">
                                Rp{{ number_format($detail->subtotal, 2, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Tidak ada detail transaksi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Total Pembayaran --}}
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-blue-100 bg-blue-50 p-5">
            <div>
                <p class="text-sm font-medium text-slate-600">
                    Total Pembayaran
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    Total keseluruhan transaksi.
                </p>
            </div>

            <h3 class="text-2xl font-bold text-blue-700">
                Rp{{ number_format($sale->total_price, 2, ',', '.') }}
            </h3>
        </div>

    </div>

@endsection
