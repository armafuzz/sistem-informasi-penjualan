
@extends('layouts.tailwind')

@section('title', 'Edit Produk')

@section('content')

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Edit Produk</h2>
        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi dan gambar produk.
        </p>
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

    {{-- Error Validasi --}}
    @if($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI PRODUK --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-slate-800">
            Informasi Produk
        </h3>

        <form action="{{ route('products.update', $product->id) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Nama Produk --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Nama Produk
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

            {{-- Kategori --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Kategori
                </label>

                <select name="category_id"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Harga dan Stok --}}
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Harga
                    </label>

                    <input type="number"
                           name="price"
                           min="0"
                           step="0.01"
                           value="{{ old('price', $product->price) }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Stok
                    </label>

                    <input type="number"
                           name="stock"
                           min="0"
                           value="{{ old('stock', $product->stock) }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex flex-wrap gap-3">

                <button type="submit"
                        class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                    Simpan Perubahan
                </button>

                <a href="{{ route('products.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    Kembali
                </a>

            </div>

        </form>

    </div>

    {{-- GAMBAR UTAMA PRODUK --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-slate-800">
            Gambar Utama Produk
        </h3>

        @if($product->mainImage)

            {{-- Preview Gambar --}}
            <img src="{{ asset('storage/' . $product->mainImage->image_url) }}"
                 alt="{{ $product->name }}"
                 class="mb-4 h-40 w-40 rounded-xl border border-slate-200 object-cover">

            {{-- Form Ganti Gambar --}}
            <form action="{{ route('products.main-image.update', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Pilih Gambar Baru
                </label>

                <input type="file"
                       name="image"
                       accept="image/*"
                       required
                       class="mb-4 w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-medium hover:file:bg-slate-200">

                <button type="submit"
                        class="cursor-pointer rounded-lg bg-amber-50 px-4 py-2 text-sm font-medium text-amber-700 transition hover:bg-amber-100">
                    Ganti Gambar
                </button>

            </form>

            {{-- Form Hapus Gambar --}}
            <form action="{{ route('products.main-image.destroy', $product->id) }}"
                  method="POST"
                  class="mt-3"
                  onsubmit="return confirm('Yakin ingin menghapus gambar utama?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="cursor-pointer rounded-lg bg-red-50 px-4 py-2 text-sm font-medium text-red-700 transition hover:bg-red-100">
                    Hapus Gambar
                </button>

            </form>

        @else

            <p class="mb-4 text-sm text-slate-500">
                Belum ada gambar utama.
            </p>

            {{-- Form Upload Gambar --}}
            <form action="{{ route('products.main-image.store', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <input type="file"
                       name="image"
                       accept="image/*"
                       required
                       class="mb-4 w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-medium hover:file:bg-slate-200">

                <button type="submit"
                        class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                    Upload Gambar
                </button>

            </form>

        @endif

    </div>

    {{-- GALERI PRODUK --}}
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-slate-800">
            Galeri Produk
        </h3>

        {{-- Daftar Gambar Galeri --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

            @forelse($product->galleries as $gallery)

                <div class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white">

                    <img src="{{ asset('storage/' . $gallery->image_url) }}"
                         alt="{{ $product->name }}"
                         class="h-44 w-full object-cover">

                    <div class="space-y-3 p-4">

                        {{-- Ganti Gambar Galeri --}}
                        <form action="{{ route('products.galleries.update', [$product->id, $gallery->id]) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <input type="file"
                                   name="image"
                                   accept="image/*"
                                   required
                                   class="mb-3 w-full rounded-lg border border-slate-300 p-2 text-xs file:mr-2 file:cursor-pointer file:rounded-lg file:border-0 file:bg-slate-100 file:px-2 file:py-2 file:text-xs file:font-medium hover:file:bg-slate-200">

                            <button type="submit"
                                    class="w-full cursor-pointer rounded-lg bg-amber-50 px-3 py-2 text-sm font-medium text-amber-700 transition hover:bg-amber-100">
                                Ganti Gambar
                            </button>

                        </form>

                        {{-- Hapus Gambar Galeri --}}
                        <form action="{{ route('products.galleries.destroy', [$product->id, $gallery->id]) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus gambar galeri ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="w-full cursor-pointer rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 transition hover:bg-red-100">
                                Hapus Gambar
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <p class="col-span-full py-5 text-center text-sm text-slate-500">
                    Belum ada gambar galeri.
                </p>

            @endforelse

        </div>

        {{-- Upload Galeri --}}
        <div class="border-t border-slate-200 pt-5">

            <form action="{{ route('products.galleries.store', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Tambah Gambar Galeri
                </label>

                <input type="file"
                       name="image"
                       accept="image/*"
                       required
                       class="mb-4 w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-medium hover:file:bg-slate-200">

                <button type="submit"
                        class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                    Upload Galeri
                </button>

            </form>

        </div>

    </div>

@endsection
