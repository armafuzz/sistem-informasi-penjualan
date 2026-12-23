
@extends('layouts.tailwind')

@section('title', 'Riwayat Penjualan')

@section('content')

    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Riwayat Penjualan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftar seluruh transaksi penjualan yang telah dilakukan.
            </p>
        </div>

        <a href="{{ route('sales.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700">
            <span>+</span>
            Transaksi Baru
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Penjualan --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">
                            No
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">
                            Nomor Invoice
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">
                            Tanggal Transaksi
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">
                            Total Penjualan
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($sales as $sale)

                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $loop->iteration }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">
                                {{ $sale->invoice_number }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($sale->transaction_date)->format('d/m/Y H:i') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">
                                Rp{{ number_format($sale->total_price, 2, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a href="{{ route('sales.show', $sale->id) }}"
                                   class="inline-flex items-center rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <p class="font-medium text-slate-600">
                                    Belum ada transaksi penjualan.
                                </p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Transaksi yang dibuat akan muncul di halaman ini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

@endsection
