<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $companyName ?? 'EkspedisiOnline')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f5f5f5;
            padding-top: 76px;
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

/* Active Route Indicator untuk mobile */
@media (max-width: 768px) {
    .nav-link.active {
        background: #fff5f5;
        border-radius: 12px;
    }
}
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 12px;
            margin-top: 10px;
        }
        
        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .dropdown-item:hover {
            background-color: #ffe5e5;
            color: #e60012;
        }
        
        /* Notification Dropdown Styles */
        .notification-dropdown {
            width: 380px;
            max-height: 500px;
            overflow-y: auto;
            padding: 0;
        }
        
        .notification-item {
            border-bottom: 1px solid #eee;
            padding: 12px 15px;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .notification-item:hover {
            background: #f8f9fa;
        }
        
        .notification-item.unread {
            background: #ffe5e5;
        }
        
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .notification-icon.shipment { background: #e60012; color: white; }
        .notification-icon.payment { background: #28a745; color: white; }
        .notification-icon.cancellation { background: #dc3545; color: white; }
        .notification-icon.delivered { background: #17a2b8; color: white; }
        
        .notification-time {
            font-size: 11px;
            color: #999;
        }
        
        footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 0 20px;
            margin-top: 50px;
        }
        
        footer a {
            color: #fff;
            text-decoration: none;
            opacity: 0.7;
        }
        
        footer a:hover {
            opacity: 1;
            color: #e60012;
        }
        
        .btn-hover-scale {
            transition: transform 0.2s ease;
        }
        
        .btn-hover-scale:hover {
            transform: scale(1.05);
        }
        
        @media (max-width: 768px) {
            body { padding-bottom: 70px; }
            .notification-dropdown {
                width: 320px;
                position: fixed !important;
                right: 10px !important;
                left: auto !important;
            }
            .navbar-collapse {
                background: white;
                padding: 15px;
                border-radius: 12px;
                margin-top: 10px;
                max-height: 80vh;
                overflow-y: auto;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>

<!-- Navbar Fixed - Versi Modern -->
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
                            @if($customer->photo && file_exists(storage_path('app/public/' . $customer->photo)))
                                <img src="{{ asset('storage/' . $customer->photo) }}" alt="Profile" class="profile-avatar-img">
                            @else
                                <i class="fas fa-user-circle profile-avatar-icon"></i>
                            @endif
                        </div>
                        <span class="profile-name">{{ $customer->name }}</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('customer.profile') }}">
                                <i class="fas fa-id-card me-3"></i> Profil Saya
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

<!-- MAIN CONTENT -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                @if(isset($logoWhite) && $logoWhite && file_exists(public_path($logoWhite)))
                    <img src="{{ asset($logoWhite) }}" alt="Logo" height="40" class="mb-3">
                @else
                    <h5><i class="fas fa-truck"></i> {{ $companyName ?? 'EkspedisiOnline' }}</h5>
                @endif
                <p class="text-white-50 small mt-2">
                    {{ $companyTagline ?? 'Layanan pengiriman terpercaya ke seluruh Indonesia.' }}
                </p>
            </div>
            <div class="col-md-2 mb-4">
                <h6>Tentang Kami</h6>
                <ul class="list-unstyled text-white-50 small">
                    <li><a href="{{ route('customer.about') }}">Profil Perusahaan</a></li>
                    <li><a href="{{ route('customer.contact') }}">Hubungi Kami</a></li>
                    <li><a href="{{ route('customer.faq') }}">FAQ</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6>Layanan</h6>
                <ul class="list-unstyled text-white-50 small">
                    <li><a href="{{ route('customer.single-order') }}">Kirim Paket</a></li>
                    <li><a href="{{ route('customer.cek-tarif') }}">Cek Tarif</a></li>
                    <li><a href="{{ route('customer.drop-points') }}">Drop Point</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6>Kontak</h6>
                <ul class="list-unstyled text-white-50 small">
                    <li><i class="fas fa-map-marker-alt me-2"></i> {{ isset($contact) ? $contact->address : 'Jl. Raya Tajem No. 234, Yogyakarta' }}</li>
                    <li><i class="fas fa-phone me-2"></i> {{ isset($contact) ? $contact->phone : '+62 812 3456 7890' }}</li>
                    <li><i class="fas fa-envelope me-2"></i> {{ isset($contact) ? $contact->email : 'info@ekspedisionline.com' }}</li>
                </ul>
            </div>
        </div>
        <hr class="bg-secondary">
        <div class="text-center small text-white-50">
            © {{ date('Y') }} {{ $companyName ?? 'EkspedisiOnline' }}. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// =============================================
// NOTIFICATION SYSTEM - WORKING VERSION
// =============================================

let notificationList = [];
let notificationInterval = null;

// Load notifications from server
function loadNotifications() {
    const notificationContainer = document.getElementById('notificationList');
    if (!notificationContainer) return;
    
    fetch('/customer/notifications', { 
        headers: { 
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            notificationList = data.notifications || [];
            updateNotificationDropdown();
            updateNotificationBadge(data.unread_count || 0);
        }
    })
    .catch(error => console.error('Error loading notifications:', error));
}

// Update notification badge
function updateNotificationBadge(count) {
    const badge = document.getElementById('notificationBadge');
    if (badge) {
        if (count > 0) {
            badge.style.display = 'block';
            badge.innerText = count > 99 ? '99+' : count;
        } else {
            badge.style.display = 'none';
        }
    }
}

// Update notification dropdown UI
function updateNotificationDropdown() {
    const container = document.getElementById('notificationList');
    if (!container) return;
    
    if (notificationList.length === 0) {
        container.innerHTML = '<div class="text-center py-4 text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>Belum ada notifikasi</div>';
        return;
    }
    
    let html = '';
    notificationList.slice(0, 10).forEach(notif => {
        const iconInfo = getNotificationIcon(notif.type);
        const timeAgo = getTimeAgo(new Date(notif.created_at));
        const link = notif.link ? notif.link : '#';
        const isUnread = !notif.is_read;
        
        html += `
            <div class="notification-item ${isUnread ? 'unread' : ''}" onclick="markAsRead('${notif.id}', '${link}')">
                <div class="d-flex gap-3">
                    <div class="notification-icon ${iconInfo.class}">
                        <i class="fas ${iconInfo.icon}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">${escapeHtml(notif.title)}</div>
                        <div class="small text-muted">${escapeHtml(notif.message.substring(0, 80))}${notif.message.length > 80 ? '...' : ''}</div>
                        <div class="notification-time mt-1">${timeAgo}</div>
                    </div>
                    ${isUnread ? '<div class="text-danger"><i class="fas fa-circle" style="font-size: 8px;"></i></div>' : ''}
                </div>
            </div>
        `;
    });
    
    if (notificationList.length > 10) {
        html += `<div class="text-center p-2 border-top">
                    <small class="text-muted">+${notificationList.length - 10} notifikasi lainnya</small>
                </div>`;
    }
    
    container.innerHTML = html;
}

// Get notification icon based on type
function getNotificationIcon(type) {
    const icons = {
        'shipment': { icon: 'fa-truck', class: 'shipment' },
        'payment': { icon: 'fa-money-bill-wave', class: 'payment' },
        'cancellation': { icon: 'fa-times-circle', class: 'cancellation' },
        'delivered': { icon: 'fa-check-circle', class: 'delivered' },
        'default': { icon: 'fa-bell', class: 'shipment' }
    };
    return icons[type] || icons.default;
}

// Mark notification as read and redirect
function markAsRead(id, link) {
    fetch('/customer/notifications/mark-read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ id: id })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (link && link !== '#') {
                window.location.href = link;
            } else {
                loadNotifications();
            }
        }
    })
    .catch(error => console.error('Error marking notification:', error));
}

// Clear all notifications
function clearAllNotifications() {
    Swal.fire({
        title: 'Hapus Semua Notifikasi?',
        text: 'Tindakan ini tidak dapat dibatalkan',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('/customer/notifications/clear', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(() => {
                notificationList = [];
                updateNotificationDropdown();
                updateNotificationBadge(0);
                Swal.fire('Terhapus!', 'Semua notifikasi telah dihapus', 'success');
            })
            .catch(error => console.error('Error clearing notifications:', error));
        }
    });
}

// Get time ago string
function getTimeAgo(date) {
    const seconds = Math.floor((new Date() - date) / 1000);
    
    if (seconds < 60) return 'Baru saja';
    const minutes = Math.floor(seconds / 60);
    if (minutes < 60) return `${minutes} menit lalu`;
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours} jam lalu`;
    const days = Math.floor(hours / 24);
    if (days < 7) return `${days} hari lalu`;
    return date.toLocaleDateString('id-ID');
}

// Escape HTML
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
    // Check for new notifications every 15 seconds
    notificationInterval = setInterval(loadNotifications, 15000);
});

// Cleanup interval on page unload
window.addEventListener('beforeunload', function() {
    if (notificationInterval) {
        clearInterval(notificationInterval);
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
        // Tambahkan sedikit delay untuk animasi
        setTimeout(() => {
            activeLink.style.animation = 'none';
            activeLink.offsetHeight;
            activeLink.style.animation = null;
        }, 100);
    }
});

// Make functions global for onclick
window.markAsRead = markAsRead;
window.clearAllNotifications = clearAllNotifications;
</script>

@stack('scripts')
</body>
</html>