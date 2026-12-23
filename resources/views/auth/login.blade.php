<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Informasi Penjualan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-8 shadow-lg">

        {{-- Judul --}}
        <div class="mb-6 text-center">

            <h1 class="text-2xl font-bold text-slate-800">
                Sales System
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Masuk ke Sistem Informasi Penjualan.
            </p>

        </div>

        {{-- Form Login --}}
        <form action="{{ route('login.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            {{-- Email --}}
            <div>
                <label for="email"
                       class="mb-2 block text-sm font-medium">
                    Email
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       autocomplete="username"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-3">

                @error('email')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password"
                       class="mb-2 block text-sm font-medium">
                    Password
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Masukkan password"
                       autocomplete="current-password"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-3">

                @error('password')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Tombol Login --}}
            <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-blue-900 px-4 py-3 font-medium text-white hover:bg-blue-800">
                Login
            </button>

        </form>

    </div>

</body>

</html>