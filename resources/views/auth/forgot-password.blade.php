<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - GajiPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow-sm p-4" style="width: 400px;">
        <div class="text-center mb-3">
            <h3 class="fw-bold">GajiPro</h3>
            <p class="text-muted small">Lupa password Anda? Masukkan email Anda dan kami akan mengirimkan tautan untuk mereset password.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success py-2 small">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <button type="submit" class="btn btn-dark w-100 fw-semibold mb-2">Email Password Reset Link</button>
            
            <div class="text-center">
                <a href="{{ route('login') }}" class="small text-decoration-none text-muted">Kembali ke Login</a>
            </div>
        </form>
    </div>

</body>
</html>