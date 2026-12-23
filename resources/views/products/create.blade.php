
@extends('layouts.tailwind')

@section('title', 'Tambah Produk')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Tambah Produk
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Masukkan informasi produk baru
        </p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <form action="{{ route('products.store') }}" method="POST">

            @csrf

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
                    @foreach ($errors->all() as $error)
                        <div class="text-sm">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Nama Produk --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nama Produk
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama produk"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            {{-- Kategori --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Kategori
                </label>

                <select
                    name="category_id"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                    <option value="">Pilih Kategori</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Harga --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Harga
                </label>

                <input
                    type="number"
                    name="price"
                    min="0"
                    step="0.01"
                    value="{{ old('price') }}"
                    placeholder="Masukkan harga produk"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            {{-- Stok --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Stok
                </label>

                <input
                    type="number"
                    name="stock"
                    min="0"
                    value="{{ old('stock') }}"
                    placeholder="Masukkan jumlah stok"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            {{-- Buttons --}}
            <div class="flex items-center gap-3 pt-4 border-t border-slate-200">

                <button
                    type="submit"
                    class="px-5 py-2.5 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition"
                >
                    Simpan Produk
                </button>

                <a
                    href="{{ route('products.index') }}"
                    class="px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
