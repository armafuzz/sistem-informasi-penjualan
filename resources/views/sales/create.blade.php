@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')

    <h2>Transaksi Penjualan</h2>
    <p class="text-muted">Buat transaksi baru</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('sales.store') }}" method="POST">

                @csrf

                <div id="items-container">

                    @foreach (old('items', [['product_id' => '', 'quantity' => 1]]) as $index => $item)

                        <div class="item-row row g-3 mb-3 align-items-end">

                            <div class="col-md-5">
                                <label class="form-label">Produk</label>

                                <select name="items[{{ $index }}][product_id]"
                                        class="form-select product-select"
                                        required>

                                    <option value="">Pilih Produk</option>

                                    @foreach ($products as $product)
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

                            <div class="col-md-2">
                                <label class="form-label">Jumlah</label>

                                <input type="number"
                                       name="items[{{ $index }}][quantity]"
                                       class="form-control quantity-input"
                                       value="{{ $item['quantity'] }}"
                                       min="1"
                                       required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Subtotal</label>

                                <input type="text"class="form-control subtotal"value="Rp0"readonly>
</div>
                            <div class="col-md-2">
                                <button type="button"class="btn btn-danger remove-item">Hapus</button>
                            </div>
                        </div>

                    @endforeach

                </div>

                <button type="button"id="add-item"class="btn btn-secondary">+ Tambah Produk</button>
                <hr>

                <div class="bg-light border rounded p-3 mb-3"><h6>Total Pembayaran</h6>
                    <h3 id="grand-total" class="text-success">Rp0</h3>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>

            </form>

        </div>
    </div>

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