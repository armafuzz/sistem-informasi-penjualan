
@extends('layouts.tailwind')

@section('title', 'Transaksi Penjualan')

@section('content')

    {{-- Header Halaman --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Transaksi Penjualan
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Buat transaksi penjualan baru dengan memilih produk.
        </p>
    </div>

    {{-- Notifikasi Berhasil --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi Validasi --}}
    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Terjadi kesalahan:</p>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Form Transaksi --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <form action="{{ route('sales.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <h3 class="text-lg font-semibold text-slate-800">
                    Daftar Produk
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Pilih produk dan masukkan jumlah pembelian.
                </p>
            </div>

            {{-- Daftar Item --}}
            <div id="items-container" class="space-y-4">

                @foreach(old('items', [['product_id' => '', 'quantity' => 1]]) as $index => $item)

                    <div class="item-row grid grid-cols-1 items-end gap-4 rounded-lg border border-slate-200 bg-slate-50 p-4 md:grid-cols-12">

                        {{-- Produk --}}
                        <div class="min-w-0 md:col-span-5">
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Produk
                            </label>

                            <select name="items[{{ $index }}][product_id]"
                                    class="product-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    required>

                                <option value="">Pilih Produk</option>

                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                            @selected($item['product_id'] == $product->id)>
                                        {{ $product->name }}
                                        - Rp{{ number_format($product->price, 0, ',', '.') }}
                                        - Stok: {{ $product->stock }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- Jumlah --}}
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Jumlah
                            </label>

                            <input type="number"
                                   name="items[{{ $index }}][quantity]"
                                   value="{{ $item['quantity'] }}"
                                   min="1"
                                   required
                                   class="quantity-input w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        </div>

                        {{-- Subtotal --}}
                        <div class="md:col-span-3">
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Subtotal
                            </label>

                            <input type="text"
                                   value="Rp0"
                                   readonly
                                   class="subtotal w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2.5 text-sm font-medium text-slate-700">
                        </div>

                        {{-- Hapus --}}
                        <div class="md:col-span-2">
                            <button type="button"
                                    class="remove-item w-full cursor-pointer rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-50">
                                Hapus
                            </button>
                        </div>

                    </div>

                @endforeach

            </div>

            {{-- Tambah Produk --}}
            <button type="button"
                    id="add-item"
                    class="mt-4 inline-flex cursor-pointer items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-medium text-blue-700 transition hover:bg-blue-100">
                + Tambah Produk
            </button>

            <hr class="my-6 border-slate-200">

            {{-- Total Pembayaran --}}
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-blue-100 bg-blue-50 p-5">
                <div>
                    <p class="text-sm font-medium text-slate-600">
                        Total Pembayaran
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Total keseluruhan produk yang dipilih.
                    </p>
                </div>

                <h3 id="grand-total"
                    class="text-2xl font-bold text-blue-700">
                    Rp0
                </h3>
            </div>

            {{-- Tombol Simpan --}}
            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('sales.index') }}"
                   class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="cursor-pointer rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700">
                    Simpan Transaksi
                </button>
            </div>

        </form>

    </div>

    {{-- JavaScript --}}
    <script>
        const container = document.getElementById('items-container');
        const addButton = document.getElementById('add-item');

        // Format harga menjadi Rupiah
        function formatRupiah(value) {
            return 'Rp' + value.toLocaleString('id-ID');
        }

        // Menghitung subtotal dan total harga
        function calculateTotal() {

            let grandTotal = 0;

            const rows = container.querySelectorAll('.item-row');

            rows.forEach((row) => {

                const select = row.querySelector('.product-select');
                const selectedOption = select.options[select.selectedIndex];

                const price = Number(selectedOption?.dataset.price || 0);

                const quantity = Math.max(
                    0,
                    Number(row.querySelector('.quantity-input').value) || 0
                );

                const subtotal = price * quantity;

                row.querySelector('.subtotal').value =
                    formatRupiah(subtotal);

                grandTotal += subtotal;

            });

            document.getElementById('grand-total').textContent =
                formatRupiah(grandTotal);
        }

        // Mengatur ulang index produk
        function updateIndexes() {

            const rows = container.querySelectorAll('.item-row');

            rows.forEach((row, index) => {

                row.querySelector('.product-select').name =
                    `items[${index}][product_id]`;

                row.querySelector('.quantity-input').name =
                    `items[${index}][quantity]`;

            });
        }

        // Menambahkan produk
        addButton.addEventListener('click', function () {

            const firstRow = container.querySelector('.item-row');

            const newRow = firstRow.cloneNode(true);

            newRow.querySelector('.product-select').value = '';
            newRow.querySelector('.quantity-input').value = 1;

            container.appendChild(newRow);

            updateIndexes();
            calculateTotal();
        });

        // Menghapus produk
        container.addEventListener('click', function (event) {

            if (event.target.classList.contains('remove-item')) {

                const rows = container.querySelectorAll('.item-row');

                if (rows.length > 1) {

                    event.target.closest('.item-row').remove();

                    updateIndexes();
                    calculateTotal();
                }
            }
        });

        // Menghitung ulang ketika produk diganti
        container.addEventListener('change', calculateTotal);

        // Menghitung ulang ketika jumlah diubah
        container.addEventListener('input', calculateTotal);

        // Menghitung total saat halaman pertama dibuka
        calculateTotal();

    </script>

@endsection
