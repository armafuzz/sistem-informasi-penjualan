
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Informasi Penjualan')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="min-h-screen md:flex">

        {{-- Sidebar --}}
        @include('components.tailwind.sidebar')

        {{-- Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Navbar --}}
            <header class="sticky top-0 z-20 flex flex-wrap items-center justify-between gap-3 border-b border-blue-800 bg-blue-700 px-4 py-4 text-white shadow-sm sm:px-6">

                <div>
                    <h1 class="text-base font-bold sm:text-lg">
                        Sistem Informasi Penjualan
                    </h1>
                    <p class="mt-0.5 text-xs text-blue-100">
                        Manajemen data dan transaksi penjualan
                    </p>
                </div>

                @auth
                    <div class="flex items-center gap-3">

                        {{-- Nama Pengguna --}}
                        <div class="hidden text-right sm:block">
                            <p class="text-xs text-blue-100">
                                Login sebagai
                            </p>
                            <p class="text-sm font-semibold">
                                {{ auth()->user()->name }}
                            </p>
                        </div>

                        {{-- Logout --}}
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="cursor-pointer rounded-lg border border-red-400 bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                                Logout
                            </button>
                        </form>

                    </div>
                @endauth

            </header>

            {{-- Halaman --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="border-t border-slate-200 bg-white px-6 py-4 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} Sistem Informasi Penjualan.
                All rights reserved.
            </footer>

        </div>

    </div>

</body>
</html>
