<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Penggajian</title>
    <!-- Menggunakan Bootstrap 5 lewat CDN agar praktis -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    
    <div class="d-flex">
        <!-- Panggil file sidebar -->
        @include('layouts.sidebar')

        <!-- Area Konten Utama -->
        <div class="d-flex flex-column flex-grow-1" style="min-height: 100vh;">
            
            <!-- Panggil file navbar -->
            @include('layouts.navbar')

            <!-- Area di mana konten dari halaman lain (seperti form/tabel) akan dimunculkan -->
            <main class="container-fluid p-4">
                @yield('content')
            </main>

            <!-- Panggil file footer -->
            @include('layouts.footer')
            
        </div>
    </div>

    <!-- Script Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>