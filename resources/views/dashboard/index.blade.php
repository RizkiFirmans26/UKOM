<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NovelKu | Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f9fbff;
            font-family: 'Poppins', sans-serif;
        }

        .carousel-item img,
        .banner-small img {
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 15px;
            width: 100%;
        }

        .product-section img {
            width: 100%;
            border-radius: 15px;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .product-info {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .product-info h3 {
            font-weight: 600;
            color: #0d6efd;
        }

        .product-info p {
            color: #555;
        }

        .product-info .btn {
            border-radius: 30px;
            padding: 10px 25px;
        }

        .product-card {
    position: relative;
    transition: transform 0.3s ease-in-out;
}

.product-card:hover .product-img {
    transform: scale(1.1);
    filter: brightness(0.7);
}

.product-img {
    transition: all 0.3s ease-in-out;
    aspect-ratio: 4 / 5;
    object-fit: cover;
}

.product-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    opacity: 0;
    transition: opacity 0.3s ease;
    padding: 15px;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

    </style>
</head>
<body>

    {{-- ================= NAVBAR (2 Tingkat) ================= --}}
    @include('layouts.navbar')

    {{-- ================= CAROUSEL ================= --}}
    <div class="container my-5">
        <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded-4 shadow-sm">
                <div class="carousel-item active">
                    <img src="{{ asset('images/carousel1.jpg') }}" alt="Banner Carousel 1">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/carousel2.jpg') }}" alt="Banner Carousel 2">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/carousel3.jpg') }}" alt="Banner Carousel 3">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>

    {{-- ================= BANNER KECIL (2 Kolom) ================= --}}
    <div class="container mb-5">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="banner-small shadow-sm">
                    <img src="{{ asset('images/banner-left.jpg') }}" alt="Banner Kiri">
                </div>
            </div>
            <div class="col-md-6">
                <div class="banner-small shadow-sm">
                    <img src="{{ asset('images/banner-right.jpg') }}" alt="Banner Kanan">
                </div>
            </div>
        </div>
    </div>

    {{-- ================= PRODUK 1 (Gambar Kiri) ================= --}}
    <div class="container product-section my-5">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <img src="{{ asset('images/produk1.jpg') }}" alt="Produk 1">
            </div>
            <div class="col-md-6">
                <div class="product-info">
                    <h3>Novel "Langit Senja"</h3>
                    <p class="text-muted mb-2"><strong>Genre:</strong> Romantis, Drama</p>
                    <p>Sebuah kisah cinta yang tumbuh di antara rintik hujan dan langit jingga sore hari. Novel ini menggambarkan perjalanan dua insan yang berjuang melawan waktu dan keadaan.</p>
                    <button class="btn btn-primary mt-3">Beli Sekarang</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= PRODUK 2 (Gambar Kanan) ================= --}}
    <div class="container product-section my-5">
        <div class="row align-items-center g-4 flex-md-row-reverse">
            <div class="col-md-6">
                <img src="{{ asset('images/produk2.jpg') }}" alt="Produk 2">
            </div>
            <div class="col-md-6">
                <div class="product-info">
                    <h3>Novel "Bayangan Kota"</h3>
                    <p class="text-muted mb-2"><strong>Genre:</strong> Misteri, Thriller</p>
                    <p>Ketika lampu kota mulai redup, rahasia gelap pun muncul ke permukaan. Ikuti jejak tokoh utama dalam mengungkap misteri yang tersembunyi di balik bayangan metropolitan.</p>
                    <button class="btn btn-primary mt-3">Beli Sekarang</button>
                </div>
            </div>
        </div>
    </div>

        {{-- ================= PRODUK PER GENRE ================= --}}
    <div class="container my-5">

        {{-- === Section Romance === --}}
        <h3 class="fw-bold text-primary mb-4 text-center">Romance</h3>
        <div class="row g-4">
            @foreach (['romance1','romance2','romance3','romance4'] as $img)
            <div class="col-md-3">
                <div class="product-card position-relative overflow-hidden rounded-4 shadow-sm">
                    <img src="{{ asset('images/'.$img.'.jpg') }}" class="w-100 product-img" alt="{{ $img }}">
                    <div class="product-overlay d-flex flex-column justify-content-center align-items-center text-white text-center">
                        <p class="mb-1 fw-semibold">Kisah cinta penuh haru yang menyentuh hati pembaca.</p>
                        <span class="fw-bold">Rp85.000</span>
                        <button class="btn btn-light btn-sm mt-2">Lihat Detail</button>
                    </div>
                </div>
                <div class="text-center mt-2">
                    <p class="mb-1 fw-semibold">Novel Romance {{ substr($img, -1) }}</p>
                    <small class="text-muted">Rp85.000</small>
                </div>
            </div>
            @endforeach
        </div>

        {{-- === Section Drama === --}}
        <h3 class="fw-bold text-primary my-5 text-center">Drama</h3>
        <div class="row g-4">
            @foreach (['drama1','drama2','drama3','drama4'] as $img)
            <div class="col-md-3">
                <div class="product-card position-relative overflow-hidden rounded-4 shadow-sm">
                    <img src="{{ asset('images/'.$img.'.jpg') }}" class="w-100 product-img" alt="{{ $img }}">
                    <div class="product-overlay d-flex flex-column justify-content-center align-items-center text-white text-center">
                        <p class="mb-1 fw-semibold">Drama emosional dengan kisah perjuangan hidup.</p>
                        <span class="fw-bold">Rp90.000</span>
                        <button class="btn btn-light btn-sm mt-2">Lihat Detail</button>
                    </div>
                </div>
                <div class="text-center mt-2">
                    <p class="mb-1 fw-semibold">Novel Drama {{ substr($img, -1) }}</p>
                    <small class="text-muted">Rp90.000</small>
                </div>
            </div>
            @endforeach
        </div>

        {{-- === Section Slice of Life === --}}
        <h3 class="fw-bold text-primary my-5 text-center">Slice of Life</h3>
        <div class="row g-4">
            @foreach (['sol1','sol2','sol3','sol4'] as $img)
            <div class="col-md-3">
                <div class="product-card position-relative overflow-hidden rounded-4 shadow-sm">
                    <img src="{{ asset('images/'.$img.'.jpg') }}" class="w-100 product-img" alt="{{ $img }}">
                    <div class="product-overlay d-flex flex-column justify-content-center align-items-center text-white text-center">
                        <p class="mb-1 fw-semibold">Kisah kehidupan sehari-hari yang penuh makna.</p>
                        <span class="fw-bold">Rp75.000</span>
                        <button class="btn btn-light btn-sm mt-2">Lihat Detail</button>
                    </div>
                </div>
                <div class="text-center mt-2">
                    <p class="mb-1 fw-semibold">Novel Slice of Life {{ substr($img, -1) }}</p>
                    <small class="text-muted">Rp75.000</small>
                </div>
            </div>
            @endforeach
        </div>

    </div>


    <footer class="text-center py-4 mt-5 text-muted" style="background-color: #e3f2fd;">
        <small>&copy; 2025 NovelKu. Semua Hak Dilindungi.</small>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
