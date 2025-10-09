<!-- ========================= -->
<!-- NAVBAR ATAS: Logo + Search + User + Cart -->
<!-- ========================= -->
<nav class="navbar py-3" style="background-color: #e3f2fd; box-shadow: 0 1px 5px rgba(0,0,0,0.05); transition: all 0.3s ease;">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- Logo -->
        <a class="navbar-brand fw-bold text-primary fs-4 hover-zoom" href="{{ route('dashboard') }}">
            NovelKu
        </a>

        <!-- Search Bar -->
        <form class="d-flex mx-auto" style="width: 50%;">
            <input class="form-control me-2 rounded-pill" type="search" placeholder="Cari buku novel..." aria-label="Search">
            <button class="btn btn-primary rounded-pill px-4" type="submit">Cari</button>
        </form>

        <!-- User & Cart Section -->
        <div class="d-flex align-items-center gap-3">

            <!-- User Card -->
            <div class="card border-0 shadow-sm px-3 py-2 d-flex align-items-center hover-zoom"
                 style="border-radius: 50px; transition: all 0.3s ease;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-circle text-primary fs-4"></i>
                    <div>
                        <small class="text-muted">Selamat Datang,</small><br>
                        <span class="fw-semibold text-primary">Pengunjung</span>
                    </div>
                </div>
            </div>

            <!-- Cart Icon -->
            <div class="card border-0 shadow-sm px-3 py-2 hover-zoom"
                 style="border-radius: 50%; cursor:pointer; transition: all 0.3s ease;">
                <i class="bi bi-cart3 text-primary fs-4"></i>
            </div>
        </div>
    </div>
</nav>

<!-- ========================= -->
<!-- NAVBAR BAWAH: Menu Navigasi -->
<!-- ========================= -->
<nav class="navbar navbar-expand-lg navbar-light"
     style="background-color: #ffffff; box-shadow: 0 2px 6px rgba(0,0,0,0.05); transition: all 0.3s ease;">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarMenu">
            <ul class="navbar-nav">
                <li class="nav-item mx-3">
                    <a class="nav-link text-primary fw-semibold nav-hover" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item mx-3">
                    <a class="nav-link text-primary fw-semibold nav-hover" href="{{ route('kategori.index') }}">Kategori</a>
                </li>
                <li class="nav-item mx-3">
                    <a class="nav-link text-primary fw-semibold nav-hover" href="#">Promo</a>
                </li>
                <li class="nav-item mx-3">
                    <a class="nav-link text-primary fw-semibold nav-hover" href="#">Tentang Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ========================= -->
<!-- STYLE TAMBAHAN -->
<!-- ========================= -->
<style>
/* Animasi hover lembut */
.hover-zoom {
    transition: all 0.3s ease;
}
.hover-zoom:hover {
    transform: scale(1.08);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

/* Hover pada item menu bawah */
.nav-hover {
    position: relative;
    transition: all 0.25s ease;
}
.nav-hover::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0%;
    height: 2px;
    background-color: #0d6efd;
    transition: width 0.25s ease;
}
.nav-hover:hover {
    color: #0d6efd !important;
    transform: scale(1.08);
}
.nav-hover:hover::after {
    width: 100%;
}
</style>
