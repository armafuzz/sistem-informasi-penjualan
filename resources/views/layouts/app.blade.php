<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Informasi Penjualan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    @include('components.navbar')

    <div class="container-fluid">
        <div class="row">

            @include('components.sidebar')

            <main class="col-md-10 p-4">
                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>