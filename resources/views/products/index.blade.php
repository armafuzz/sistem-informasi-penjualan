@extends('layouts.tailwind')

@section('title', 'Produk')

@section('content')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Data Produk</h2>
        <p class="mt-1 text-sm text-slate-500">
            Kelola data produk.
        </p>
    </div>

    <a href="{{ route('products.create') }}"
       class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
        + Tambah Produk
    </a>
</div>

    {{-- Notifikasi --}}
    @if(session('success'))
       <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    
{{-- Pencarian dan Filter Kategori --}}
<form action="{{ route('products.index') }}"
      method="GET"
      class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_auto_auto_auto]">

    {{-- Input Pencarian --}}
    <input type="text"
           name="search"
           value="{{ $search ?? '' }}"
           placeholder="Cari nama produk..."
           class="min-w-0 w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

    {{-- Filter Kategori --}}
    <select name="category_id"
            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

        <option value="">Semua Kategori</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(($categoryId ?? null) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach

    </select>

    {{-- Tombol Cari --}}
    <button type="submit"
            class="cursor-pointer rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
        Cari
    </button>

    {{-- Tombol Reset --}}
    <a href="{{ route('products.index') }}"
       class="rounded-lg border border-slate-300 bg-white px-5 py-2 text-center text-sm font-medium text-slate-700 transition hover:bg-slate-50">
        Reset
    </a>

</form>


    {{-- Tabel Produk --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-3">No</th>
                    <th class="px-5 py-3">Gambar</th>
                    <th class="px-5 py-3">Nama Produk</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Harga</th>
                    <th class="px-5 py-3">Stok</th>
                    <th class="px-5 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-200">

                @forelse($products as $product)

                    <tr class="hover:bg-slate-50">

                        <td class="px-5 py-4">{{ $products->firstItem() + $loop->index }}</td>

                        <td class="px-5 py-4">
                            @if($product->mainImage)

                                <img
                                    src="{{ asset('storage/' . $product->mainImage->image_url) }}"
                                    alt="{{ $product->name }}"
                                    class="h-16 w-16 rounded-lg object-cover"
                                >

                            @else
                                <span class="text-slate-400">Tidak ada gambar</span>
                            @endif
                        </td>

                        <td class="px-5 py-4 font-medium">{{ $product->name }}</td>

                        <td class="px-5 py-4">{{ $product->category?->name ?? '-' }}</td>

                        <td class="px-5 py-4">Rp{{ number_format($product->price, 0, ',', '.') }}</td>

                        <td class="px-5 py-4">{{ $product->stock }}</td>

                        <td class="px-5 py-4">

                            <div class="flex gap-2">

                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="rounded-lg bg-amber-100 px-3 py-2 text-amber-700">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="cursor-pointer rounded-lg bg-red-100 px-3 py-2 text-red-700">Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                        class="p-6 text-center text-slate-500">Belum ada produk.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

         <div class="border-t border-slate-100 px-5 py-4"> {{ $products->links() }}</div>

    </div>

@endsection