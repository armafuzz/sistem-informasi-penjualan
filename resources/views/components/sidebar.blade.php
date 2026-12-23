
<aside class="w-full shrink-0 border-b border-slate-200 bg-white p-4 md:min-h-screen md:w-64 md:border-b-0 md:border-r md:p-5">

    {{-- Logo / Nama Aplikasi --}}
    <div class="mb-8 border-b border-slate-100 pb-5">
        <h2 class="text-xl font-bold text-blue-700">
            Penjualan
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            Sistem Informasi Penjualan
        </p>
    </div>

    {{-- Menu Utama --}}
    <div>
        <h6 class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
            Menu Utama
        </h6>

        <nav class="flex flex-col gap-1">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="rounded-lg px-3 py-2.5 text-sm font-medium transition
               {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                Dashboard
            </a>

            {{-- Kategori --}}
            <a href="{{ route('categories.index') }}"
               class="rounded-lg px-3 py-2.5 text-sm font-medium transition
               {{ request()->routeIs('categories.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                Kategori
            </a>

            {{-- Produk --}}
            <a href="{{ route('products.index') }}"
               class="rounded-lg px-3 py-2.5 text-sm font-medium transition
               {{ request()->routeIs('products.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                Produk
            </a>

            {{-- Transaksi --}}
            <a href="{{ route('sales.create') }}"
               class="rounded-lg px-3 py-2.5 text-sm font-medium transition
               {{ request()->routeIs('sales.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                Transaksi
            </a>

            {{-- Riwayat Penjualan --}}
            <a href="{{ route('sales.index') }}"
               class="rounded-lg px-3 py-2.5 text-sm font-medium transition
               {{ request()->routeIs('sales.index', 'sales.show') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-800' }}">
                Riwayat Penjualan
            </a>

        </nav>
    </div>

</aside>
