<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ekspedisi Online')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            padding: 12px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #e60012 !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .navbar-brand i { color: #e60012; }
        .nav-link {
            font-weight: 500;
            color: #4a5568 !important;
            transition: color 0.3s ease;
            padding: 8px 16px !important;
            border-radius: 30px;
        }
        .nav-link:hover {
            color: #e60012 !important;
            background: #fff5f5;
        }
        footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 0;
        }
        footer a { color: white; text-decoration: none; opacity: 0.7; }
        footer a:hover { opacity: 1; color: #e60012; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-truck"></i> EkspedisiOnline
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.about') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.contact') }}">Kontak</a></li>
                
                <li class="nav-item">
                    <a class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold" href="{{ route('customer.login') }}" style="border-color: #e60012; color: #e60012;">
                        <i class="fas fa-sign-in-alt me-1"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-danger rounded-pill px-4 py-2 fw-bold" href="{{ route('customer.register') }}" style="background-color: #e60012;">
                        <i class="fas fa-user-plus me-1"></i> Daftar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="fas fa-truck"></i> EkspedisiOnline</h5>
                <p class="text-white-50 small">Layanan pengiriman terpercaya ke seluruh Indonesia dengan harga terjangkau dan tracking real-time.</p>
            </div>
            <div class="col-md-3 mb-3">
                <h6>Tentang Kami</h6>
                <ul class="list-unstyled text-white-50 small">
                    <li><a href="{{ route('customer.about') }}" class="text-white-50 text-decoration-none">Profil Perusahaan</a></li>
                    <li><a href="{{ route('customer.contact') }}" class="text-white-50 text-decoration-none">Hubungi Kami</a></li>
                    <li><a href="{{ route('customer.faq') }}" class="text-white-50 text-decoration-none">FAQ</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h6>Layanan</h6>
                <ul class="list-unstyled text-white-50 small">
                    <li><a href="{{ route('customer.login') }}" class="text-white-50 text-decoration-none">Cek Tarif</a></li>
                    <li><a href="{{ route('customer.login') }}" class="text-white-50 text-decoration-none">Lacak Kiriman</a></li>
                    <li><a href="{{ route('customer.login') }}" class="text-white-50 text-decoration-none">Drop Point</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-3">
                <h6>Ikuti Kami</h6>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-twitter fa-lg"></i></a>
                </div>
            </div>
        </div>
        <hr class="bg-white-50">
        <div class="text-center small text-white-50">
            &copy; {{ date('Y') }} EkspedisiOnline. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>