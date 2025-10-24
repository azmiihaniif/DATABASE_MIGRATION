<!-- resources/views/header.blade.php -->
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient-custom shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <span class="fs-2 me-2">🚀</span>
            <span class="fw-bold title-white">Sistem Pendaftaran Pengguna</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>

                @auth
                <!-- Logout form -->
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link" style="display: inline; padding: 0; color: #ffffff; font-weight: bold;">
                            Logout
                        </button>
                    </form>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<style>
.bg-gradient-custom {
    background: linear-gradient(90deg, #5c90ff 0%, #f791c4 100%);
}

.title-white {
    color: #ffffff;
    font-weight: bold;
    letter-spacing: 0.5px;
}

.nav-link {
    font-weight: bold;
    color: #ffffff !important;
    transition: 0.3s;
}

.nav-link:hover {
    color: #ffe4f2 !important;
}

.btn-link:hover {
    text-decoration: none;
}
</style>
