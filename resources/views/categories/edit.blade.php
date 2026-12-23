
@extends('layouts.tailwind')

@section('title', 'Edit Kategori')

@section('content')

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Edit Kategori</h2>
        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi kategori produk.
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

    {{-- Form Edit Kategori --}}
    <div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-slate-800">
            Informasi Kategori
        </h3>

        <form action="{{ route('categories.update', $category) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Nama Kategori --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Masukkan nama kategori"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    required
                >

                @error('name')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-wrap gap-3">

                <button
                    type="submit"
                    class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700"
                >
                    Simpan Perubahan
                </button>

                <a href="{{ route('categories.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    Kembali
                </a>

            </div>

        </form>

    </div>

@endsection
