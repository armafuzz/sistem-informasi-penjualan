<aside class="col-md-2 bg-white border-end min-vh-100 p-3">

    <h6 class="text-secondary mb-3">MENU UTAMA</h6>

    <div class="nav flex-column">
        <a href="{{ route('dashboard') }}" class="nav-link text-dark">
            Dashboard
        </a>

       <a href="{{ route('categories.index') }}"class="nav-link text-dark">Kategori</a>

        <a href="{{ route('products.index') }}"
         class="nav-link text-dark">Produk</a>

        <a href="{{ route('sales.create') }}"
        class="nav-link text-dark">Transaksi</a>

        <a href="{{ route('sales.index') }}" class="nav-link text-dark">Riwayat Penjualan</a>
    </div>

</aside>