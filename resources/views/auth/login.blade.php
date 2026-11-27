<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penggajian</title>
    <!-- Menggunakan Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* Background gradasi biru gelap ala enterprise profesional */
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #172554 100%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

    <div class="container">
        <div class="row justify-content-center align-items-center g-4">
            
            <!-- KOLOM KIRI: Informasi Branding / Panel Estetik (Sesuai Referensi) -->
            <div class="col-lg-6 d-none d-lg-block text-white p-5 rounded-4 glass-card shadow-lg me-lg-4" style="max-width: 450px;">
                <div class="mb-4">
                    <span class="badge bg-primary px-3 py-2 mb-3 rounded-pill fw-semibold">💼 System Penggajian</span>
                    <h2 class="fw-bold fs-3 lh-sm mb-3">Kelola gaji, tunjangan, dan laporan dengan lebih rapi</h2>
                    <p class="text-white-50 small">Masuk untuk melihat ringkasan penggajian, grafik, dan aktivitas terbaru.</p>
                </div>
                
                <div class="row g-2 mt-4">
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <small class="text-white-50 d-block text-uppercase fw-bold" style="font-size: 10px;">Kinerja</small>
                            <span class="fw-semibold small">Ringkas</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <small class="text-white-50 d-block text-uppercase fw-bold" style="font-size: 10px;">Laporan</small>
                            <span class="fw-semibold small">Terstruktur</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Card Form Login Asli Anda -->
            <div class="col-lg-5 col-md-8">
                <div class="card shadow-lg border-0 p-4 rounded-4" style="background-color: #ffffff;">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark fs-4">Welcome To Penggajian! 👋</h3>
                        <p class="text-muted small mb-0">Please sign in to your Sistem Penggajian account</p>
                    </div>

                    <!-- PESAN SUKSES SETELAH REGISTER -->
                    @if(session('success'))
                        <div class="alert alert-success py-2 small text-center rounded-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- PESAN ERROR -->
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small rounded-3">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- FORM LOGIN (Fungsi & Rute Utuh Tanpa Diubah) -->
                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold text-secondary small">Email</label>
                            <input type="email" class="form-control rounded-3 py-2" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@gmail.com">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold text-secondary small">Password</label>
                            <input type="password" class="form-control rounded-3 py-2" id="password" name="password" required placeholder="••••••••">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label small text-muted" for="remember">Remember me</label>
                            </div>
                            <div>
                                <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary fw-medium">Forgot your password?</a>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2.5 rounded-3 shadow-sm mb-3">LOG IN</button>

                        <div class="text-center">
                            <span class="small text-muted">Don't have an account?</span> 
                            <a href="{{ route('register') }}" class="small text-decoration-none fw-semibold text-primary">Sign up here</a>
                        </div>
                    </form>
                </div>
                <div class="text-center mt-3 text-white-50" style="font-size: 11px;">
                    &copy; 2026 Sistem Penggajian Karyawan. All rights reserved.
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>