<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ekspedisi Online - Layanan Pengiriman Terpercaya</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
        }

        /* Navbar */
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
        .navbar-brand i {
            color: #e60012;
        }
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
        
        /* Hero Carousel */
        .hero-carousel {
            margin-top: 10px;
            position: relative;
            z-index: 1;
        }
        .carousel-item {
            min-height: 500px;
            transition: transform 0.6s ease-in-out, opacity 0.5s ease-in-out !important;
        }
        .hero-image-container {
            position: relative;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        .hero-banner-img {
            width: 100%;
            max-width: 85%;
            height: auto;
            max-height: 300px;
            object-fit: contain;
            filter: drop-shadow(0 10px 25px rgba(0,0,0,0.15));
        }
        .carousel-control-prev, .carousel-control-next {
            width: 45px;
            height: 45px;
            background: rgba(243, 75, 75, 0.9);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: all 0.3s ease;
        }
        .hero-carousel:hover .carousel-control-prev,
        .hero-carousel:hover .carousel-control-next {
            opacity: 1;
        }
        .carousel-control-prev { left: 20px; }
        .carousel-control-next { right: 20px; }
        
        /* Tracking Card */
        .tracking-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-top: -40px;
            position: relative;
            z-index: 10;
            transition: all 0.3s ease;
        }
        .tracking-card:hover { box-shadow: 0 15px 40px rgba(0,0,0,0.12); }
        .tracking-input-group {
            display: flex;
            gap: 10px;
        }
        .tracking-input-group input {
            flex: 1;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            transition: all 0.3s ease;
        }
        .tracking-input-group input:focus {
            border-color: #e60012;
            outline: none;
            box-shadow: 0 0 0 3px rgba(230,0,18,0.1);
        }
        .tracking-input-group button {
            background: #e60012;
            border: none;
            border-radius: 12px;
            padding: 0 24px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .tracking-input-group button:hover {
            background: #cc0010;
            transform: translateY(-2px);
        }
        
        /* Statistik Card */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            cursor: pointer;
            text-decoration: none;
            display: block;
        }
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px rgba(230,0,18,0.15);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ffe5e5, #fff0f0);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            transition: all 0.3s ease;
        }
        .stat-card:hover .stat-icon {
            background: #e60012;
            transform: scale(1.1);
        }
        .stat-icon i {
            font-size: 28px;
            color: #e60012;
            transition: all 0.3s ease;
        }
        .stat-card:hover .stat-icon i { color: white; }
        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 5px;
        }
        .stat-card:hover .stat-number { color: #e60012; }
        .stat-label {
            font-size: 13px;
            color: #718096;
            font-weight: 500;
        }
        
        /* Menu Card */
        .menu-card {
            background: white;
            border-radius: 24px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
            text-decoration: none;
            display: block;
        }
        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 35px rgba(230,0,18,0.2);
        }
        .menu-icon-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        .menu-card:hover .menu-icon-img { transform: scale(1.05); }
        .menu-card h5 {
            font-weight: 700;
            margin-bottom: 8px;
            color: #2d3748;
        }
        .menu-card p {
            font-size: 13px;
            color: #718096;
            margin-bottom: 10px;
        }
        .menu-card small {
            font-size: 11px;
            color: #e60012;
        }
        
        /* Service Card */
        .service-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            height: 100%;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(230,0,18,0.15);
        }
        .service-icon {
            width: 60px;
            height: 60px;
            background: #ffe5e5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        .service-icon i { font-size: 28px; color: #e60012; }
        .service-card h5 { font-weight: 600; margin-bottom: 8px; }
        .service-card p { font-size: 12px; color: #718096; }
        .service-badge {
            display: inline-block;
            background: #f0f0f0;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            color: #555;
        }
        
        /* Fitur Card */
        .fitur-card {
            background: white;
            border-radius: 20px;
            padding: 20px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            text-decoration: none;
            display: block;
        }
        .fitur-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(230,0,18,0.15);
        }
        .fitur-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #fff0f0, #ffe5e5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            transition: all 0.4s ease;
        }
        .fitur-card:hover .fitur-icon {
            background: #e60012;
            transform: rotateY(360deg);
        }
        .fitur-icon i {
            font-size: 26px;
            color: #e60012;
            transition: all 0.3s ease;
        }
        .fitur-card:hover .fitur-icon i { color: white; }
        .fitur-card h6 {
            font-weight: 700;
            margin-bottom: 4px;
            font-size: 14px;
        }
        .fitur-card small { font-size: 11px; color: #a0aec0; }
        
        /* Promo Banner */
        .promo-banner {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            border-radius: 24px;
            padding: 30px 35px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
        }
        .promo-banner:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }
        .promo-badge {
            display: inline-block;
            background: #ff4d4d;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }
        
        /* Branch Card */
        .branch-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            height: 100%;
        }
        .branch-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(230,0,18,0.1);
        }
        .branch-icon {
            width: 50px;
            height: 50px;
            background: #ffe5e5;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
        .branch-icon i { font-size: 24px; color: #e60012; }
        
        /* Stats Footer */
        .stats-footer {
            background: white;
            padding: 40px 0;
            margin-top: 30px;
        }
        
        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 0;
        }
        footer a { color: white; text-decoration: none; opacity: 0.7; }
        footer a:hover { opacity: 1; color: #e60012; }
        
        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 10px 0 20px;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
            z-index: 100;
        }
        .bottom-nav-item {
            text-align: center;
            cursor: pointer;
            flex: 1;
            text-decoration: none;
        }
        .bottom-nav-item i {
            font-size: 22px;
            color: #c0aba0;
            display: block;
        }
        .bottom-nav-item span {
            font-size: 11px;
            color: #a0aec0;
            margin-top: 4px;
            display: block;
        }
        .bottom-nav-item.active i,
        .bottom-nav-item.active span { color: #e60012; }
        
        .section-title {
            position: relative;
            display: inline-block;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #e60012, #ff4d4d);
            border-radius: 3px;
        }
        .section-title.text-center:after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        @media (max-width: 768px) {
            .hero-carousel { margin-top: -65px; }
            .carousel-item { min-height: 400px; text-align: center; }
            .tracking-input-group { flex-direction: column; }
            .tracking-input-group button { padding: 12px; }
            .stat-number { font-size: 22px; }
            .section-title:after { left: 50%; transform: translateX(-50%); }
            .section-title { text-align: center; display: block; }
            .carousel-control-prev, .carousel-control-next { display: none; }
        }
    </style>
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
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.login') }}">Kiriman Saya</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.login') }}">Pembayaran</a></li>
                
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

<!-- Hero Carousel -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        @foreach($carousels as $key => $carousel)
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}" 
                class="{{ $key == 0 ? 'active' : '' }}"></button>
        @endforeach
    </div>
    
    <div class="carousel-inner">
        @foreach($carousels as $key => $carousel)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" style="background: {{ $carousel->bg_color ?? 'linear-gradient(135deg, #e60012 0%, #b8000e 100%)' }};">
            <div class="container">
                <div class="row align-items-center" style="min-height: 450px;">
                    <div class="col-lg-7 text-white">
                        <div class="badge-carousel mb-3">
                            <i class="fas fa-truck me-2"></i> EkspedisiOnline
                        </div>
                        <h1 class="display-4 fw-bold mb-3">{{ $carousel->title }}</h1>
                        <h5 class="mb-3">{{ $carousel->subtitle }}</h5>
                        <p class="lead mb-4">{{ $carousel->description }}</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="{{ route('customer.login') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold" style="color: #e60012;">
                                {{ $carousel->button_text ?? 'Kirim Sekarang' }} <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <a href="{{ route('customer.login') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                                <i class="fas fa-search me-2"></i> Lacak Kiriman
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center mt-4 mt-lg-0">
                        @if($carousel->image && file_exists(public_path($carousel->image)))
                            <div class="hero-image-container">
                                <img src="{{ asset($carousel->image) }}" alt="{{ $carousel->title }}" class="hero-banner-img">
                            </div>
                        @else
                            <div class="hero-icon-circle" style="width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <i class="fas fa-truck-fast fa-5x"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<!-- Tracking Card -->
<div class="container" style="margin-top: -40px;">
    <div class="tracking-card">
        <h5 class="mb-4"><i class="fas fa-search text-danger"></i> Lacak Resi</h5>
        <div class="tracking-input-group">
            <input type="text" id="trackingNumberInput" class="form-control" placeholder="Masukkan nomor resi">
            <button class="btn btn-danger" type="button" onclick="showTracking(document.getElementById('trackingNumberInput').value)">
                <i class="fas fa-search"></i> Lacak
            </button>
        </div>
    </div>
</div>

<!-- Statistik Customer -->
<div class="container mt-4">
    <div class="row g-3">
        <div class="col-md-3 col-6">
            <a href="{{ route('customer.login') }}" class="stat-card">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <h3 class="stat-number">{{ $totalShipments ?? 0 }}+</h3>
                <p class="stat-label">Total Pengiriman</p>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('customer.login') }}" class="stat-card">
                <div class="stat-icon"><i class="fas fa-truck"></i></div>
                <h3 class="stat-number">{{ $activeShipments ?? 0 }}+</h3>
                <p class="stat-label">Dalam Proses</p>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('customer.login') }}" class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <h3 class="stat-number">{{ $unpaidShipments ?? 0 }}+</h3>
                <p class="stat-label">Belum Dibayar</p>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('customer.login') }}" class="stat-card">
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                <h3 class="stat-number">Rp {{ number_format($totalSpent ?? 0, 0, ',', '.') }}</h3>
                <p class="stat-label">Total Belanja</p>
            </a>
        </div>
    </div>
</div>

<!-- Menu Grid Pickup & Dropoff -->
<div class="container mt-4">
    <div class="row g-4">
        <div class="col-md-6">
            <a href="{{ route('customer.login') }}" class="menu-card">
                <img src="{{ asset('img/logo/pickup.png') }}" alt="Pickup" class="menu-icon-img" 
                     onerror="this.src='https://placehold.co/80x80?text=Pickup'">
                <h5 class="fw-bold">Pickup</h5>
                <p class="text-muted mb-2">Jemput paket ke lokasi Anda</p>
                <small>Login untuk menggunakan <i class="fas fa-arrow-right ms-1"></i></small>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('customer.login') }}" class="menu-card">
                <img src="{{ asset('img/logo/dropoff.png') }}" alt="Dropoff" class="menu-icon-img"
                     onerror="this.src='https://placehold.co/80x80?text=Dropoff'">
                <h5 class="fw-bold">Dropoff</h5>
                <p class="text-muted mb-2">Kirim paket di drop point terdekat</p>
                <small>Login untuk menggunakan <i class="fas fa-arrow-right ms-1"></i></small>
            </a>
        </div>
    </div>
</div>

<!-- Layanan Pengiriman -->
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0 section-title">Layanan Pengiriman</h5>
        <p class="text-muted small mb-0">Pilih sesuai kebutuhan</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="service-card text-center">
                <div class="service-icon mx-auto"><i class="fas fa-truck"></i></div>
                <h4 class="fw-bold mt-2 mb-2">Reguler</h4>
                <p class="text-muted">Ekonomis & Terjangkau</p>
                <span class="service-badge"><i class="fas fa-calendar-alt me-1"></i> 2-5 Hari</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="service-card text-center">
                <div class="service-icon mx-auto"><i class="fas fa-bolt"></i></div>
                <h4 class="fw-bold mt-2 mb-2">One Day</h4>
                <p class="text-muted">Sampai Besok</p>
                <span class="service-badge"><i class="fas fa-calendar-alt me-1"></i> 1 Hari</span>
            </div>
        </div>
    </div>
</div>

<!-- Fitur Lainnya -->
<div class="container mt-5">
    <h5 class="fw-bold mb-4 text-center section-title">Fitur Lainnya</h5>
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <a href="{{ route('customer.login') }}" class="fitur-card">
                <div class="fitur-icon"><i class="fas fa-money-bill-wave"></i></div>
                <h6 class="mb-0">Cek Tarif</h6>
                <small>Biaya Kirim</small>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('customer.login') }}" class="fitur-card">
                <div class="fitur-icon"><i class="fas fa-map-pin"></i></div>
                <h6 class="mb-0">Drop Point</h6>
                <small>Cabang Terdekat</small>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('customer.login') }}" class="fitur-card">
                <div class="fitur-icon"><i class="fas fa-history"></i></div>
                <h6 class="mb-0">Riwayat</h6>
                <small>Histori Kiriman</small>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('customer.login') }}" class="fitur-card">
                <div class="fitur-icon"><i class="fas fa-question-circle"></i></div>
                <h6 class="mb-0">Pusat Bantuan</h6>
                <small>FAQ & Panduan</small>
            </a>
        </div>
    </div>
</div>

<!-- Banner Promo -->
<div class="container mt-5">
    <a href="{{ route('customer.login') }}" class="promo-banner">
        <div class="row align-items-center">
            <div class="col-8">
                <div class="promo-badge mb-2">🔥 PROMO TERBARU</div>
                <h4 class="fw-bold mb-1">Gratis Asuransi</h4>
                <p class="mb-0 opacity-75 small">Untuk semua pengiriman</p>
            </div>
            <div class="col-4 text-end">
                <i class="fas fa-shield-alt fa-3x opacity-75"></i>
            </div>
        </div>
    </a>
</div>

<!-- Daftar Cabang -->
<div class="container mt-5">
    <div class="text-center mb-4">
        <h5 class="fw-bold">📍 Kantor Cabang Kami</h5>
        <p class="text-muted">Layanan tersedia di berbagai kota di Indonesia</p>
    </div>
    <div class="row">
        @forelse($branches as $branch)
        <div class="col-md-4 mb-4">
            <div class="card branch-card h-100">
                <div class="card-body">
                    <div class="branch-icon"><i class="fas fa-store"></i></div>
                    <h6 class="fw-bold">{{ $branch->name }}</h6>
                    <p class="small text-muted mb-2"><i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $branch->address }}</p>
                    <p class="small text-muted mb-2"><i class="fas fa-city text-danger me-1"></i> {{ $branch->city }}</p>
                    <p class="small text-muted"><i class="fas fa-phone text-danger me-1"></i> {{ $branch->phone }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Belum ada data cabang.
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Stats Footer -->
<section class="stats-footer">
    <div class="container">
        <div class="row text-center">
            <div class="col-4">
                <h3 class="text-danger fw-bold mb-1">{{ $totalShipments ?? 0 }}+</h3>
                <p class="text-muted small">Paket Terkirim</p>
            </div>
            <div class="col-4">
                <h3 class="text-danger fw-bold mb-1">{{ $totalCustomers ?? 0 }}+</h3>
                <p class="text-muted small">Customer Puas</p>
            </div>
            <div class="col-4">
                <h3 class="text-danger fw-bold mb-1">{{ $totalBranches ?? 0 }}+</h3>
                <p class="text-muted small">Drop Point</p>
            </div>
        </div>
    </div>
</section>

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
                    <li><a href="{{ route('customer.login') }}" class="text-white-50 text-decoration-none">Profil Perusahaan</a></li>
                    <li><a href="{{ route('customer.login') }}" class="text-white-50 text-decoration-none">Hubungi Kami</a></li>
                    <li><a href="{{ route('customer.login') }}" class="text-white-50 text-decoration-none">FAQ</a></li>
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

<!-- Bottom Navigation (Mobile) -->
<div class="bottom-nav d-md-none">
    <a href="{{ route('home') }}" class="bottom-nav-item active">
        <i class="fas fa-home"></i>
        <span>Beranda</span>
    </a>
    <a href="{{ route('customer.login') }}" class="bottom-nav-item">
        <i class="fas fa-box"></i>
        <span>Order Saya</span>
    </a>
    <a href="{{ route('customer.login') }}" class="bottom-nav-item">
        <i class="fas fa-truck"></i>
        <span>Lacak</span>
    </a>
    <a href="{{ route('customer.login') }}" class="bottom-nav-item">
        <i class="fas fa-user"></i>
        <span>Saya</span>
    </a>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// =============================================
// TRACKING FUNCTION UNTUK GUEST
// =============================================

function showTracking(trackingNumber) {
    if (!trackingNumber) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Masukkan nomor resi terlebih dahulu',
            confirmButtonColor: '#e60012'
        });
        return;
    }
    
    // Tampilkan loading
    Swal.fire({
        title: 'Memuat Data Pengiriman',
        text: 'Mohon tunggu sebentar...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        },
        showConfirmButton: false
    });
    
    // Panggil API tracking publik
    fetch(`/tracking/api?resi=${trackingNumber}`)
        .then(response => response.json())
        .then(data => {
            Swal.close();
            if (data.success) {
                renderTrackingModal(data);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Resi Tidak Ditemukan',
                    text: data.message || 'Nomor resi tidak ditemukan',
                    confirmButtonColor: '#e60012'
                });
            }
        })
        .catch(error => {
            Swal.close();
            console.error('Tracking error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal memuat data pengiriman. Silakan coba lagi.',
                confirmButtonColor: '#e60012'
            });
        });
}

function renderTrackingModal(data) {
    const s = data.shipment;
    const trackings = data.trackings || [];
    const currentStatus = s.status;
    const config = getStatusConfig(currentStatus);
    const progressPercent = getProgressPercentage(currentStatus);
    
    const modalHtml = `
        <div class="tracking-modal-modern">
            <div class="tracking-modal-header" style="background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);">
                <div class="d-flex justify-content-between align-items-center">
                    <div><i class="fas fa-truck fa-2x text-white opacity-75"></i></div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="text-center mt-2">
                    <div class="tracking-badge" style="background: ${config.bg}; color: ${config.color};">
                        <i class="fas ${config.icon} me-1"></i> ${config.text}
                    </div>
                    <h4 class="text-white mt-3 mb-0">${s.tracking_number}</h4>
                    <p class="text-white-50 small">Nomor Resi Pengiriman</p>
                </div>
            </div>
            
            <div class="tracking-modal-body">
                <div class="tracking-progress-section">
                    <div class="tracking-progress-bar">
                        <div class="tracking-progress-fill" style="width: ${progressPercent}%;"></div>
                    </div>
                    <div class="tracking-steps">
                        <div class="tracking-step ${getStepStatus(currentStatus, 'pending')}">
                            <div class="step-dot"></div>
                            <div class="step-label">Dipesan</div>
                        </div>
                        <div class="tracking-step ${getStepStatus(currentStatus, 'picked_up')}">
                            <div class="step-dot"></div>
                            <div class="step-label">Dijemput</div>
                        </div>
                        <div class="tracking-step ${getStepStatus(currentStatus, 'in_transit')}">
                            <div class="step-dot"></div>
                            <div class="step-label">Dikirim</div>
                        </div>
                        <div class="tracking-step ${getStepStatus(currentStatus, 'arrived_at_branch')}">
                            <div class="step-dot"></div>
                            <div class="step-label">Tiba</div>
                        </div>
                        <div class="tracking-step ${getStepStatus(currentStatus, 'out_for_delivery')}">
                            <div class="step-dot"></div>
                            <div class="step-label">Dikirim</div>
                        </div>
                        <div class="tracking-step ${getStepStatus(currentStatus, 'delivered')}">
                            <div class="step-dot"></div>
                            <div class="step-label">Selesai</div>
                        </div>
                    </div>
                </div>
                
                <div class="tracking-info-grid">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt text-danger"></i>
                        <div>
                            <small class="text-muted">Dari</small>
                            <p class="mb-0 fw-bold">${s.origin_city || '-'}</p>
                        </div>
                    </div>
                    <div class="info-arrow"><i class="fas fa-arrow-right text-muted"></i></div>
                    <div class="info-item">
                        <i class="fas fa-map-pin text-danger"></i>
                        <div>
                            <small class="text-muted">Tujuan</small>
                            <p class="mb-0 fw-bold">${s.destination_city || '-'}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-weight-hanging text-danger"></i>
                        <div>
                            <small class="text-muted">Berat</small>
                            <p class="mb-0 fw-bold">${s.total_weight} kg</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-calendar-alt text-danger"></i>
                        <div>
                            <small class="text-muted">Tanggal Kirim</small>
                            <p class="mb-0 fw-bold">${s.shipment_date || '-'}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock text-danger"></i>
                        <div>
                            <small class="text-muted">Estimasi Sampai</small>
                            <p class="mb-0 fw-bold">${s.estimated_delivery_date || '-'}</p>
                        </div>
                    </div>
                </div>
                
                <div class="tracking-timeline">
                    <h6 class="fw-bold mb-3"><i class="fas fa-history text-danger me-2"></i>Riwayat Pengiriman</h6>
                    <div class="timeline-wrapper">
                        ${trackings.length > 0 ? trackings.map((t, index) => `
                            <div class="timeline-item ${index === trackings.length - 1 ? 'latest' : ''}">
                                <div class="timeline-icon ${t.status === 'delivered' ? 'success' : (t.status === 'cancelled' ? 'danger' : 'info')}">
                                    <i class="fas ${getStatusIcon(t.status)}"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between flex-wrap">
                                        <strong>${getStatusTextFromCode(t.status)}</strong>
                                        <small class="text-muted">${t.tracked_at || '-'}</small>
                                    </div>
                                    <p class="mb-1 small">${t.description || 'Tidak ada deskripsi'}</p>
                                    <small class="text-muted"><i class="fas fa-map-pin me-1"></i> ${t.location || 'System'}</small>
                                    ${t.photo ? `<div class="mt-2">
                                                    <img src="${t.photo}" class="timeline-photo" style="max-width: 80px; border-radius: 8px; cursor: pointer;" 
                                                        onerror="this.style.display='none'" onclick="showPhotoModal('${t.photo}')">
                                                </div>` : ''}
                                </div>
                            </div>
                        `).join('') : `
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada riwayat tracking
                            </div>
                        `}
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-6">
                        <div class="contact-info-card">
                            <i class="fas fa-user text-danger"></i>
                            <div>
                                <small class="text-muted">Pengirim</small>
                                <p class="mb-0 fw-bold small">${s.sender_name || '-'}</p>
                                <p class="mb-0 small text-muted">${s.sender_phone || '-'}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="contact-info-card">
                            <i class="fas fa-user-check text-danger"></i>
                            <div>
                                <small class="text-muted">Penerima</small>
                                <p class="mb-0 fw-bold small">${s.receiver_name || '-'}</p>
                                <p class="mb-0 small text-muted">${s.receiver_phone || '-'}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="tracking-modal-footer">
                <a href="{{ route('customer.login') }}" class="btn btn-danger w-100">
                    <i class="fas fa-sign-in-alt me-2"></i> Login untuk Detail Lengkap
                </a>
            </div>
        </div>
    `;
    
    let trackingModal = document.getElementById('trackingModal');
    if (!trackingModal) {
        trackingModal = document.createElement('div');
        trackingModal.className = 'modal fade';
        trackingModal.id = 'trackingModal';
        trackingModal.setAttribute('tabindex', '-1');
        document.body.appendChild(trackingModal);
    }
    
    trackingModal.innerHTML = `
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 24px; overflow: hidden;">
                ${modalHtml}
            </div>
        </div>
    `;
    
    const modal = new bootstrap.Modal(trackingModal);
    modal.show();
}

// Helper functions
function getProgressPercentage(status) {
    const progress = {
        'pending': 5, 'cancel_request': 0, 'cancelled': 0,
        'picked_up': 25, 'in_transit': 50, 'arrived_at_branch': 70,
        'out_for_delivery': 85, 'delivered': 100
    };
    return progress[status] || 0;
}

function getStepStatus(currentStatus, stepKey) {
    const order = ['pending', 'picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery', 'delivered'];
    if (currentStatus === 'cancelled' || currentStatus === 'cancel_request') {
        return stepKey === 'pending' ? 'active' : '';
    }
    const currentIndex = order.indexOf(currentStatus);
    const stepIndex = order.indexOf(stepKey);
    if (stepIndex === -1) return '';
    if (stepIndex < currentIndex) return 'completed';
    if (stepIndex === currentIndex) return 'active';
    return '';
}

function getStatusIcon(status) {
    const icons = {
        'pending': 'fa-clock', 'cancel_request': 'fa-clock',
        'picked_up': 'fa-box-open', 'in_transit': 'fa-truck',
        'arrived_at_branch': 'fa-flag-checkered', 'out_for_delivery': 'fa-motorcycle',
        'delivered': 'fa-check-circle', 'cancelled': 'fa-times-circle'
    };
    return icons[status] || 'fa-circle';
}

function getStatusTextFromCode(status) {
    const texts = {
        'pending': 'Menunggu Konfirmasi', 'cancel_request': 'Pengajuan Pembatalan',
        'picked_up': 'Paket Dijemput', 'in_transit': 'Dalam Perjalanan',
        'arrived_at_branch': 'Tiba di Cabang', 'out_for_delivery': 'Sedang Dikirim',
        'delivered': 'Pesanan Selesai', 'cancelled': 'Dibatalkan'
    };
    return texts[status] || status;
}

function getStatusConfig(status) {
    const config = {
        'delivered': { color: '#10b981', bg: '#d1fae5', icon: 'fa-check-circle', text: 'Pesanan Selesai' },
        'pending': { color: '#f59e0b', bg: '#fed7aa', icon: 'fa-clock', text: 'Menunggu Konfirmasi' },
        'picked_up': { color: '#3b82f6', bg: '#dbeafe', icon: 'fa-box-open', text: 'Paket Dijemput' },
        'in_transit': { color: '#8b5cf6', bg: '#e9d5ff', icon: 'fa-truck', text: 'Dalam Perjalanan' },
        'arrived_at_branch': { color: '#06b6d4', bg: '#cffafe', icon: 'fa-flag-checkered', text: 'Tiba di Cabang' },
        'out_for_delivery': { color: '#ef4444', bg: '#fee2e2', icon: 'fa-motorcycle', text: 'Sedang Dikirim' },
        'cancelled': { color: '#6b7280', bg: '#f3f4f6', icon: 'fa-times-circle', text: 'Dibatalkan' }
    };
    return config[status] || config.pending;
}

function showPhotoModal(photoUrl) {
    Swal.fire({ imageUrl: photoUrl, imageAlt: 'Bukti Pengiriman', showCloseButton: true, showConfirmButton: false });
}

// Style untuk tracking modal
if (!document.querySelector('#trackingModalStyle')) {
    const style = document.createElement('style');
    style.id = 'trackingModalStyle';
    style.textContent = `
        .tracking-modal-modern { font-family: 'Inter', sans-serif; }
        .tracking-modal-header { padding: 25px; background: linear-gradient(135deg, #e60012, #b8000e); }
        .tracking-badge { display: inline-block; padding: 6px 18px; border-radius: 30px; font-size: 13px; font-weight: 600; }
        .tracking-modal-body { padding: 25px; }
        .tracking-progress-section { background: #f8f9fa; border-radius: 16px; padding: 20px; margin-bottom: 25px; }
        .tracking-progress-bar { height: 6px; background: #e2e8f0; border-radius: 10px; overflow: hidden; margin-bottom: 20px; }
        .tracking-progress-fill { height: 100%; background: linear-gradient(90deg, #e60012, #ff4d4d); border-radius: 10px; transition: width 0.5s ease; }
        .tracking-steps { display: flex; justify-content: space-between; }
        .tracking-step { text-align: center; flex: 1; }
        .step-dot { width: 12px; height: 12px; background: #cbd5e1; border-radius: 50%; margin: 0 auto 8px; }
        .tracking-step.active .step-dot { background: #e60012; box-shadow: 0 0 0 3px rgba(230,0,18,0.2); }
        .tracking-step.completed .step-dot { background: #10b981; }
        .step-label { font-size: 11px; color: #94a3b8; }
        .tracking-step.active .step-label { color: #e60012; font-weight: 600; }
        .tracking-step.completed .step-label { color: #10b981; }
        .tracking-info-grid { display: flex; flex-wrap: wrap; gap: 15px; background: #f8f9fa; border-radius: 16px; padding: 15px 20px; margin-bottom: 25px; }
        .info-item { flex: 1; display: flex; align-items: center; gap: 12px; }
        .info-item i { font-size: 20px; width: 30px; }
        .info-arrow { display: flex; align-items: center; color: #cbd5e1; }
        .tracking-timeline { max-height: 350px; overflow-y: auto; margin-bottom: 20px; }
        .timeline-item { display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px solid #edf2f7; }
        .timeline-item.latest { background: #fff5f5; margin: 0 -10px; padding: 15px 25px; border-radius: 12px; }
        .timeline-icon { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .timeline-icon.success { background: #d1fae5; color: #10b981; }
        .timeline-icon.danger { background: #fee2e2; color: #ef4444; }
        .timeline-icon.info { background: #fee2e2; color: #e60012; }
        .timeline-content { flex: 1; }
        .contact-info-card { display: flex; align-items: center; gap: 12px; background: #f8f9fa; padding: 12px; border-radius: 12px; }
        .tracking-modal-footer { padding: 20px 25px; background: #f8f9fa; border-top: 1px solid #edf2f7; }
        @media (max-width: 768px) {
            .tracking-info-grid { flex-direction: column; }
            .info-arrow { transform: rotate(90deg); text-align: center; }
        }
    `;
    document.head.appendChild(style);
}

// Update tombol lacak di tracking card
document.addEventListener('DOMContentLoaded', function() {
    const trackBtn = document.querySelector('.tracking-input-group button');
    const trackInput = document.querySelector('.tracking-input-group input');
    if (trackBtn && trackInput) {
        trackBtn.onclick = function() {
            showTracking(trackInput.value);
        };
    }
});
</script>
</body>
</html>