<aside class="w-full shrink-0 bg-slate-900 p-5 text-white md:w-64">

    <h2 class="mb-8 text-xl font-bold">
        Sales System
    </h2>

    <nav class="space-y-2">

        <a href="{{ route('dashboard') }}"
            class="block rounded-lg px-4 py-3 hover:bg-slate-700">
            Dashboard
        </a>

        <a href="{{ route('categories.index') }}"
            class="block rounded-lg px-4 py-3 hover:bg-slate-700">
            Kategori
        </a>

        <a href="{{ route('products.index') }}"
            class="block rounded-lg px-4 py-3 hover:bg-slate-700">
            Produk
        </a>

        <a href="{{ route('sales.create') }}"
            class="block rounded-lg px-4 py-3 hover:bg-slate-700">
            Transaksi
        </a>

        <a href="{{ route('sales.index') }}"
            class="block rounded-lg px-4 py-3 hover:bg-slate-700">
            Riwayat Penjualan
        </a>

    </nav>

</aside>