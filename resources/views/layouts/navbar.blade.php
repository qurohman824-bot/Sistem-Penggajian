<nav class="navbar navbar-expand navbar-light bg-white px-4 shadow-sm">
    <div class="container-fluid">
        <!-- Judul / Nama Halaman di sebelah kiri (opsional) -->
        <span class="navbar-brand mb-0 h6 text-secondary">Sistem Penggajian</span>

        <!-- Menu di sebelah kanan (Tombol Logout) -->
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link text-danger text-decoration-none fw-semibold p-0">
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>