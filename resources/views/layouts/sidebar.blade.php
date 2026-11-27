<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 250px; min-height: 100vh;">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold">Sistem Penggajian</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-1">
            <a href="/" class="nav-link text-white {{ request()->is('/') ? 'bg-primary' : '' }}">
                Dashboard
            </a>
        </li>
        <li class="mb-1">
            <a href="{{ route('jabatan.index') }}" class="nav-link text-white {{ request()->is('jabatan*') ? 'bg-primary' : '' }}">
                Data Jabatan
            </a>
        </li>
        <li class="mb-1">
            <a href="{{ route('pegawai.index') }}" class="nav-link text-white {{ request()->is('pegawai*') ? 'bg-primary' : '' }}">
                Data Pegawai
            </a>
        </li>
        <li class="mb-1">
            <a href="{{ route('penggajian.index') }}" class="nav-link text-white {{ request()->is('penggajian*') ? 'bg-primary' : '' }}">
                Data Penggajian
            </a>
        </li>
    </ul>
    <hr>
    
    <!-- Bagian Profil Admin di Bawah Sidebar -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none">
            <strong>Admin</strong>
        </a>
    </div>
</div>