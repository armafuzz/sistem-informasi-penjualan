@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

    <h2>Tambah Produk</h2>
    <p class="text-muted">Masukkan informasi produk baru</p>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('products.store') }}" method="POST">

                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- Nama Produk --}}
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control">
                </div>

                {{-- Kategori --}}
                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="category_id" class="form-select">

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
                <div class="mb-3">
                    <label class="form-label">Harga</label>

                    <input type="number"
                           name="price"
                           min="0"
                           step="0.01"
                           value="{{ old('price') }}"
                           class="form-control">
                </div>

                {{-- Stok --}}
                <div class="mb-3">
                    <label class="form-label">Stok</label>

                    <input type="number"
                           name="stock"
                           min="0"
                           value="{{ old('stock') }}"
                           class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Produk
                </button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

@endsection