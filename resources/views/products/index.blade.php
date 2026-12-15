@extends('layouts.app')

@section('title', 'Produk')

@section('content')

    <h2>Data Produk</h2>
    <p class="text-muted">Kelola data produk</p>

    <a href="{{ route('products.create') }}"
       class="btn btn-primary mb-3">
        + Tambah Produk
    </a>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($products as $product)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if ($product->mainImage)
                                        <img
                                            src="{{ asset('storage/' . $product->mainImage->image_url) }}"
                                            width="70"
                                            class="rounded"
                                            alt="{{ $product->name }}">
                                    @else
                                        <span class="text-muted">
                                            Tidak ada gambar
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $product->name }}</td>

                                <td>
                                    {{ $product->category?->name ?? '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $product->stock }}</td>

                                {{-- Kolom aksi --}}
                                <td>

                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada produk
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

@endsection