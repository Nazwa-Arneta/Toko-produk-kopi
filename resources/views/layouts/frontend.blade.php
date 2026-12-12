<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hanover Roasters') - Toko Biji Kopi</title>
    <meta name="description" content="Hanover Roasters - toko biji kopi single origin Indonesia. Roasted Slow. Brewed Bold.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hanover.css') }}" rel="stylesheet">
    <link href="{{ asset('css/frontend.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-hr sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}">HANOVER ROASTERS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('katalog', 'produk.detail') ? 'active' : '' }}" href="{{ route('katalog') }}">Katalog</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>@yield('content')</main>

<footer class="footer-hr mt-5 pt-5">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-md-5">
                <h6 class="fs-5 mb-2" style="letter-spacing:.12em">HANOVER ROASTERS</h6>
                <p class="mb-0">{{ config('toko.tagline') }}<br>Biji kopi single origin Indonesia, disangrai segar.</p>
            </div>
            <div class="col-md-7">
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><i class="bi bi-geo-alt me-2"></i>{{ config('toko.alamat') }}</li>
                    <li class="mb-1"><i class="bi bi-whatsapp me-2"></i>WhatsApp: {{ config('toko.wa') }}</li>
                    <li class="mb-1"><i class="bi bi-instagram me-2"></i>Instagram: <a href="{{ config('toko.ig_link') }}" target="_blank" rel="noopener">{{ config('toko.ig') }}</a></li>
                    <li><i class="bi bi-clock me-2"></i>Jam buka: {{ config('toko.jam') }}</li>
                </ul>
            </div>
        </div>
        <div class="copy py-3 text-center">&copy; {{ date('Y') }} Hanover Roasters. Seluruh hak cipta dilindungi.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
