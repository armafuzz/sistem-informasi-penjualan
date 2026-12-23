
@extends('layouts.tailwind')

@section('title', 'Kategori')

@section('content')

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Data Kategori</h2>
        <p class="mt-1 text-sm text-slate-500">
            Kelola kategori produk.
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

    {{-- Form Tambah Kategori --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-slate-800">
            Tambah Kategori
        </h3>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Nama Kategori
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama kategori"
                class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                required
            >

            <button type="submit"
                class="mt-4 cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                + Tambah Kategori
            </button>

        </form>

    </div>

    {{-- Tabel Kategori --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">

        <table class="w-full min-w-[500px] text-left text-sm">

            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="w-20 px-5 py-3 font-semibold">No</th>
                    <th class="px-5 py-3 font-semibold">Nama Kategori</th>
                    <th class="w-48 px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-200">

                @forelse($categories as $category)

                    <tr class="transition hover:bg-slate-50">

                        <td class="px-5 py-4 text-slate-500">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-5 py-4 font-medium text-slate-700">
                            {{ $category->name }}
                        </td>

                        <td class="px-5 py-4">

                            <div class="flex gap-2">

                                <a href="{{ route('categories.edit', $category) }}"
                                    class="rounded-lg bg-amber-50 px-3 py-2 text-sm font-medium text-amber-700 transition hover:bg-amber-100">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('categories.destroy', $category) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus kategori ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="cursor-pointer rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 transition hover:bg-red-100"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="p-6 text-center text-sm text-slate-500">
                            Belum ada kategori.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

@endsection
