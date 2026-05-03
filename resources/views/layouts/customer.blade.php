{{-- resources/views/layouts/customer.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ekspedisi Online')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
                * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f5f5f5;
        }
        
        /* Warna utama merah seperti JNT */
        .bg-primary-custom {
            background-color: #e60012 !important;
        }
        .text-primary-custom {
            color: #e60012 !important;
        }
        .btn-primary-custom {
            background-color: #e60012;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-primary-custom:hover {
            background-color: #cc0010;
            color: white;
        }
        .btn-outline-primary-custom {
            border: 1px solid #e60012;
            background: transparent;
            color: #e60012;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-outline-primary-custom:hover {
            background-color: #e60012;
            color: white;
        }
        
        /* Navbar */
        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 12px 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #e60012 !important;
        }
        .navbar-brand i {
            color: #e60012;
        }
        .nav-link {
            font-weight: 500;
            color: #333 !important;
        }
        .nav-link:hover {
            color: #e60012 !important;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        
        /* Card layanan */
        .service-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            cursor: pointer;
            margin-bottom: 20px;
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
        .service-icon i {
            font-size: 28px;
            color: #e60012;
        }
        .service-card h5 {
            font-weight: 600;
            margin-bottom: 8px;
        }
        .service-card p {
            font-size: 12px;
            color: #666;
            margin-bottom: 8px;
        }
        .service-card .price {
            color: #e60012;
            font-weight: 700;
            font-size: 14px;
        }
        
        /* Tracking Card */
        .tracking-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        
        .tracking-input-group {
            display: flex;
            gap: 10px;  
            width: 100%;
        }

        .tracking-input-group input {
            flex: 1;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 16px;
            width: 100%;
            min-width: 0; /* penting agar input bisa mengecil */
        }

        .tracking-input-group button {
            background: #e60012;
            border: none;
            border-radius: 12px;
            padding: 0 20px;  /* kurangi padding dari 24px jadi 20px */
            color: white;
            font-weight: 600;
            white-space: nowrap; /* biar teks button tidak turun */
        }
        
        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 30px;
        }
        .menu-item {
            background: white;
            border-radius: 16px;
            padding: 16px 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .menu-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(230,0,18,0.1);
        }
        .menu-item i {
            font-size: 28px;
            color: #e60012;
            margin-bottom: 8px;
        }
        .menu-item span {
            font-size: 12px;
            font-weight: 500;
            display: block;
            color: #333;
        }
        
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
        }
        .bottom-nav-item i {
            font-size: 22px;
            color: #999;
            display: block;
        }
        .bottom-nav-item span {
            font-size: 11px;
            color: #999;
            margin-top: 4px;
            display: block;
        }
        .bottom-nav-item.active i,
        .bottom-nav-item.active span {
            color: #e60012;
        }
        
        /* Statistik */
        .stats {
            background: white;
            padding: 40px 0;
            margin: 30px 0;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #e60012;
        }
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 0 80px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            .menu-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .tracking-card {
                margin-top: -30px;
            }
        }
        
        .badge-point {
            background: #f5f5f5;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 12px;
        }
        .navbar-brand {
            font-weight: bold;
            color: #dc3545 !important;
        }
        .sidebar {
            background-color: #fff;
            min-height: 100vh;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: #333;
            padding: 12px 20px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background-color: #f8f9fa;
            color: #dc3545;
        }
        .sidebar .nav-link.active {
            background-color: #dc3545;
            color: #fff;
        }
        .sidebar .nav-link i {
            width: 25px;
            margin-right: 10px;
        }
        .main-content {
            padding: 20px;
        }
        .card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            border-radius: 10px;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #eee;
            padding: 15px 20px;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-primary:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-picked_up { background-color: #17a2b8; color: #fff; }
        .status-in_transit { background-color: #007bff; color: #fff; }
        .status-arrived_at_branch { background-color: #6c757d; color: #fff; }
        .status-out_for_delivery { background-color: #fd7e14; color: #fff; }
        .status-delivered { background-color: #28a745; color: #fff; }
        .status-cancelled { background-color: #dc3545; color: #fff; }
    </style>
    
    @yield('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('customer.dashboard') }}">
            <i class="fas fa-truck"></i> EkspedisiOnline
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.shipments') }}">Kiriman Saya</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.track') }}">Lacak</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> 
                        @auth('customer')
                            {{ Auth::guard('customer')->user()->name }}
                        @else
                            Akun Saya
                        @endauth
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('customer.profile') }}">Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('customer.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                        <form id="logout-form" action="{{ route('customer.logout') }}" method="POST" style="display: none;">@csrf</form>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @yield('scripts')
</body>
</html>