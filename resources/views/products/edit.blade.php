@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

    <h2>Edit Produk</h2>
    <p class="text-muted">Perbarui informasi produk</p>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('products.update', $product->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $product->name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="category_id" class="form-select">

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) == $category->id)>

                                {{ $category->name }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>

                    <input type="number"
                           name="price"
                           min="0"
                           step="0.01"
                           class="form-control"
                           value="{{ old('price', $product->price) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>

                    <input type="number"
                           name="stock"
                           min="0"
                           class="form-control"
                           value="{{ old('stock', $product->stock) }}">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

            <div class="card shadow-sm mt-4">
         <div class="card-body">

        <h5>Gambar Utama Produk</h5>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($product->mainImage)

            <img src="{{ asset('storage/' . $product->mainImage->image_url) }}"
                 width="150"
                 class="rounded mb-3"
                 alt="{{ $product->name }}">

            
            <form action="{{ route('products.main-image.update', $product->id) }}"
                method="POST"
                enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Pilih Gambar Baru</label>

                <input type="file"name="image"class="form-control"accept="image/*"required>

            @error('image')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <button type="submit" class="btn btn-warning">
            Ganti Gambar
        </button>

    </form>

        <form action="{{ route('products.main-image.destroy', $product->id) }}"
            method="POST"
            class="mt-2"
            onsubmit="return confirm('Yakin ingin menghapus gambar utama?')">

    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger">Hapus Gambar</button>

</form>

        @else

            <p class="text-muted">Belum ada gambar utama.</p>

            <form action="{{ route('products.main-image.store', $product->id) }}"method="POST"enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label class="form-label">Pilih Gambar</label>

                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*"
                           required>

                    @error('image')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                <button type="submit" class="btn btn-primary">
                    Upload Gambar
                </button>

            </form>

         @endif

            </div>
         </div>

         <div class="card shadow-sm mt-4">
    <div class="card-body">

        <h5>Galeri Produk</h5>

        {{-- Menampilkan gambar galeri --}}
        <div class="row g-3 mb-4">

           @forelse ($product->galleries as $gallery)

    <div class="col-md-3">

        {{-- Gambar galeri --}}
        <img src="{{ asset('storage/' . $gallery->image_url) }}"
             class="img-fluid rounded border mb-2"
             alt="{{ $product->name }}">

        {{-- Form ganti gambar --}}
        <form action="{{ route('products.galleries.update', [$product->id, $gallery->id]) }}"method="POST"enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <input type="file"name="image"class="form-control form-control-sm mb-2"accept="image/*"required>

            <button type="submit"class="btn btn-warning btn-sm w-100">Ganti Gambar</button>

        </form>

        {{-- Form hapus gambar --}}
        <form action="{{ route('products.galleries.destroy', [$product->id, $gallery->id]) }}"method="POST"class="mt-2"onsubmit="return confirm('Yakin ingin menghapus gambar galeri ini?')">

            @csrf
            @method('DELETE')

            <button type="submit"class="btn btn-danger btn-sm w-100">Hapus Gambar</button>

        </form>

    </div>

@empty

    <p class="text-muted">Belum ada gambar galeri.</p>

    @endforelse
        </div>

        {{-- Form upload galeri --}}
        <form action="{{ route('products.galleries.store', $product->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">
                    Tambah Gambar Galeri
                </label>

                <input type="file"
                       name="image"
                       class="form-control"
                       accept="image/*"
                       required>

                @error('image')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Upload Galeri
            </button>

             </form>

        </div>
    </div>

        </div>
    </div>

@endsection