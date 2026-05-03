<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Pengiriman - Ekspedisi Online</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f8f9fa 0%, #eef2f7 100%);
            min-height: 100vh;
        }
        
/* Navbar Base */
.navbar {
    background: rgba(255, 255, 255, 0.98) !important;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    padding: 12px 0;
}

.navbar.scrolled {
    padding: 8px 0;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

/* Brand */
.navbar-brand {
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.navbar-brand:hover {
    transform: scale(1.02);
}

.brand-logo {
    height: 40px;
    transition: all 0.3s ease;
    animation: fadeInRight 0.5s ease;
}

.brand-icon-wrapper {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.brand-icon-wrapper i {
    font-size: 22px;
    color: white;
}

.brand-text {
    font-weight: 700;
    font-size: 1.3rem;
    background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

/* Nav Links */
.nav-link {
    position: relative;
    padding: 8px 16px !important;
    margin: 0 4px;
    border-radius: 30px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.nav-link i {
    font-size: 14px;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: #fff5f5;
    color: #e60012 !important;
    transform: translateY(-2px);
}

.nav-link.active {
    background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
    color: white !important;
    box-shadow: 0 4px 15px rgba(230, 0, 18, 0.3);
}

.nav-link.active i {
    color: white !important;
}

.nav-indicator {
    position: absolute;
    bottom: -2px;
    left: 50%;
    transform: translateX(-50%);
    width: 30px;
    height: 3px;
    background: #e60012;
    border-radius: 3px;
    animation: slideIn 0.3s ease;
}

.nav-link.active .nav-indicator {
    background: white;
}

/* Profile Dropdown */
.profile-dropdown {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 12px 5px 8px !important;
    background: #f8f9fa;
    border-radius: 40px;
    transition: all 0.3s ease;
}

.profile-dropdown:hover {
    background: #fff5f5;
    transform: translateY(-2px);
}

.profile-avatar-wrapper {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    overflow: hidden;
    background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-avatar-icon {
    font-size: 28px;
    color: #e60012;
}

.profile-name {
    font-weight: 500;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.dropdown-icon {
    font-size: 12px;
    transition: transform 0.3s ease;
}

.profile-dropdown[aria-expanded="true"] .dropdown-icon {
    transform: rotate(180deg);
}

/* Dropdown Menu */
.dropdown-menu {
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    padding: 8px 0;
    margin-top: 12px;
    animation: fadeInDown 0.3s ease;
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.98);
}

.dropdown-item {
    padding: 10px 20px;
    transition: all 0.3s ease;
    font-size: 14px;
}

.dropdown-item i {
    width: 20px;
    color: #9ca3af;
    transition: all 0.3s ease;
}

.dropdown-item:hover {
    background: #fff5f5;
    padding-left: 25px;
}

.dropdown-item:hover i {
    color: #e60012;
}

.dropdown-item.text-danger:hover {
    background: #fee2e2;
}

.logout-item i {
    color: #ef4444;
}

/* Notification Bell */
.notification-bell {
    position: relative;
    padding: 8px !important;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.notification-bell:hover {
    background: #fff5f5;
    transform: translateY(-2px);
}

.bell-wrapper {
    position: relative;
}

.bell-icon {
    font-size: 20px;
    color: #4a5568;
    transition: all 0.3s ease;
}

.notification-bell:hover .bell-icon {
    color: #e60012;
}

.notification-badge {
    position: absolute;
    top: -8px;
    right: -12px;
    background: #e60012;
    color: white;
    font-size: 10px;
    font-weight: 600;
    min-width: 18px;
    height: 18px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 5px;
    box-shadow: 0 2px 5px rgba(230, 0, 18, 0.3);
    animation: pulse 1.5s infinite;
}

.bell-ring {
    position: absolute;
    top: -2px;
    right: -2px;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: rgba(230, 0, 18, 0.3);
    animation: ring 2s infinite;
    pointer-events: none;
}

.notification-bell:hover .bell-ring {
    animation: none;
}

/* Notification Dropdown */
.notification-header {
    padding: 15px 20px;
    background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
    color: white;
    font-weight: 600;
    border-radius: 16px 16px 0 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.notification-count {
    background: rgba(255, 255, 255, 0.2);
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 12px;
}

.notification-list {
    max-height: 400px;
    overflow-y: auto;
}

.notification-loading {
    padding: 30px;
    text-align: center;
    color: #9ca3af;
}

.notification-footer {
    padding: 12px;
    border-top: 1px solid #edf2f7;
}

.btn-clear-all {
    width: 100%;
    padding: 8px;
    background: transparent;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    color: #e60012;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.3s ease;
}

.btn-clear-all:hover {
    background: #fff5f5;
    border-color: #e60012;
}

/* Animations */
@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideIn {
    from {
        width: 0;
        opacity: 0;
    }
    to {
        width: 30px;
        opacity: 1;
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

@keyframes ring {
    0% {
        transform: scale(0.8);
        opacity: 1;
    }
    100% {
        transform: scale(1.5);
        opacity: 0;
    }
}

/* Navbar Scroll Effect */
.navbar.scrolled .navbar-brand {
    transform: scale(0.98);
}

.navbar.scrolled .nav-link {
    padding: 6px 14px !important;
}

/* Responsive */
@media (max-width: 992px) {
    .navbar-collapse {
        background: white;
        padding: 15px;
        border-radius: 20px;
        margin-top: 10px;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .nav-link {
        padding: 10px 16px !important;
    }
    
    .nav-link.active {
        background: transparent;
        color: #e60012 !important;
        box-shadow: none;
    }
    
    .nav-link.active .nav-indicator {
        background: #e60012;
    }
    
    .profile-dropdown {
        margin-top: 10px;
        width: 100%;
        justify-content: center;
    }
    
    .notification-bell {
        display: inline-block;
        margin-left: 10px;
    }
}

@media (max-width: 768px) {
    .nav-link.active {
        background: #fff5f5;
        border-radius: 12px;
    }
}

        .hero {
            background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
            color: white;
            padding: 60px 0;
            position: relative;
            overflow: hidden;
        }
        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        
        /* Modern Cards */
        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            margin-bottom: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(230,0,18,0.08);
        }
        .card-header {
            background: white;
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 24px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: -0.2px;
        }
        .card-header i {
            color: #e60012;
            margin-right: 10px;
        }
        .card-body {
            padding: 24px;
        }
        
        /* Form Elements */
        .form-label {
            font-weight: 600;
            font-size: 0.8rem;
            margin-bottom: 8px;
            color: #2d3748;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .form-control, .form-select {
            border-radius: 14px;
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            background: #fafbfc;
        }
        .form-control:focus, .form-select:focus {
            border-color: #e60012;
            box-shadow: 0 0 0 4px rgba(230,0,18,0.1);
            background: white;
            outline: none;
        }
        
        /* Modern Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
            border: none;
            border-radius: 16px;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(230,0,18,0.2);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(230,0,18,0.3);
            background: linear-gradient(135deg, #cc0010 0%, #b8000e 100%);
        }
        .btn-secondary {
            background: white;
            border: 1.5px solid #e2e8f0;
            color: #4a5568;
            border-radius: 16px;
            padding: 14px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            border-color: #e60012;
            color: #e60012;
            background: #fff5f5;
            transform: translateY(-2px);
        }
        .btn-outline-primary {
            border: 1.5px solid #e60012;
            color: #e60012;
            border-radius: 12px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background: #e60012;
            color: white;
            transform: translateY(-1px);
        }
        
        /* Service Options */
        .service-option {
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 12px;
            background: white;
        }
        .service-option:hover {
            border-color: #e60012;
            background: linear-gradient(135deg, #fff5f5 0%, #fff 100%);
            transform: translateX(6px);
        }
        .service-option.active {
            border-color: #e60012;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
            box-shadow: 0 4px 15px rgba(230,0,18,0.1);
        }
        
        /* Pickup Time Buttons */
        .pickup-time-btn {
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        .pickup-time-btn:hover {
            border-color: #e60012;
            background: #fff5f5;
            transform: translateY(-2px);
        }
        .pickup-time-btn.active {
            border-color: #e60012;
            background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
            color: white;
            box-shadow: 0 6px 15px rgba(230,0,18,0.25);
        }
        .pickup-time-btn.active .small {
            color: rgba(255,255,255,0.85);
        }
        
        /* Badge Categories */
        .badge-category {
            background: #f1f3f5;
            padding: 8px 20px;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 4px;
            display: inline-block;
            color: #2d3748;
        }
        .badge-category:hover {
            background: #e60012;
            color: white;
            transform: translateY(-2px);
        }
        .badge-category.active {
            background: #e60012;
            color: white;
            box-shadow: 0 4px 10px rgba(230,0,18,0.2);
        }
        
        /* Price Display */
        .price-display {
            font-size: 28px;
            font-weight: 800;
            color: #e60012;
        }
        
        /* Summary Sidebar */
        .info-sidebar {
            background: white;
            border-radius: 24px;
            padding: 24px;
            position: sticky;
            top: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .info-sidebar h6 {
            color: #e60012;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        .info-sidebar ul {
            padding-left: 20px;
        }
        .info-sidebar li {
            margin-bottom: 10px;
            font-size: 0.8rem;
            color: #4a5568;
        }
        
        /* Payment Method Cards */
        .payment-method-card {
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            background: white;
        }
        .payment-method-card:hover {
            border-color: #e60012;
            background: #fff5f5;
        }
        .payment-method-card.active {
            border-color: #e60012;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
        }
        .payment-method-card i {
            font-size: 28px;
            margin-bottom: 8px;
        }
        
        /* Notification Toast */
        .notification-toast {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            min-width: 320px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            animation: slideInRight 0.3s ease-out;
            margin-bottom: 15px;
        }
        .notification-toast.success { border-left: 4px solid #10b981; }
        .notification-toast.error { border-left: 4px solid #ef4444; }
        .notification-toast.warning { border-left: 4px solid #f59e0b; }
        .notification-content {
            display: flex;
            align-items: center;
            padding: 16px;
            gap: 14px;
        }
        .notification-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .notification-toast.success .notification-icon { background: #d1fae5; color: #10b981; }
        .notification-toast.error .notification-icon { background: #fee2e2; color: #ef4444; }
        .notification-text { flex: 1; }
        .notification-title { font-weight: 700; margin-bottom: 4px; font-size: 14px; }
        .notification-message { font-size: 13px; color: #6b7280; margin: 0; }
        .notification-close { cursor: pointer; color: #9ca3af; transition: 0.2s; }
        .notification-close:hover { color: #374151; }
        
        @keyframes slideInRight {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(400px); opacity: 0; }
        }
        
        /* Loading State */
        .btn-loading {
            opacity: 0.7;
            pointer-events: none;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .card-header { padding: 16px 20px; }
            .card-body { padding: 20px; }
            .btn-primary, .btn-secondary { padding: 12px 20px; }
            .info-sidebar { position: relative; top: 0; margin-top: 20px; }
        }
        
        /* Page Header */
        .page-header {
            margin-bottom: 28px;
        }
        .page-header h2 {
            font-weight: 800;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
            margin-top: 76px;
        }
        
        /* Action Buttons Group */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-top: 56px;
        }
        
/* Step Indicator Styles - Enhanced */
.step-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 24px;
    flex-wrap: wrap;
    background: white;
    padding: 15px 20px;
    border-radius: 50px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.step {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #9ca3af;
    font-size: 13px;
    transition: all 0.3s ease;
}
.step.active {
    color: #e60012;
    font-weight: 600;
}
.step.completed {
    color: #10b981;
}
.step .step-number {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    transition: all 0.3s ease;
}
.step.active .step-number {
    background: #e60012;
    color: white;
    box-shadow: 0 0 0 3px rgba(230,0,18,0.2);
}
.step.completed .step-number {
    background: #10b981;
    color: white;
    box-shadow: 0 0 0 3px rgba(16,185,129,0.2);
}
.step-line {
    width: 40px;
    height: 2px;
    background: #e5e7eb;
    transition: all 0.3s ease;
}
.step-line.completed {
    background: #10b981;
}

        .is-invalid {
            border-color: #dc2626 !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc2626'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc2626' stroke='none'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc2626;
        }

        .form-check .invalid-feedback {
            margin-left: 1.5rem;
        }

        /* Required field indicator */
        .form-label .text-danger {
            font-size: 1.2em;
        }
    </style>
</head>
<body>

<!-- Navbar Fixed - Modern -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('customer.dashboard') }}">
            @if(isset($logo) && $logo && file_exists(public_path($logo)))
                <img src="{{ asset($logo) }}" alt="Logo" height="40" class="brand-logo">
            @else
                <div class="brand-icon-wrapper">
                    <i class="fas fa-truck"></i>
                </div>
            @endif
            <span class="brand-text">{{ $companyName ?? 'EkspedisiOnline' }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" 
                       href="{{ route('customer.dashboard') }}">
                        <i class="fas fa-home me-1"></i> Beranda
                        @if(request()->routeIs('customer.dashboard'))
                            <span class="nav-indicator"></span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.all-shipments') ? 'active' : '' }}" 
                       href="{{ route('customer.all-shipments') }}">
                        <i class="fas fa-box me-1"></i> Kiriman Saya
                        @if(request()->routeIs('customer.all-shipments'))
                            <span class="nav-indicator"></span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.about') ? 'active' : '' }}" 
                       href="{{ route('customer.about') }}">
                        <i class="fas fa-info-circle me-1"></i> Tentang Kami
                        @if(request()->routeIs('customer.about'))
                            <span class="nav-indicator"></span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.contact') ? 'active' : '' }}" 
                       href="{{ route('customer.contact') }}">
                        <i class="fas fa-envelope me-1"></i> Kontak
                        @if(request()->routeIs('customer.contact'))
                            <span class="nav-indicator"></span>
                        @endif
                    </a>
                </li>
                
                <!-- PROFILE DROPDOWN -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle profile-dropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="profile-avatar-wrapper">
                            @if(isset($customer) && $customer->photo && file_exists(storage_path('app/public/' . $customer->photo)))
                                <img src="{{ asset('storage/' . $customer->photo) }}" alt="Profile" class="profile-avatar-img">
                            @else
                                <i class="fas fa-user-circle profile-avatar-icon"></i>
                            @endif
                        </div>
                        <span class="profile-name">{{ isset($customer) ? $customer->name : 'Akun' }}</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('customer.profile') }}">
                                <i class="fas fa-id-card me-3"></i> Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('customer.all-shipments') }}">
                                <i class="fas fa-history me-3"></i> Riwayat Pesanan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('customer.faq') }}">
                                <i class="fas fa-question-circle me-3"></i> Pusat Bantuan
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger logout-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-3"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('customer.logout') }}" method="POST" style="display: none;">@csrf</form>
                        </li>
                    </ul>
                </li>

                <!-- NOTIFICATION BELL DROPDOWN -->
                <li class="nav-item dropdown">
                    <a class="nav-link notification-bell" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bell-wrapper">
                            <i class="fas fa-bell bell-icon"></i>
                            <span class="notification-badge" id="notificationBadge">0</span>
                            <span class="bell-ring"></span>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                        <div class="notification-header">
                            <i class="fas fa-bell me-2"></i> Notifikasi
                            <span class="notification-count" id="notificationCount">0</span>
                        </div>
                        <div id="notificationList" class="notification-list">
                            <div class="notification-loading">
                                <div class="spinner-border spinner-border-sm text-danger"></div>
                                <span class="ms-2">Memuat notifikasi...</span>
                            </div>
                        </div>
                        <div class="notification-footer">
                            <button class="btn-clear-all" onclick="clearAllNotifications()">
                                <i class="fas fa-trash-alt me-2"></i> Bersihkan Semua
                            </button>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2><i class="fas fa-file-invoice me-2 text-danger"></i> Buat Pengiriman Baru</h2>
                <p class="text-muted mb-0">Isi formulir di bawah untuk mengirim paket Anda</p>
            </div>
            <!-- Tombol Kembali / Batal -->
            <div class="action-buttons">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                </a>
                <button type="button" class="btn btn-secondary" onclick="resetForm()">
                    <i class="fas fa-undo-alt me-2"></i> Reset Form
                </button>
            </div>
        </div>
    </div>
    
    <!-- Step Indicator -->
    <div class="step-indicator">
        <div class="step active" id="step1">
            <span class="step-number">1</span>
            <span>Data Pengirim</span>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step2">
            <span class="step-number">2</span>
            <span>Data Penerima</span>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step3">
            <span class="step-number">3</span>
            <span>Informasi Barang</span>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step4">
            <span class="step-number">4</span>
            <span>Pilih Layanan</span>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step5">
            <span class="step-number">5</span>
            <span>Pembayaran</span>
        </div>
    </div>
    
    <div class="row">
        <!-- Left Column - Form -->
        <div class="col-lg-7">
            <form action="{{ route('customer.store-order') }}" method="POST" id="orderForm" enctype="multipart/form-data">
                @csrf
                
                <!-- ===================================================== -->
                <!-- FORM PENGIRIM -->
                <!-- ===================================================== -->
                <div class="card">
                    <div class="card-header bg-white">
                        <i class="fas fa-user text-danger me-2"></i> Data Pengirim
                        <button type="button" class="float-end btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#selectSenderAddressModal">
                            <i class="fas fa-address-book me-1"></i> Pilih Alamat Tersimpan
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="sender_name" id="sender_name" class="form-control" value="{{ $customer->name }}" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="sender_phone" id="sender_phone" class="form-control" value="{{ $customer->phone }}" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="sender_address" id="sender_address" class="form-control" rows="2" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" required>{{ $customer->address }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Provinsi</label>
                                <select name="sender_province_id" id="sender_province_id" class="form-select">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province->id }}">{{ $province->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kota</label>
                                <select name="sender_city_id" id="sender_city_id" class="form-select">
                                    <option value="">Pilih Kota</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kecamatan</label>
                                <select name="sender_district_id" id="sender_district_id" class="form-select">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-3 w-100" onclick="saveToFavorite('sender')">
                            <i class="fas fa-heart text-danger me-1"></i> Simpan ke Alamat Favorit
                        </button>
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- FORM PENERIMA -->
                <!-- ===================================================== -->
                <div class="card">
                    <div class="card-header bg-white">
                        <i class="fas fa-user-check text-danger me-2"></i> Data Penerima
                        <button type="button" class="float-end btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#selectReceiverAddressModal">
                            <i class="fas fa-address-book me-1"></i> Pilih Alamat Tersimpan
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_name" id="receiver_name" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_phone" id="receiver_phone" class="form-control" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="receiver_address" id="receiver_address" class="form-control" rows="2" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                                <select name="receiver_province_id" id="receiver_province_id" class="form-select" required>
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province->id }}">{{ $province->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kota/Kabupaten <span class="text-danger">*</span></label>
                                <select name="receiver_city_id" id="receiver_city_id" class="form-select" required>
                                    <option value="">Pilih Kota</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kecamatan</label>
                                <select name="receiver_district_id" id="receiver_district_id" class="form-select">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-3 w-100" onclick="saveToFavorite('receiver')">
                            <i class="fas fa-heart text-danger me-1"></i> Simpan ke Alamat Favorit
                        </button>
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- PICKUP / DROPOFF -->
                <!-- ===================================================== -->
                <div class="card">
                    <div class="card-header bg-white">
                        <i class="fas fa-truck-pickup text-danger me-2"></i> Metode Pengambilan
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-4 mb-4">
                            <div class="form-check">
                                <input type="radio" name="delivery_type" id="pickup" value="pickup" class="form-check-input" checked>
                                <label class="form-check-label fw-bold" for="pickup">
                                    <i class="fas fa-truck text-danger"></i> Pickup (Dijemput Kurir)
                                </label>
                                <div class="small text-muted">Kurir akan menjemput paket di lokasi Anda</div>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="delivery_type" id="dropoff" value="dropoff" class="form-check-input">
                                <label class="form-check-label fw-bold" for="dropoff">
                                    <i class="fas fa-store text-danger"></i> Dropoff (Kirim ke Cabang)
                                </label>
                                <div class="small text-muted">Anda mengirim sendiri ke cabang terdekat</div>
                            </div>
                        </div>
                        <div id="pickupTimeSection">
                            <label class="form-label fw-bold">Harapan Waktu Pickup</label>
                            <div class="row g-2 mt-2" id="pickupTimeOptions"></div>
                            <input type="hidden" name="pickup_date" id="pickup_date" value="">
                            <input type="hidden" name="pickup_time" id="pickup_time" value="">
                        </div>
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- INFORMASI BARANG -->
                <!-- ===================================================== -->
                <div class="card">
                    <div class="card-header bg-white">
                        <i class="fas fa-box text-danger me-2"></i> Informasi Barang
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Jenis Paket</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge-category active" data-category="Barang">📦 Barang</span>
                                    <span class="badge-category" data-category="Dokumen">📄 Dokumen</span>
                                </div>
                                <input type="hidden" name="package_type" id="package_type" value="Barang">
                            </div>
                            
                            <div class="col-12" id="itemCategorySection">
                                <label class="form-label">Kategori Barang</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge-category" data-item-category="Elektronik">📱 Elektronik</span>
                                    <span class="badge-category" data-item-category="Fashion">👕 Fashion</span>
                                    <span class="badge-category" data-item-category="Makanan & Minuman">🍔 Makanan</span>
                                    <span class="badge-category" data-item-category="Perlengkapan Kantor">📎 Kantor</span>
                                    <span class="badge-category" data-item-category="Kesehatan">💊 Kesehatan</span>
                                    <span class="badge-category" data-item-category="Lainnya">📦 Lainnya</span>
                                </div>
                                <input type="hidden" name="item_category" id="item_category" value="Elektronik">
                            </div>
                            
                            <div class="col-md-8">
                                <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" name="item_name" id="item_name" class="form-control" placeholder="Contoh: Kipas Angin, Baju, Laptop" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Berat (kg) <span class="text-danger">*</span></label>
                                <input type="number" name="total_weight" id="weight" class="form-control" step="0.1" min="0.1" value="1.0" required>
                                <small class="text-muted">Berat ditagih: <strong id="billedWeight">1.00 kg</strong></small>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Dimensi (Opsional)</label>
                                <div class="dimension-input d-flex gap-2">
                                    <input type="number" name="length" id="length" class="form-control" placeholder="Panjang (cm)">
                                    <input type="number" name="width" id="width" class="form-control" placeholder="Lebar (cm)">
                                    <input type="number" name="height" id="height" class="form-control" placeholder="Tinggi (cm)">
                                </div>
                                <div id="volumetricInfo" style="display: none;" class="mt-2 small text-muted">Berat volume: <strong id="volumetricWeight">0</strong> kg</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Paket</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Catatan untuk Kurir</label>
                                <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Contoh: Barang mudah pecah, Hati-hati, Jangan terbalik"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- METODE PENGIRIMAN KE PENERIMA -->
                <!-- ===================================================== -->
                <div class="card">
                    <div class="card-header bg-white">
                        <i class="fas fa-truck-ramp-box text-danger me-2"></i> Metode Pengiriman ke Penerima
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-4 mb-3">
                            <div class="form-check">
                                <input type="radio" name="receiver_delivery_option" id="delivery_to_home" value="delivery" class="form-check-input" checked>
                                <label class="form-check-label fw-bold" for="delivery_to_home">
                                    <i class="fas fa-truck"></i> Diantar ke Rumah
                                </label>
                                <div class="small text-muted">Kurir antar ke alamat penerima</div>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="receiver_delivery_option" id="pickup_at_branch" value="pickup_branch" class="form-check-input">
                                <label class="form-check-label fw-bold" for="pickup_at_branch">
                                    <i class="fas fa-store"></i> Ambil di Cabang
                                </label>
                                <div class="small text-muted">Penerima ambil sendiri di cabang</div>
                            </div>
                        </div>
                        
                        <div id="pickupBranchSection" style="display: none;">
                            <label class="form-label fw-bold">Pilih Cabang <span class="text-danger">*</span></label>
                            <select name="pickup_branch_id" id="pickup_branch_id" class="form-select">
                                <option value="">Pilih Cabang</option>
                            </select>
                            <small class="text-muted">Penerima harus menunjukkan ID dan nomor resi</small>
                        </div>
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- PILIH LAYANAN -->
                <!-- ===================================================== -->
                <div class="card">
                    <div class="card-header bg-white">
                        <i class="fas fa-clock text-danger me-2"></i> Pilih Layanan
                    </div>
                    <div class="card-body">
                        <div id="serviceList" class="mb-3">
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-map-marker-alt fa-2x mb-2 opacity-50"></i>
                                <p>Pilih kota tujuan terlebih dahulu</p>
                            </div>
                        </div>
                        <div id="asuransiSection" class="mt-3" style="display: none;">
                            <div class="form-check">
                                <input type="checkbox" name="is_insured" id="is_insured" class="form-check-input" value="1">
                                <label class="form-check-label" for="is_insured">
                                    <i class="fas fa-shield-alt text-danger"></i> Asuransi Pengiriman (+5% dari ongkos kirim)
                                </label>
                                <div class="small text-muted">Perlindungan barang hingga Rp 1.000.000</div>
                            </div>
                        </div>
                        <input type="hidden" name="service_type" id="selectedService">
                        <input type="hidden" name="rate_id" id="selectedRateId">
                        <input type="hidden" name="shipping_cost" id="shipping_cost">
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- RINGKASAN PEMBAYARAN -->
                <!-- ===================================================== -->
                <div class="card">
                    <div class="card-header bg-white">
                        <i class="fas fa-receipt text-danger me-2"></i> Ringkasan Pembayaran
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkos Kirim</span>
                            <span id="shippingCostDisplay" class="fw-bold">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" id="courierFeeRow" style="display: none;">
                            <span>Biaya Kurir (Pengantaran ke Rumah)</span>
                            <span id="courierFeeDisplay">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" id="pickupBranchInfo" style="display: none;">
                            <span><i class="fas fa-store"></i> Ambil di Cabang</span>
                            <span class="text-success">Gratis</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" id="insuranceRow" style="display: none;">
                            <span>Biaya Asuransi</span>
                            <span id="insuranceDisplay">Rp 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong class="fs-5">Total</strong>
                            <strong class="price-display" id="totalPriceDisplay">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <!-- ===================================================== -->
                <!-- METODE PEMBAYARAN -->
                <!-- ===================================================== -->
                <div class="card">
                    <div class="card-header bg-white">
                        <i class="fas fa-credit-card text-danger me-2"></i> Metode Pembayaran
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-4">
                                <div class="payment-method-card" data-method="cash">
                                    <i class="fas fa-money-bill-wave text-success"></i>
                                    <div class="fw-bold mt-1">Tunai</div>
                                    <small class="text-muted">Bayar saat pickup</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="payment-method-card" data-method="transfer">
                                    <i class="fas fa-university text-primary"></i>
                                    <div class="fw-bold mt-1">Transfer</div>
                                    <small class="text-muted">Transfer Bank</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="payment-method-card" data-method="e-wallet">
                                    <i class="fa fa-google-wallet text-success"></i>
                                    <div class="fw-bold mt-1">E-Wallet</div>
                                    <small class="text-muted">GoPay/OVO/Dana</small>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="payment_method" id="payment_method" value="cash">
                        
                        <div id="bankInfo" style="display: none;" class="mt-3 p-3 bg-light rounded-3">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <i class="fas fa-university fa-2x text-danger"></i>
                                <div class="flex-grow-1">
                                    <strong>Virtual Account BCA</strong><br>
                                    No. VA: <strong class="fs-5">8813 2188 1305 1880</strong><br>
                                    a.n Nisrina Nasywa Husnia
                                </div>
                                <button class="btn btn-sm btn-outline-danger" onclick="copyToClipboard('8813218813051880')">
                                    <i class="fas fa-copy"></i> Salin
                                </button>
                            </div>
                        </div>
                        
                        <div id="gopayInfo" style="display: none;" class="mt-3 p-3 bg-light rounded-3">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <i class="fab fa-gopay fa-2x text-success"></i>
                                <div class="flex-grow-1">
                                    <strong>GoPay / OVO / Dana</strong><br>
                                    No. HP: <strong class="fs-5">0813 1510 7200</strong><br>
                                    a.n Nisrina Nasywa Husnia
                                </div>
                                <button class="btn btn-sm btn-outline-danger" onclick="copyToClipboard('081315107200')">
                                    <i class="fas fa-copy"></i> Salin
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <input type="hidden" name="origin_branch_id" id="origin_branch_id" value="18">
                <input type="hidden" name="destination_branch_id" id="destination_branch_id" value="19">
                
                <div class="d-grid gap-3 mt-4 mb-5">
                    <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                        <i class="fas fa-paper-plane me-2"></i> Buat Pesanan
                    </button>
                    <div class="form-check text-center">
                        <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                        <label class="form-check-label small" for="agreeTerms">
                            Saya menyetujui <a href="#" class="text-danger">syarat dan ketentuan</a> yang berlaku
                        </label>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Right Column - Info Sidebar -->
        <div class="col-lg-5">
            <div class="info-sidebar">
                <div class="text-center mb-4">
                    <div class="bg-light rounded-circle p-3 d-inline-block mb-2">
                        <i class="fas fa-truck-fast fa-3x text-danger"></i>
                    </div>
                    <h5 class="fw-bold mt-2">ExpressCargo</h5>
                    <p class="small text-muted">Pengiriman cepat & aman ke seluruh Indonesia</p>
                </div>
                
                <hr>
                
                <h6><i class="fas fa-tag text-danger me-2"></i> Layanan Pengiriman</h6>
                <ul class="small">
                    <li><strong>REG (Reguler)</strong> - Ekonomis, estimasi 2-5 hari</li>
                    <li><strong>OND (One Day)</strong> - Sampai besok, estimasi 1 hari</li>
                    <li><strong>SD (Same Day)</strong> - Sampai hari ini (kota besar)</li>
                </ul>
                
                <hr>
                
                <h6><i class="fas fa-shield-alt text-danger me-2"></i> Keuntungan</h6>
                <ul class="small">
                    <li><i class="fas fa-check-circle text-success me-2"></i> Tracking real-time</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Asuransi pengiriman</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Customer service 24/7</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Gratis pickup untuk area tertentu</li>
                </ul>
                
                <hr>
                
                <h6><i class="fas fa-headset text-danger me-2"></i> Butuh Bantuan?</h6>
                <p class="small mb-0">Hubungi Customer Service kami:</p>
                <p class="fw-bold text-danger mb-0"><i class="fas fa-phone-alt me-2"></i> (021) 1234 5678</p>
                <p class="small text-muted"><i class="fab fa-whatsapp me-2"></i> 0812 3456 7890</p>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<!-- Modal Alamat Favorit -->
<div class="modal fade" id="selectSenderAddressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-address-book me-2"></i> Pilih Alamat Pengirim</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="senderFavoriteList">
                <div class="text-center py-3 text-muted">Loading...</div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="selectReceiverAddressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-address-book me-2"></i> Pilih Alamat Penerima</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="receiverFavoriteList">
                <div class="text-center py-3 text-muted">Loading...</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pembayaran QRIS -->
<div class="modal fade" id="paymentModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-qrcode me-2"></i> Scan QRIS untuk Membayar
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="alert alert-warning">
                    <i class="fas fa-clock me-2"></i> 
                    <strong>Batas Pembayaran: <span id="countdownTimer">02:00:00</span></strong>
                    <div class="small">Segera selesaikan pembayaran sebelum kadaluarsa</div>
                </div>
                
                <div id="qrCodeContainer" class="mb-4">
                    <div class="bg-light p-4 rounded">
                        <i class="fas fa-spinner fa-spin fa-3x text-danger"></i>
                        <p class="mt-2">Memuat QR Code...</p>
                    </div>
                </div>
                
                <div class="payment-info-card bg-light p-3 rounded-3">
                    <h6 class="fw-bold text-danger">Atau transfer ke nomor ini:</h6>
                    <div class="bg-white p-3 rounded border">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <i class="fab fa-gopay fa-2x text-success me-2"></i>
                                <span class="fw-bold">GoPay / Bank Transfer</span>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <code class="fs-4 fw-bold text-danger">0813 1510 7200</code>
                                <button class="btn btn-sm btn-outline-danger ms-2" onclick="copyToClipboard('081315107200')">
                                    <i class="fas fa-copy"></i> Salin
                                </button>
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="row mt-2">
                            <div class="col-6 text-start">
                                <small class="text-muted">Atas Nama</small>
                                <p class="mb-0 fw-bold">Nisrina Nasywa Husnia</p>
                            </div>
                            <div class="col-6 text-start">
                                <small class="text-muted">Total Pembayaran</small>
                                <p class="mb-0 fw-bold text-danger" id="modalTotalAmount">Rp 0</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white p-3 rounded mt-3">
                        <p class="mb-2 fw-bold">Cara Membayar:</p>
                        <ol class="small text-start mb-0">
                            <li>Buka aplikasi <strong>GoPay / OVO / Dana / Mobile Banking</strong></li>
                            <li>Pilih menu <strong>Scan QRIS</strong> atau <strong>Transfer</strong></li>
                            <li>Scan QR code atau transfer ke nomor di atas</li>
                            <li>Masukkan nominal <strong id="paymentAmountInstruction">Rp 0</strong></li>
                            <li>Konfirmasi pembayaran</li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-home me-2"></i> Tutup
                </a>
                <button type="button" class="btn btn-success" id="confirmPaymentBtn">
                    <i class="fas fa-check-circle"></i> Saya Sudah Bayar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Order -->
<div class="modal fade" id="orderConfirmModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i> Order Berhasil!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-truck fa-4x text-success mb-3"></i>
                <h4>Pesanan Anda Telah Diterima!</h4>
                <p>Nomor Resi: <strong id="orderTrackingNumber">-</strong></p>
                <p>Silakan simpan nomor resi untuk melacak pengiriman Anda.</p>
                <hr>
                <p class="text-muted small">Status pembayaran akan diperbarui setelah kami menerima konfirmasi.</p>
            </div>
            <div class="modal-footer">
                <a href="{{ route('customer.shipments') }}" class="btn btn-primary">
                    <i class="fas fa-box"></i> Lihat Kiriman Saya
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// =====================================================
// VARIABLES
// =====================================================
let shippingCost = 0, courierFee = 0, insuranceFee = 0, selectedService = null, volumetricFactor = 4000;
let currentOrderData = null;
let paymentPollingInterval = null;
let paymentCode = null;
let provincesData = @json($provinces);
let citiesData = @json($cities);
let districtsData = @json($districts);

// =====================================================
// NOTIFICATION SYSTEM
// =====================================================
function showNotification(title, message, type = 'success', duration = 3000) {
    if ($('#notificationContainer').length === 0) {
        $('body').append('<div id="notificationContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>');
    }
    
    const icons = {
        success: '<i class="fas fa-check-circle"></i>',
        error: '<i class="fas fa-exclamation-circle"></i>',
        warning: '<i class="fas fa-exclamation-triangle"></i>',
        info: '<i class="fas fa-info-circle"></i>'
    };
    
    const titles = {
        success: 'Berhasil!',
        error: 'Gagal!',
        warning: 'Peringatan!',
        info: 'Informasi'
    };
    
    const notification = $(`
        <div class="notification-toast ${type}">
            <div class="notification-content">
                <div class="notification-icon">${icons[type]}</div>
                <div class="notification-text">
                    <div class="notification-title">${titles[type]}</div>
                    <div class="notification-message">${message}</div>
                </div>
                <div class="notification-close"><i class="fas fa-times"></i></div>
            </div>
        </div>
    `);
    
    $('#notificationContainer').append(notification);
    
    notification.find('.notification-close').on('click', function() {
        notification.css('animation', 'slideOutRight 0.3s ease-out');
        setTimeout(() => notification.remove(), 300);
    });
    
    setTimeout(() => {
        notification.css('animation', 'slideOutRight 0.3s ease-out');
        setTimeout(() => notification.remove(), 300);
    }, duration);
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Tersalin!', 'Nomor berhasil disalin', 'success', 2000);
    }).catch(() => {
        showNotification('Gagal', 'Gagal menyalin teks', 'error', 2000);
    });
}

function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#previewImg').attr('src', e.target.result);
            $('#imagePreview').show();
        };
        reader.readAsDataURL(file);
    } else {
        $('#imagePreview').hide();
    }
}

// Reset Form Function dengan Toast Notification (seperti yang sebelumnya)
function resetForm() {
    Swal.fire({
        title: 'Reset Form?',
        html: '<p class="mb-0">Apakah Anda yakin ingin mereset semua data yang sudah diisi?</p><small class="text-muted">Tindakan ini tidak dapat dibatalkan</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-undo-alt me-2"></i> Ya, Reset Form',
        cancelButtonText: '<i class="fas fa-times me-2"></i> Batal',
        reverseButtons: true,
        backdrop: true,
        customClass: {
            popup: 'rounded-4',
            confirmButton: 'btn btn-danger px-4',
            cancelButton: 'btn btn-secondary px-4'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Tampilkan loading sebentar
            Swal.fire({
                title: 'Meriset Form...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
                timer: 800,
                timerProgressBar: true,
                showConfirmButton: false
            });
            
            // Timer untuk reset setelah loading
            setTimeout(() => {
                // Reset semua field form
                document.getElementById('orderForm').reset();
                
                // Reset select dropdowns
                $('#receiver_city_id').html('<option value="">Pilih Kota</option>');
                $('#receiver_district_id').html('<option value="">Pilih Kecamatan</option>');
                $('#sender_city_id').html('<option value="">Pilih Kota</option>');
                $('#sender_district_id').html('<option value="">Pilih Kecamatan</option>');
                $('#pickup_branch_id').html('<option value="">Pilih Cabang</option>');
                
                // Reset service list
                $('#serviceList').html('<div class="text-center py-4 text-muted"><i class="fas fa-map-marker-alt fa-2x mb-2 opacity-50"></i><p>Pilih kota tujuan terlebih dahulu</p></div>');
                
                // Reset harga
                $('#shippingCostDisplay').text('Rp 0');
                $('#totalPriceDisplay').text('Rp 0');
                $('#shipping_cost').val('');
                $('#selectedService').val('');
                shippingCost = 0;
                courierFee = 0;
                insuranceFee = 0;
                
                // Reset checkbox terms
                $('#agreeTerms').prop('checked', false);
                
                // Reset payment method ke cash
                $('.payment-method-card').removeClass('active');
                $('.payment-method-card[data-method="cash"]').addClass('active');
                $('#payment_method').val('cash');
                $('#bankInfo').hide();
                $('#gopayInfo').hide();
                
                // Reset pickup/dropoff
                $('#pickup').prop('checked', true);
                $('#dropoff').prop('checked', false);
                $('#pickupTimeSection').show();
                $('#pickupBranchSection').hide();
                $('#courierFeeRow').hide();
                $('#pickupBranchInfo').hide();
                
                // Reset delivery option
                $('#delivery_to_home').prop('checked', true);
                $('#pickup_at_branch').prop('checked', false);
                
                // Reset asuransi
                $('#is_insured').prop('checked', false);
                $('#insuranceRow').hide();
                
                // Reset kategori
                $('.badge-category[data-category]').removeClass('active');
                $('.badge-category[data-category="Barang"]').addClass('active');
                $('#package_type').val('Barang');
                $('#itemCategorySection').show();
                
                $('.badge-category[data-item-category]').removeClass('active');
                $('.badge-category[data-item-category="Elektronik"]').addClass('active');
                $('#item_category').val('Elektronik');
                
                // Reset pickup time
                generatePickupTimesSimple();
                
                // Reset berat yang ditagih
                $('#billedWeight').text('1.00 kg');
                
                // Reset tombol submit
                $('#submitBtn').prop('disabled', true);
                
                // Tampilkan notifikasi toast sukses
                showNotification('Form Direset', 'Semua data form telah direset', 'success', 3000);
            }, 800);
        }
    });
}

// =====================================================
// LOAD FUNCTIONS
// =====================================================
function loadBranchesByCity(cityId) {
    if (!cityId) {
        $('#pickup_branch_id').html('<option value="">Pilih Cabang</option>');
        return;
    }
    
    // Ambil nama kota dari select option dan HAPUS kata "Kota"
    let cityName = $('#receiver_city_id option:selected').text();
    cityName = cityName.replace(/^Kota\s+/i, '');
    
    console.log('Loading branches for city:', cityName);
    
    $.ajax({
        url: '/get-branches-by-city-name',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            city_name: cityName
        },
        success: function(branches) {
            console.log('Branches response:', branches);
            let html = '<option value="">Pilih Cabang</option>';
            if (!branches || branches.length === 0) {
                html = '<option value="">Tidak ada cabang di kota ini</option>';
            } else {
                branches.forEach(branch => {
                    html += `<option value="${branch.id}">${branch.name} - ${branch.address}</option>`;
                });
            }
            $('#pickup_branch_id').html(html);
        },
        error: function(xhr) {
            console.error('Error loading branches:', xhr);
            $('#pickup_branch_id').html('<option value="">Gagal memuat cabang</option>');
        }
    });
}

function loadCities(provinceId, targetSelectId) {
    let citySelect = $(targetSelectId);
    citySelect.html('<option value="">Pilih Kota</option>');
    
    if (provinceId && citiesData && citiesData.length > 0) {
        let cities = citiesData.filter(c => c.province_id == provinceId);
        cities.forEach(city => {
            citySelect.append(`<option value="${city.id}">${city.name}</option>`);
        });
    }
}

function loadDistricts(cityId, targetSelectId) {
    let districtSelect = $(targetSelectId);
    districtSelect.html('<option value="">Pilih Kecamatan</option>');
    
    if (cityId && districtsData && districtsData.length > 0) {
        let districts = districtsData.filter(d => d.city_id == cityId);
        districts.forEach(district => {
            districtSelect.append(`<option value="${district.id}">${district.name}</option>`);
        });
    }
}

function loadFavoriteAddresses() {
    $.ajax({
        url: '/customer/address-book',
        method: 'GET',
        success: function(response) {
            let senderHtml = '<div class="list-group">';
            let receiverHtml = '<div class="list-group">';
            
            if (!response || response.length === 0) {
                senderHtml += '<div class="text-center py-3 text-muted">Belum ada alamat favorit</div>';
                receiverHtml += '<div class="text-center py-3 text-muted">Belum ada alamat favorit</div>';
            } else {
                response.forEach(addr => {
                    if (addr.type === 'sender') {
                        senderHtml += `
                            <div class="list-group-item list-group-item-action" onclick="selectFavoriteAddress('sender', ${addr.id}, '${escapeHtml(addr.name)}', '${escapeHtml(addr.phone)}', '${escapeHtml(addr.address)}', '${escapeHtml(addr.city)}', ${addr.province_id || 0}, ${addr.city_id || 0}, ${addr.district_id || 0})">
                                <div class="fw-bold">${escapeHtml(addr.name)}</div>
                                <div class="small text-muted">${escapeHtml(addr.phone)}</div>
                                <div class="small">${escapeHtml(addr.address)}, ${escapeHtml(addr.city)}</div>
                            </div>
                        `;
                    } else {
                        receiverHtml += `
                            <div class="list-group-item list-group-item-action" onclick="selectFavoriteAddress('receiver', ${addr.id}, '${escapeHtml(addr.name)}', '${escapeHtml(addr.phone)}', '${escapeHtml(addr.address)}', '${escapeHtml(addr.city)}', ${addr.province_id || 0}, ${addr.city_id || 0}, ${addr.district_id || 0})">
                                <div class="fw-bold">${escapeHtml(addr.name)}</div>
                                <div class="small text-muted">${escapeHtml(addr.phone)}</div>
                                <div class="small">${escapeHtml(addr.address)}, ${escapeHtml(addr.city)}</div>
                            </div>
                        `;
                    }
                });
            }
            
            senderHtml += '</div>';
            receiverHtml += '</div>';
            
            $('#senderFavoriteList').html(senderHtml);
            $('#receiverFavoriteList').html(receiverHtml);
        }
    });
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

function selectFavoriteAddress(type, id, name, phone, address, city, provinceId, cityId, districtId) {
    if (type === 'sender') {
        $('#sender_name').val(name);
        $('#sender_phone').val(phone);
        $('#sender_address').val(address);
        $('#sender_province_id').val(provinceId).trigger('change');
        setTimeout(() => {
            $('#sender_city_id').val(cityId).trigger('change');
            setTimeout(() => $('#sender_district_id').val(districtId), 100);
        }, 100);
        $('#selectSenderAddressModal').modal('hide');
    } else {
        $('#receiver_name').val(name);
        $('#receiver_phone').val(phone);
        $('#receiver_address').val(address);
        $('#receiver_province_id').val(provinceId).trigger('change');
        setTimeout(() => {
            $('#receiver_city_id').val(cityId).trigger('change');
            setTimeout(() => {
                $('#receiver_district_id').val(districtId);
                calculateShippingCost();
            }, 100);
        }, 100);
        $('#selectReceiverAddressModal').modal('hide');
    }
    checkFormComplete();
}

function saveToFavorite(type) {
    let data = { _token: '{{ csrf_token() }}', type: type };
    
    if (type === 'sender') {
        data.name = $('#sender_name').val();
        data.phone = $('#sender_phone').val();
        data.address = $('#sender_address').val();
        data.city = $('#sender_city_id option:selected').text() || '';
        data.province_id = $('#sender_province_id').val();
        data.city_id = $('#sender_city_id').val();
        data.district_id = $('#sender_district_id').val();
    } else {
        data.name = $('#receiver_name').val();
        data.phone = $('#receiver_phone').val();
        data.address = $('#receiver_address').val();
        data.city = $('#receiver_city_id option:selected').text() || '';
        data.province_id = $('#receiver_province_id').val();
        data.city_id = $('#receiver_city_id').val();
        data.district_id = $('#receiver_district_id').val();
    }
    
    if (!data.name || !data.phone || !data.address) {
        showNotification('Data Tidak Lengkap', 'Lengkapi data alamat terlebih dahulu', 'warning', 3000);
        return;
    }
    
    $.ajax({
        url: '/customer/address-book',
        method: 'POST',
        data: data,
        success: function(response) {
            if (response.success) {
                showNotification('Alamat Tersimpan', 'Alamat berhasil disimpan ke favorit!', 'success', 3000);
                loadFavoriteAddresses();
            } else {
                showNotification('Gagal', response.message || 'Gagal menyimpan alamat', 'error', 3000);
            }
        },
        error: function() {
            showNotification('Error', 'Gagal menyimpan alamat', 'error', 3000);
        }
    });
}

// =====================================================
// EVENT HANDLERS
// =====================================================
$('#delivery_to_home').on('change', function() {
    if ($(this).is(':checked')) {
        $('#pickupBranchSection').slideUp();
        $('#courierFeeRow').show();
        $('#pickupBranchInfo').hide();
        calculateCourierFee();
    }
});

$('#pickup_at_branch').on('change', function() {
    if ($(this).is(':checked')) {
        $('#pickupBranchSection').slideDown();
        $('#courierFeeRow').hide();
        $('#pickupBranchInfo').show();
        courierFee = 0;
        $('#courierFeeDisplay').text('Rp 0');
        updateTotalPrice();
    }
});

// Payment Method Selection
$('.payment-method-card').on('click', function() {
    $('.payment-method-card').removeClass('active');
    $(this).addClass('active');
    let method = $(this).data('method');
    $('#payment_method').val(method);
    
    if (method === 'transfer') {
        $('#bankInfo').slideDown();
        $('#gopayInfo').slideUp();
    } else if (method === 'e-wallet') {
        $('#bankInfo').slideUp();
        $('#gopayInfo').slideDown();
    } else {
        $('#bankInfo').slideUp();
        $('#gopayInfo').slideUp();
    }
});

$('#receiver_province_id').on('change', function() {
    let provinceId = $(this).val();
    loadCities(provinceId, '#receiver_city_id');
    $('#receiver_district_id').html('<option value="">Pilih Kecamatan</option>');
});

$('#receiver_city_id').on('change', function() {
    let cityId = $(this).val();
    loadDistricts(cityId, '#receiver_district_id');
    if (cityId) {
        loadBranchesByCity(cityId);
        // HITUNG ULANG DENGAN KOTA ASAL YANG SUDAH DIPILIH
        if ($('#sender_city_id').val()) {
            calculateShippingCost();
        }
    }
});

$('#sender_province_id').on('change', function() {
    let provinceId = $(this).val();
    loadCities(provinceId, '#sender_city_id');
    $('#sender_district_id').html('<option value="">Pilih Kecamatan</option>');
});

$('#weight').on('keyup change', function() {
    let weight = parseFloat($(this).val()) || 0;
    $('#billedWeight').text(weight.toFixed(2) + ' kg');
    // HITUNG ULANG JIKA KOTA SUDAH DIPILIH
    if ($('#sender_city_id').val() && $('#receiver_city_id').val()) {
        calculateShippingCost();
    }
});

// =====================================================
// CATEGORY SELECTION
// =====================================================
$(document).on('click', '.badge-category[data-category]', function() {
    $('.badge-category[data-category]').removeClass('active');
    $(this).addClass('active');
    $('#package_type').val($(this).data('category'));
    if ($(this).data('category') === 'Dokumen') {
        $('#itemCategorySection').slideUp();
    } else {
        $('#itemCategorySection').slideDown();
    }
});

$(document).on('click', '.badge-category[data-item-category]', function() {
    $('.badge-category[data-item-category]').removeClass('active');
    $(this).addClass('active');
    $('#item_category').val($(this).data('item-category'));
});

// =====================================================
// PICKUP TIME
// =====================================================
function generatePickupTimesSimple() {
    const now = new Date();
    const currentHour = now.getHours();
    let options = [];
    
    if (currentHour < 14) {
        options.push({ date: 'Hari Ini', timeRange: '10:00 - 14:00', isActive: currentHour >= 10 && currentHour < 14 });
    }
    if (currentHour < 18) {
        options.push({ date: 'Hari Ini', timeRange: '14:00 - 18:00', isActive: currentHour >= 14 && currentHour < 18 });
    }
    
    if (options.length === 0) {
        options.push({ date: 'Besok', timeRange: '10:00 - 14:00', isActive: false });
        options.push({ date: 'Besok', timeRange: '14:00 - 18:00', isActive: false });
    } else {
        if (!options.some(o => o.date === 'Besok' && o.timeRange === '10:00 - 14:00')) {
            options.push({ date: 'Besok', timeRange: '10:00 - 14:00', isActive: false });
        }
        if (!options.some(o => o.date === 'Besok' && o.timeRange === '14:00 - 18:00')) {
            options.push({ date: 'Besok', timeRange: '14:00 - 18:00', isActive: false });
        }
    }
    
    let html = '';
    let firstActive = null;
    options.forEach(opt => {
        let activeClass = opt.isActive ? 'active' : '';
        if (opt.isActive && !firstActive) firstActive = opt;
        html += `<div class="col-6"><div class="pickup-time-btn ${activeClass}" data-date="${opt.date}" data-time="${opt.timeRange}">
            <div class="fw-bold">${opt.date}</div>
            <div class="small">${opt.timeRange}</div>
        </div></div>`;
    });
    
    $('#pickupTimeOptions').html(html);
    
    if (firstActive) {
        $('#pickup_date').val(firstActive.date);
        $('#pickup_time').val(firstActive.timeRange);
    } else if (options.length > 0) {
        $('#pickup_date').val(options[0].date);
        $('#pickup_time').val(options[0].timeRange);
        $('.pickup-time-btn').first().addClass('active');
    }
    
    $(document).off('click', '.pickup-time-btn').on('click', '.pickup-time-btn', function() {
        $('.pickup-time-btn').removeClass('active');
        $(this).addClass('active');
        $('#pickup_date').val($(this).data('date'));
        $('#pickup_time').val($(this).data('time'));
    });
}

// =====================================================
// SHIPPING CALCULATION
// =====================================================
function calculateShippingCost() {
    // Ambil kota asal - HAPUS KATA "Kota" dari depan
    let originCity = $('#sender_city_id option:selected').text();
    let destinationCity = $('#receiver_city_id option:selected').text();
    let weight = $('#weight').val();
    
    // HAPUS KATA "Kota" dari awal string jika ada
    originCity = originCity.replace(/^(Kabupaten|Kota|Kab\.)\s+/i, '');
    destinationCity = destinationCity.replace(/^(Kabupaten|Kota|Kab\.)\s+/i, '');
    
    console.log('Origin:', originCity, 'Destination:', destinationCity, 'Weight:', weight);
    
    if (originCity && destinationCity && weight > 0) {
        $('#serviceList').html('<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat tarif...</div>');
        $.ajax({
            url: '/get-shipping-cost',
            method: 'POST',
            data: { 
                _token: '{{ csrf_token() }}', 
                origin_city: originCity, 
                destination_city: destinationCity, 
                weight: weight, 
                service_type: selectedService || 'reguler' 
            },
            success: function(response) {
                if (response.success) {
                    shippingCost = response.price;
                    $('#shippingCostDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost));
                    $('#shipping_cost').val(shippingCost);
                    updateTotalPrice();
                    loadServices(originCity, destinationCity, weight);
                } else {
                    $('#serviceList').html('<div class="alert alert-warning">' + (response.message || 'Tarif tidak tersedia') + '</div>');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                $('#serviceList').html('<div class="alert alert-danger">Gagal memuat tarif</div>');
            }
        });
    }
}

function loadServices(originCity, destinationCity, weight) {
    console.log('Loading services for:', originCity, '->', destinationCity, weight);
    $.ajax({
        url: '{{ route("hitung-tarif") }}',
        method: 'POST',
        data: { 
            _token: '{{ csrf_token() }}', 
            origin_city: originCity, 
            destination_city: destinationCity, 
            weight: weight 
        },
        success: function(response) {
            console.log('Services response:', response);
            if (response.success && response.rates && response.rates.length > 0) {
                let html = '';
                response.rates.forEach(rate => {
                    let serviceName = rate.service_type === 'reguler' ? 'REG (Reguler)' : 'OND (One Day)';
                    html += `<div class="service-option" data-service="${rate.service_type}" data-price="${rate.price}" data-days="${rate.days}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><strong>${serviceName}</strong>
                            <div class="small text-muted">Estimasi ${rate.days} hari</div></div>
                            <div class="text-end"><div class="fw-bold text-danger">Rp ${new Intl.NumberFormat('id-ID').format(rate.price)}</div>
                            <div class="small text-muted">${rate.price_per_kg}/kg</div></div>
                        </div>
                    </div>`;
                });
                $('#serviceList').html(html);
                $('#asuransiSection').show();
            } else {
                $('#serviceList').html('<div class="alert alert-warning">Tidak ada layanan tersedia untuk rute ${originCity} ke ${destinationCity}</div>');
            }
        },
        error: function(xhr) {
            console.error('Services error:', xhr);
            $('#serviceList').html('<div class="alert alert-danger">Gagal memuat layanan</div>');
        }
    });
}

// Event handler untuk kota asal (pengirim)
$('#sender_city_id').on('change', function() {
    let cityId = $(this).val();
    loadDistricts(cityId, '#sender_district_id');
    
    // Hitung ulang ongkir jika kota tujuan sudah dipilih
    if ($('#receiver_city_id').val()) {
        calculateShippingCost();
    }
});

$(document).on('click', '.service-option', function() {
    $('.service-option').removeClass('active');
    $(this).addClass('active');
    selectedService = $(this).data('service');
    shippingCost = $(this).data('price');
    $('#selectedService').val(selectedService);
    $('#shippingCostDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost));
    $('#shipping_cost').val(shippingCost);
    updateTotalPrice();
    checkFormComplete();
});

function calculateCourierFee() {
    let isDeliveryToHome = $('#delivery_to_home').is(':checked');
    let districtId = $('#receiver_district_id').val();
    
    if (!isDeliveryToHome) {
        courierFee = 0;
        $('#courierFeeRow').hide();
        $('#courierFeeDisplay').text('Rp 0');
        updateTotalPrice();
        return;
    }
    
    if (isDeliveryToHome && districtId) {
        $.ajax({
            url: '/get-courier-fee',
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', branch_id: 19, district_id: districtId },
            success: function(response) {
                courierFee = response.fee;
                $('#courierFeeDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(courierFee));
                $('#courierFeeRow').show();
                updateTotalPrice();
            },
            error: function() {
                courierFee = 15000;
                $('#courierFeeDisplay').text('Rp 15.000');
                $('#courierFeeRow').show();
                updateTotalPrice();
            }
        });
    } else {
        courierFee = 0;
        $('#courierFeeRow').hide();
        updateTotalPrice();
    }
}

function updateTotalPrice() {
    let total = shippingCost + courierFee + insuranceFee;
    $('#totalPriceDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(total));
}

$('#is_insured').on('change', function() {
    insuranceFee = $(this).is(':checked') ? Math.round(shippingCost * 0.05) : 0;
    $('#insuranceDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(insuranceFee));
    $('#insuranceRow').toggle($(this).is(':checked'));
    updateTotalPrice();
});

$('#pickup').on('change', function() {
    if ($(this).is(':checked')) {
        $('#pickupTimeSection').show();
        calculateCourierFee();
    }
});

$('#dropoff').on('change', function() {
    if ($(this).is(':checked')) {
        $('#pickupTimeSection').hide();
        courierFee = 0;
        $('#courierFeeRow').hide();
        updateTotalPrice();
    }
});

function calculateVolumetricWeight() {
    let length = parseFloat($('#length').val()) || 0;
    let width = parseFloat($('#width').val()) || 0;
    let height = parseFloat($('#height').val()) || 0;
    
    if (length > 0 && width > 0 && height > 0) {
        let volumetric = Math.round((length * width * height) / volumetricFactor * 100) / 100;
        $('#volumetricWeight').text(volumetric);
        $('#volumetricInfo').show();
        let actualWeight = parseFloat($('#weight').val()) || 0;
        let billedWeight = Math.max(actualWeight, volumetric);
        $('#billedWeight').text(billedWeight.toFixed(2) + ' kg');
        $('#weight').val(billedWeight.toFixed(2));
        calculateShippingCost();
    } else {
        $('#volumetricInfo').hide();
        let weight = parseFloat($('#weight').val()) || 0;
        $('#billedWeight').text(weight.toFixed(2) + ' kg');
    }
}

$('#length, #width, #height').on('keyup change', calculateVolumetricWeight);
$('#weight').on('keyup change', function() {
    let weight = parseFloat($(this).val()) || 0;
    $('#billedWeight').text(weight.toFixed(2) + ' kg');
    calculateShippingCost();
});

// =====================================================
// CHECK FORM COMPLETE (SEDERHANA)
// =====================================================
function checkFormComplete() {
    let receiverName = $('#receiver_name').val();
    let receiverPhone = $('#receiver_phone').val();
    let receiverAddress = $('#receiver_address').val();
    let receiverCity = $('#receiver_city_id').val();
    let weight = $('#weight').val();
    let itemName = $('#item_name').val();
    let selectedServiceVal = $('#selectedService').val();
    let agreeTerms = $('#agreeTerms').is(':checked');
    let isPickupBranch = $('#pickup_at_branch').is(':checked');
    let hasValidAddress = isPickupBranch ? true : (receiverAddress && receiverCity);
    
    if (receiverName && receiverPhone && hasValidAddress && weight > 0 && itemName && selectedServiceVal && agreeTerms) {
        $('#submitBtn').prop('disabled', false);
    } else {
        $('#submitBtn').prop('disabled', true);
    }
}

$('#receiver_city_id, #weight, #item_name, #receiver_name, #receiver_phone, #receiver_address, #delivery_to_home, #pickup_at_branch, #pickup_branch_id').on('change keyup', function() {
    if ($('#receiver_city_id').val()) calculateShippingCost();
    checkFormComplete();
});

$('#receiver_district_id').on('change', function() { calculateCourierFee(); });
$('#agreeTerms').on('change', checkFormComplete);

// =====================================================
// PAYMENT SYSTEM
// =====================================================
function formatRupiah(amount) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
}

function startCountdown() {
    const timerElement = document.getElementById('countdownTimer');
    if (!timerElement) return;
    if (window.countdownInterval) clearInterval(window.countdownInterval);
    
    const updateTimer = () => {
        if (!window.paymentExpiry) {
            window.paymentExpiry = new Date();
            window.paymentExpiry.setHours(window.paymentExpiry.getHours() + 2);
        }
        const now = new Date();
        const diff = window.paymentExpiry - now;
        if (diff <= 0) {
            clearInterval(window.countdownInterval);
            timerElement.textContent = '00:00:00';
            timerElement.classList.add('text-danger');
            $('#confirmPaymentBtn').prop('disabled', true);
            return;
        }
        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % 3600000) / (1000 * 60));
        const seconds = Math.floor((diff % 60000) / 1000);
        timerElement.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    };
    updateTimer();
    window.countdownInterval = setInterval(updateTimer, 1000);
}

function startPaymentPolling() {
    if (paymentPollingInterval) {
        clearInterval(paymentPollingInterval);
    }
    
    paymentPollingInterval = setInterval(async () => {
        if (!paymentCode) {
            return;
        }
        
        try {
            const response = await fetch('/customer/check-payment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ payment_code: paymentCode })
            });
            
            const data = await response.json();
            
            if (data.success && data.payment_status === 'paid') {
                clearInterval(paymentPollingInterval);
                if (window.countdownInterval) clearInterval(window.countdownInterval);
                
                const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
                if (modal) modal.hide();
                
                showPaymentSuccess(data.tracking_number || currentOrderData?.tracking_number);
            } else if (data.status === 'expired') {
                clearInterval(paymentPollingInterval);
                if (window.countdownInterval) clearInterval(window.countdownInterval);
                showNotification('Pembayaran Kadaluarsa', 'Kode pembayaran telah kadaluarsa', 'error', 3000);
                const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
                if (modal) modal.hide();
            }
        } catch (error) {
            console.error('Payment check error:', error);
        }
    }, 5000);
}

function showPaymentModal(amount, paymentMethod, orderData) {
    if (!orderData.payment_code) {
        alert('Kode pembayaran tidak ditemukan');
        return;
    }
    
    $('#modalTotalAmount').text(formatRupiah(amount));
    $('#paymentAmountInstruction').text(formatRupiah(amount));
    
    if (orderData.payment_qr_code) {
        $('#qrCodeContainer').html(`<div class="bg-white p-3 rounded border text-center">
            <img src="${orderData.payment_qr_code}" alt="QR Code" class="img-fluid" style="max-width: 250px;">
            <p class="mt-2 small text-success"><i class="fas fa-check-circle"></i> QRIS Resmi - Bisa discan dengan GoPay/OVO/Dana</p>
        </div>`);
    }
    
    window.paymentExpiry = new Date();
    window.paymentExpiry.setHours(window.paymentExpiry.getHours() + 2);
    paymentCode = orderData.payment_code;
    currentOrderData = orderData;
    
    $('#confirmPaymentBtn').off('click').on('click', function() {
        if (currentOrderData && paymentCode) {
            bootstrap.Modal.getInstance(document.getElementById('paymentModal')).hide();
            window.location.href = '/customer/shipment-detail/' + currentOrderData.shipment_id;
        }
    });
    
    var paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    paymentModal.show();
    
    startCountdown();
    startPaymentPolling();
}

function showPaymentSuccess(trackingNumber) {
    $('#orderTrackingNumber').text(trackingNumber);
    var orderConfirmModal = new bootstrap.Modal(document.getElementById('orderConfirmModal'));
    orderConfirmModal.show();
    showNotification('Pembayaran Berhasil', 'Pesanan Anda telah dikonfirmasi!', 'success', 3000);
}

// PERBAIKAN - Ganti fungsi submitOrderToServer dengan ini
function submitOrderToServer(orderData) {
    $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
    
    // Buat FormData baru untuk mengirim file
    var formData = new FormData();
    
    // Loop semua data orderData dan append ke FormData
    Object.keys(orderData).forEach(function(key) {
        if (orderData[key] !== undefined && orderData[key] !== null) {
            // Jika file (photo), append dengan cara khusus
            if (key === 'photo' && orderData[key] instanceof File) {
                formData.append(key, orderData[key]);
            } else {
                formData.append(key, orderData[key]);
            }
        }
    });
    
    $.ajax({
        url: '{{ route("customer.store-order") }}',
        method: 'POST',
        data: formData,
        processData: false,  // PENTING: Jangan proses data
        contentType: false,  // PENTING: Biarkan browser set content type dengan boundary
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                if (response.payment_status === 'unpaid' && (response.payment_method === 'e-wallet' || response.payment_method === 'transfer')) {
                    response.shipment_id = response.shipment_id;
                    showPaymentModal(response.total_amount, response.payment_method, response);
                } else {
                    $('#orderTrackingNumber').text(response.tracking_number);
                    var orderConfirmModal = new bootstrap.Modal(document.getElementById('orderConfirmModal'));
                    orderConfirmModal.show();
                    showNotification('Order Berhasil', 'Pesanan Anda telah berhasil dibuat!', 'success', 3000);
                    // Reset form setelah sukses
                    setTimeout(function() {
                        if (response.payment_method === 'cash') {
                            window.location.href = '{{ route("customer.shipments") }}';
                        }
                    }, 2000);
                }
                $('#submitBtn').prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i> Buat Pesanan');
            } else {
                showNotification('Order Gagal', response.message || 'Terjadi kesalahan', 'error', 4000);
                $('#submitBtn').prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i> Buat Pesanan');
            }
        },
        error: function(xhr) {
            console.error('AJAX Error:', xhr);
            let errorMsg = xhr.responseJSON?.message || 'Terjadi kesalahan';
            if (xhr.status === 422) {
                // Validation error
                let errors = xhr.responseJSON?.errors || {};
                errorMsg = Object.values(errors).flat().join(', ') || 'Data tidak valid';
            }
            showNotification('Error', errorMsg, 'error', 4000);
            $('#submitBtn').prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i> Buat Pesanan');
        }
    });
}

// Submit order - MANUAL (tanpa Midtrans)
$('#orderForm').on('submit', function(e) {
    e.preventDefault();
    
    if (!$('#agreeTerms').is(':checked')) {
        showNotification('Syarat & Ketentuan', 'Anda harus menyetujui syarat dan ketentuan', 'warning', 3000);
        return;
    }
    
    const totalAmount = parseInt($('#totalPriceDisplay').text().replace(/[^0-9]/g, '')) || 0;
    const paymentMethod = $('#payment_method').val();
    
    if (totalAmount <= 0) {
        showNotification('Error', 'Total pembayaran tidak valid', 'error', 3000);
        return;
    }
    
    var formData = new FormData(this);
    formData.set('total_amount', totalAmount);
    
    $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
    
    $.ajax({
        url: '{{ route("customer.store-order") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                if (response.payment_method === 'cash') {
                    // Cash: langsung sukses
                    showPaymentSuccess(response.tracking_number);
                } else if (response.payment_code) {
                    // Transfer/E-Wallet: tampilkan modal pembayaran
                    showPaymentModal(response.total_amount, response.payment_method, response);
                }
            } else {
                showNotification('Order Gagal', response.message || 'Terjadi kesalahan', 'error', 4000);
                $('#submitBtn').prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i> Buat Pesanan');
            }
        },
        error: function(xhr) {
            let errorMsg = xhr.responseJSON?.message || 'Terjadi kesalahan';
            if (xhr.status === 422) {
                let errors = xhr.responseJSON?.errors || {};
                errorMsg = Object.values(errors).flat().join(', ');
            }
            showNotification('Error', errorMsg, 'error', 4000);
            $('#submitBtn').prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i> Buat Pesanan');
        }
    });
});

// =====================================================
// INITIALIZE
// =====================================================
$(document).ready(function() {
    loadFavoriteAddresses();
    calculateVolumetricWeight();
    generatePickupTimesSimple();
    checkFormComplete();
    
    let initialCityId = $('#receiver_city_id').val();
    if (initialCityId) {
        loadBranchesByCity(initialCityId);
    }
});

// =====================================================
// REAL-TIME VALIDATION & ERROR MESSAGES (FIXED)
// =====================================================

// Fungsi untuk menampilkan error pada field
function showFieldError(fieldId, message) {
    let field = $('#' + fieldId);
    let formGroup = field.closest('.mb-3, .row.g-3 > div, .col-md-6, .col-md-4, .col-12, .form-check');
    
    // Hapus error lama
    formGroup.find('.invalid-feedback').remove();
    field.removeClass('is-invalid');
    
    // Tambah class invalid
    field.addClass('is-invalid');
    
    // Tambah pesan error
    let errorDiv = $('<div class="invalid-feedback" style="display: block;">' + message + '</div>');
    formGroup.append(errorDiv);
}

// Fungsi untuk menghapus error dari field
function clearFieldError(fieldId) {
    let field = $('#' + fieldId);
    let formGroup = field.closest('.mb-3, .row.g-3 > div, .col-md-6, .col-md-4, .col-12, .form-check');
    field.removeClass('is-invalid');
    formGroup.find('.invalid-feedback').remove();
}

// Validasi semua field
function validateAllFields() {
    let isValid = true;
    
    // === DATA PENGIRIM ===
    if (!$('#sender_name').val() || $('#sender_name').val().trim() === '') {
        showFieldError('sender_name', 'Nama pengirim harus diisi');
        isValid = false;
    } else {
        clearFieldError('sender_name');
    }
    
    if (!$('#sender_phone').val() || $('#sender_phone').val().trim() === '') {
        showFieldError('sender_phone', 'Nomor telepon pengirim harus diisi');
        isValid = false;
    } else if (!/^[0-9]{10,13}$/.test($('#sender_phone').val())) {
        showFieldError('sender_phone', 'Nomor telepon harus 10-13 digit angka');
        isValid = false;
    } else {
        clearFieldError('sender_phone');
    }
    
    if (!$('#sender_address').val() || $('#sender_address').val().trim() === '') {
        showFieldError('sender_address', 'Alamat pengirim harus diisi');
        isValid = false;
    } else {
        clearFieldError('sender_address');
    }
    
    // === DATA PENERIMA ===
    if (!$('#receiver_name').val() || $('#receiver_name').val().trim() === '') {
        showFieldError('receiver_name', 'Nama penerima harus diisi');
        isValid = false;
    } else {
        clearFieldError('receiver_name');
    }
    
    if (!$('#receiver_phone').val() || $('#receiver_phone').val().trim() === '') {
        showFieldError('receiver_phone', 'Nomor telepon penerima harus diisi');
        isValid = false;
    } else if (!/^[0-9]{10,13}$/.test($('#receiver_phone').val())) {
        showFieldError('receiver_phone', 'Nomor telepon harus 10-13 digit angka');
        isValid = false;
    } else {
        clearFieldError('receiver_phone');
    }
    
    if (!$('#receiver_province_id').val()) {
        showFieldError('receiver_province_id', 'Provinsi penerima harus dipilih');
        isValid = false;
    } else {
        clearFieldError('receiver_province_id');
    }
    
    if (!$('#receiver_city_id').val()) {
        showFieldError('receiver_city_id', 'Kota penerima harus dipilih');
        isValid = false;
    } else {
        clearFieldError('receiver_city_id');
    }
    
    // Kondisi khusus: jika pilih "Diantar ke Rumah", alamat harus diisi
    let isDeliveryToHome = $('#delivery_to_home').is(':checked');
    if (isDeliveryToHome && (!$('#receiver_address').val() || $('#receiver_address').val().trim() === '')) {
        showFieldError('receiver_address', 'Alamat penerima harus diisi');
        isValid = false;
    } else {
        clearFieldError('receiver_address');
    }
    
    // === INFORMASI BARANG ===
    if (!$('#item_name').val() || $('#item_name').val().trim() === '') {
        showFieldError('item_name', 'Nama barang harus diisi');
        isValid = false;
    } else {
        clearFieldError('item_name');
    }
    
    let weight = parseFloat($('#weight').val());
    if (isNaN(weight) || weight <= 0) {
        showFieldError('weight', 'Berat barang harus diisi dan lebih dari 0 kg');
        isValid = false;
    } else {
        clearFieldError('weight');
    }
    
    // === LAYANAN ===
    if (!$('#selectedService').val()) {
        // Hapus error message lama jika ada
        $('#serviceErrorMsg').remove();
        $('#serviceList').append('<div class="alert alert-danger mt-2 fade show" id="serviceErrorMsg"><i class="fas fa-exclamation-circle me-1"></i> Silakan pilih layanan pengiriman terlebih dahulu</div>');
        isValid = false;
    } else {
        $('#serviceErrorMsg').remove();
    }
    
    // === SYARAT & KETENTUAN ===
    if (!$('#agreeTerms').is(':checked')) {
        $('#agreeTerms').addClass('is-invalid');
        let formCheck = $('#agreeTerms').closest('.form-check');
        formCheck.find('.invalid-feedback').remove();
        formCheck.append('<div class="invalid-feedback" style="display: block;">Anda harus menyetujui syarat & ketentuan</div>');
        isValid = false;
    } else {
        $('#agreeTerms').removeClass('is-invalid');
        $('#agreeTerms').closest('.form-check').find('.invalid-feedback').remove();
    }
    
    return isValid;
}

// Event listener untuk validasi real-time (TANPA duplikasi)
$(document).ready(function() {
    // Validasi semua field setiap ada perubahan
    $('#sender_name, #sender_phone, #sender_address, #receiver_name, #receiver_phone, #receiver_address, #receiver_province_id, #receiver_city_id, #item_name, #weight, #delivery_to_home, #pickup_at_branch, #agreeTerms').on('input change click', function() {
        validateAllFields();
        
        // Check form complete untuk tombol submit
        let receiverName = $('#receiver_name').val();
        let receiverPhone = $('#receiver_phone').val();
        let receiverAddress = $('#receiver_address').val();
        let receiverCity = $('#receiver_city_id').val();
        let weightVal = $('#weight').val();
        let itemName = $('#item_name').val();
        let selectedServiceVal = $('#selectedService').val();
        let agreeTerms = $('#agreeTerms').is(':checked');
        let isPickupBranch = $('#pickup_at_branch').is(':checked');
        let hasValidAddress = isPickupBranch ? true : (receiverAddress && receiverCity);
        
        if (receiverName && receiverPhone && hasValidAddress && weightVal > 0 && itemName && selectedServiceVal && agreeTerms) {
            $('#submitBtn').prop('disabled', false);
        } else {
            $('#submitBtn').prop('disabled', true);
        }
    });
    
    // Khusus untuk service option (karena pakai event click)
    $(document).on('click', '.service-option', function() {
        setTimeout(function() {
            validateAllFields();
            if ($('#selectedService').val()) {
                $('#submitBtn').prop('disabled', false);
            }
        }, 100);
    });
});

// =====================================================
// STEP INDICATOR UPDATE
// =====================================================

// Fungsi untuk mengecek apakah section sudah lengkap
function isStepComplete(step) {
    switch(step) {
        case 1: // Data Pengirim
            let senderName = $('#sender_name').val();
            let senderPhone = $('#sender_phone').val();
            let senderAddress = $('#sender_address').val();
            return (senderName && senderName.trim() !== '' && 
                    senderPhone && senderPhone.trim() !== '' && 
                    senderAddress && senderAddress.trim() !== '');
            
        case 2: // Data Penerima
            let receiverName = $('#receiver_name').val();
            let receiverPhone = $('#receiver_phone').val();
            let receiverProvince = $('#receiver_province_id').val();
            let receiverCity = $('#receiver_city_id').val();
            
            let isDeliveryToHome = $('#delivery_to_home').is(':checked');
            let receiverAddress = $('#receiver_address').val();
            let hasValidAddress = isDeliveryToHome ? (receiverAddress && receiverAddress.trim() !== '') : true;
            
            return (receiverName && receiverName.trim() !== '' && 
                    receiverPhone && receiverPhone.trim() !== '' && 
                    receiverProvince && receiverCity && hasValidAddress);
            
        case 3: // Informasi Barang
            let itemName = $('#item_name').val();
            let weight = $('#weight').val();
            return (itemName && itemName.trim() !== '' && 
                    weight && parseFloat(weight) > 0);
            
        case 4: // Pilih Layanan
            let selectedService = $('#selectedService').val();
            return (selectedService && selectedService !== '');
            
        case 5: // Pembayaran
            let paymentMethod = $('#payment_method').val();
            let agreeTerms = $('#agreeTerms').is(':checked');
            return (paymentMethod && agreeTerms);
            
        default:
            return false;
    }
}

// Fungsi untuk update semua step indicator
function updateStepIndicators() {
    for (let i = 1; i <= 5; i++) {
        let stepElement = $('#step' + i);
        let isComplete = isStepComplete(i);
        let isActive = false;
        
        // Tentukan step yang aktif (step pertama yang belum lengkap)
        if (i === 1) {
            isActive = true;
            for (let j = 2; j <= 5; j++) {
                if (isStepComplete(j-1)) {
                    isActive = false;
                } else {
                    break;
                }
            }
        } else {
            // Cek apakah semua step sebelumnya sudah lengkap
            let allPreviousComplete = true;
            for (let j = 1; j < i; j++) {
                if (!isStepComplete(j)) {
                    allPreviousComplete = false;
                    break;
                }
            }
            isActive = allPreviousComplete && !isStepComplete(i);
        }
        
        // Update class
        stepElement.removeClass('active completed');
        if (isComplete) {
            stepElement.addClass('completed');
        }
        if (isActive) {
            stepElement.addClass('active');
        }
    }
    
    // Update garis penghubung
    $('.step-line').each(function(index) {
        let lineStep = index + 1;
        if (isStepComplete(lineStep)) {
            $(this).addClass('completed');
        } else {
            $(this).removeClass('completed');
        }
    });
}

// Fungsi untuk scroll ke step yang aktif
function scrollToActiveStep() {
    let activeStep = $('.step.active');
    if (activeStep.length) {
        $('html, body').animate({
            scrollTop: activeStep.offset().top - 100
        }, 500);
    }
}

// Event listener untuk update step indicator setiap ada perubahan form
$(document).ready(function() {
    // Update step indicator saat ada perubahan di form
    $('#sender_name, #sender_phone, #sender_address, #receiver_name, #receiver_phone, #receiver_province_id, #receiver_city_id, #receiver_address, #item_name, #weight, #selectedService, #payment_method, #agreeTerms, #delivery_to_home, #pickup_at_branch').on('input change click', function() {
        updateStepIndicators();
    });
    
    // Khusus untuk service option
    $(document).on('click', '.service-option', function() {
        setTimeout(function() {
            updateStepIndicators();
        }, 100);
    });
    
    // Initial update
    updateStepIndicators();
});

// Fungsi untuk auto scroll ke section yang belum diisi
function autoScrollToIncomplete() {
    for (let i = 1; i <= 5; i++) {
        if (!isStepComplete(i)) {
            switch(i) {
                case 1:
                    $('html, body').animate({
                        scrollTop: $('.card:eq(0)').offset().top - 80
                    }, 500);
                    break;
                case 2:
                    $('html, body').animate({
                        scrollTop: $('.card:eq(1)').offset().top - 80
                    }, 500);
                    break;
                case 3:
                    $('html, body').animate({
                        scrollTop: $('.card:eq(2)').offset().top - 80
                    }, 500);
                    break;
                case 4:
                    $('html, body').animate({
                        scrollTop: $('.card:eq(5)').offset().top - 80
                    }, 500);
                    break;
                case 5:
                    $('html, body').animate({
                        scrollTop: $('.card:eq(6)').offset().top - 80
                    }, 500);
                    break;
            }
            break;
        }
    }
}

// Panggil auto scroll ketika tombol submit diklik tapi belum lengkap
$('#submitBtn').on('click', function(e) {
    if ($('#submitBtn').prop('disabled')) {
        e.preventDefault();
        autoScrollToIncomplete();
        showNotification('Perhatian', 'Lengkapi semua data terlebih dahulu', 'warning', 3000);
    }
});

// Navbar Scroll Effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNavbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Active link animation on page load
document.addEventListener('DOMContentLoaded', function() {
    const activeLink = document.querySelector('.nav-link.active');
    if (activeLink) {
        setTimeout(() => {
            activeLink.style.animation = 'none';
            activeLink.offsetHeight;
            activeLink.style.animation = null;
        }, 100);
    }
});
</script>
</body>
</html>