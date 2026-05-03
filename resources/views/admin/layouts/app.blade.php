<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Ekspedisi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f0f2f5; }
        
.sidebar {
    position: fixed; 
    left: 0; 
    top: 0; 
    bottom: 0; 
    width: 280px;
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
    color: white; 
    transition: all 0.3s; 
    z-index: 1000;
    display: flex;
    flex-direction: column;
    overflow-y: auto;  /* ← TAMBAHKAN INI */
    overflow-x: hidden;  /* ← TAMBAHKAN INI */
}

/* Tambahkan styling untuk scrollbar */
.sidebar::-webkit-scrollbar {
    width: 5px;
}

.sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 10px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}

/* Pastikan sidebar-header tetap di atas saat scroll */
.sidebar-header {
    padding: 24px 20px; 
    border-bottom: 1px solid rgba(255,255,255,0.1);
    flex-shrink: 0;  /* ← TAMBAHKAN INI */
}

/* Sidebar menu bisa di-scroll */
.sidebar-menu {
    padding: 20px 0;
    flex: 1;  /* ← TAMBAHKAN INI - biar menu mengambil sisa ruang */
}
        .sidebar-logo { display: flex; align-items: center; gap: 12px; }
        .sidebar-logo i { font-size: 28px; color: #e60012; }
        .sidebar-logo h4 { font-weight: 700; margin: 0; color: white; }
        .sidebar-menu-title { padding: 12px 20px; font-size: 11px; text-transform: uppercase; color: rgba(255,255,255,0.4); letter-spacing: 1px; }
        .sidebar-menu-item {
            padding: 12px 20px; margin: 4px 12px; display: flex;
            align-items: center; gap: 12px;
            cursor: pointer; transition: all 0.3s; color: rgba(255,255,255,0.7);
            border-radius: 12px;
        }
        .sidebar-menu-item:hover, .sidebar-menu-item.active { background: #e60012; color: white; }
        .sidebar-menu-item i { width: 24px; }
        .sidebar-menu-item .menu-text { flex: 1; }
        .sidebar-menu-item .badge { margin-left: auto; }
        
        .main-content { margin-left: 280px; padding: 24px 32px; }
        .navbar-top { background: white; border-radius: 20px; padding: 16px 24px; margin-bottom: 28px; }
        
        .profile-dropdown {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 40px;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        .profile-dropdown:hover { background: #e9ecef; }
        .profile-avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e60012;
        }
        .profile-name { font-weight: 600; font-size: 14px; color: #333; }
        .profile-role { font-size: 11px; color: #6c757d; }
        
        .stat-card { background: white; border-radius: 20px; padding: 20px; transition: all 0.3s; border: 1px solid #e2e8f0; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 12px;
            border-left: 4px solid #e60012;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .order-card:hover { transform: translateX(3px); box-shadow: 0 4px 12px rgba(230,0,18,0.1); }
        .order-card .btn { font-size: 12px; font-weight: 500; transition: all 0.2s ease; }
        .order-card .btn:hover { transform: scale(1.02); }
        
        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-picked_up { background: #dbeafe; color: #2563eb; }
        .status-in_transit { background: #e0e7ff; color: #4f46e5; }
        .status-arrived_at_branch { background: #f3e8ff; color: #9333ea; }
        .status-out_for_delivery { background: #fed7aa; color: #ea580c; }
        .status-delivered { background: #d1fae5; color: #059669; }
        
        .btn-scan { background: #e60012; color: white; border: none; border-radius: 12px; padding: 10px 20px; }
        .btn-scan:hover { background: #cc0010; color: white; }
        
        .modal-scan {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 9999;
            overflow-y: auto;
        }
        .modal-scan.show { display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .modal-scan-content {
            background: white;
            border-radius: 20px;
            max-width: 550px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            padding: 20px;
            margin: 20px auto;
        }
        .bg-purple { background-color: #9333ea; }
        .payment-proof-img { max-width: 100%; border-radius: 12px; cursor: pointer; transition: transform 0.2s; }
        .payment-proof-img:hover { transform: scale(1.02); }
        
        @media (max-width: 768px) { 
            .sidebar { transform: translateX(-100%); } 
            .sidebar.show { transform: translateX(0); } 
            .main-content { margin-left: 0; padding: 16px; } 
        }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-truck-fast"></i>
            <h4>Ekspedisi</h4>
        </div>
        <small class="opacity-50 mt-2 d-block">{{ ucfirst(Auth::guard('admin')->user()->role) }} Panel</small>
    </div>
    
    <div class="sidebar-menu">
        @php $role = Auth::guard('admin')->user()->role; @endphp
        
        <!-- MAIN MENU - Semua Role -->
        <div class="sidebar-menu-title">MAIN MENU</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" onclick="location.href='{{ route('admin.dashboard') }}'">
            <i class="fas fa-chart-line"></i> Dashboard
        </div>
        
        <!-- MENU UNTUK KURIR -->
        @if($role == 'courier')
        <div class="sidebar-menu-title mt-2">TUGAS KURIR</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.penjemputan.saya') ? 'active' : '' }}" onclick="location.href='{{ route('admin.penjemputan.saya') }}'">
            <i class="fas fa-box-open"></i>
            <span class="menu-text">Penjemputan Saya</span>
            @if(isset($stats['penjemputan_saya']) && $stats['penjemputan_saya'] > 0)
            <span class="badge bg-warning rounded-pill">{{ $stats['penjemputan_saya'] }}</span>
            @endif
        </div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.pengiriman.saya') ? 'active' : '' }}" onclick="location.href='{{ route('admin.pengiriman.saya') }}'">
            <i class="fas fa-truck"></i>
            <span class="menu-text">Pengiriman Saya</span>
            @if(isset($stats['pengiriman_saya']) && $stats['pengiriman_saya'] > 0)
            <span class="badge bg-primary rounded-pill">{{ $stats['pengiriman_saya'] }}</span>
            @endif
        </div>
        <div class="sidebar-menu-title mt-2">RIWAYAT</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.riwayat.penjemputan') ? 'active' : '' }}" onclick="location.href='{{ route('admin.riwayat.penjemputan') }}'">
            <i class="fas fa-history"></i> Riwayat Penjemputan
        </div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.riwayat.pengiriman') ? 'active' : '' }}" onclick="location.href='{{ route('admin.riwayat.pengiriman') }}'">
            <i class="fas fa-truck"></i> Riwayat Pengiriman
        </div>
        @endif
        
        <!-- MENU UNTUK KASIR -->
        @if($role == 'cashier')
        <div class="sidebar-menu-title mt-2">KASIR</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.cashier.index') ? 'active' : '' }}" onclick="location.href='{{ route('admin.cashier.index') }}'">
            <i class="fas fa-cash-register"></i> Dashboard Kasir
        </div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.cashier.create') ? 'active' : '' }}" onclick="location.href='{{ route('admin.cashier.create') }}'">
            <i class="fas fa-plus-circle"></i> Buat Order
        </div>
        @endif
        
        <!-- MENU UNTUK ADMIN -->
        @if($role == 'admin')
        <div class="sidebar-menu-title mt-2">MANAJEMEN</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.pengiriman*') ? 'active' : '' }}" onclick="location.href='{{ route('admin.pengiriman') }}'">
            <i class="fas fa-truck"></i> Kelola Pengiriman
        </div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.penjemputan*') ? 'active' : '' }}" onclick="location.href='{{ route('admin.penjemputan') }}'">
            <i class="fas fa-box-open"></i> Kelola Penjemputan
        </div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.tracking') ? 'active' : '' }}" onclick="location.href='{{ route('admin.tracking') }}'">
            <i class="fas fa-map-marker-alt"></i> Tracking Pengiriman
        </div>
        
        <div class="sidebar-menu-title mt-2">ADMINISTRASI</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.index') ? 'active' : '' }}" onclick="location.href='{{ route('admin.index') }}'">
            <i class="fas fa-user-shield"></i> Dashboard Admin
        </div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.message') ? 'active' : '' }}" onclick="location.href='{{ route('admin.message') }}'">
            <i class="fas fa-envelope"></i> Pesan Kontak
        </div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.pengajuan') ? 'active' : '' }}" onclick="location.href='{{ route('admin.pengajuan') }}'">
            <i class="fas fa-ban"></i>Pengajuan Batal
        </div>
        @endif
        
        @if($role == 'manager')
            <div class="sidebar-menu-title mt-2">MONITORING</div>
            <div class="sidebar-menu-item {{ Request::routeIs('admin.monitoring') ? 'active' : '' }}" onclick="location.href='{{ route('admin.monitoring') }}'">
                <i class="fas fa-truck"></i> Monitoring Pengiriman
            </div>

            <div class="sidebar-menu-title mt-2">DATA</div>
            <div class="sidebar-menu-item {{ Request::routeIs('admin.users') ? 'active' : '' }}" onclick="location.href='{{ route('admin.users') }}'">
                <i class="fas fa-users"></i> Manajemen User
            </div>
            <div class="sidebar-menu-item {{ Request::routeIs('admin.customers') ? 'active' : '' }}" onclick="location.href='{{ route('admin.customers') }}'">
                <i class="fas fa-user-friends"></i> Data Customer
            </div>
            <div class="sidebar-menu-item {{ Request::routeIs('admin.manager.messages') ? 'active' : '' }}" onclick="location.href='{{ route('admin.manager.messages') }}'">
                <i class="fas fa-envelope"></i> Pesan Kontak
            </div>

            <div class="sidebar-menu-title mt-2">MASTER DATA</div>
            <div class="sidebar-menu-item {{ Request::routeIs('admin.manager.master-data') ? 'active' : '' }}" onclick="location.href='{{ route('admin.manager.master-data') }}'">
                <i class="fas fa-database"></i> Master Data
            </div>
        @endif
        
        <!-- ACCOUNT MENU - Semua Role -->
        <div class="sidebar-menu-title mt-2">ACCOUNT</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.profile') ? 'active' : '' }}" onclick="location.href='{{ route('admin.profile') }}'">
            @php 
                $userSidebar = Auth::guard('admin')->user();
                $avatarSidebar = $userSidebar->photo ?? null;
                $avatarSidebarUrl = $avatarSidebar && file_exists(storage_path('app/public/' . $avatarSidebar)) 
                    ? asset('storage/' . $avatarSidebar) 
                    : 'https://ui-avatars.com/api/?background=e60012&color=fff&name=' . urlencode($userSidebar->name) . '&size=24';
            @endphp
            <img src="{{ $avatarSidebarUrl }}" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(255,255,255,0.3);">
            <span class="menu-text">Profil Saya</span>
        </div>
        <div class="sidebar-menu-item" onclick="document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Logout
        </div>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">@csrf</form>
    </div>
</div>

<div class="main-content">
    <div class="navbar-top d-flex justify-content-between align-items-center">
        <button class="btn btn-light d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="d-flex gap-3 align-items-center ms-auto">
            @if($role == 'courier'|| $role == 'manager' || $role == 'admin')
            <button class="btn btn-danger btn-scan" onclick="openScanModal()">
                <i class="fas fa-qrcode me-2"></i> Scan QR
            </button>
            @endif
        </div>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold">Halo, {{ Auth::guard('admin')->user()->name }}!</h4>
        <p class="text-muted">{{ now()->format('l, d F Y') }}</p>
    </div>

    @yield('content')
</div>

<!-- Modal Scan QR -->
<div id="scanModal" class="modal-scan">
    <div class="modal-scan-content" style="max-width: 550px;">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h6 class="fw-bold mb-0"><i class="fas fa-qrcode text-danger me-2"></i> Scan QR Code Resi</h6>
            <button class="btn-close" onclick="closeScanModal()"></button>
        </div>
        
        <ul class="nav nav-tabs mb-3" id="scanTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="camera-tab" data-bs-toggle="tab" data-bs-target="#camera" type="button" role="tab">
                    <i class="fas fa-camera"></i> Kamera
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload" type="button" role="tab">
                    <i class="fas fa-upload"></i> Upload Gambar
                </button>
            </li>
        </ul>
        
        <div class="tab-content">
            <div class="tab-pane fade show active" id="camera" role="tabpanel">
                <div id="qr-reader" style="width: 100%;"></div>
            </div>
            <div class="tab-pane fade" id="upload" role="tabpanel">
                <div class="text-center">
                    <div class="border rounded-3 p-4 mb-3 bg-light">
                        <i class="fas fa-qrcode fa-4x text-muted mb-3 d-block"></i>
                        <label class="btn btn-danger btn-sm px-4">
                            <i class="fas fa-folder-open me-2"></i> Pilih Gambar
                            <input type="file" id="qr-image-input" accept="image/*" style="display: none;" onchange="scanImageFile()">
                        </label>
                        <small class="text-muted d-block mt-2">Format: JPG, PNG (max 2MB)</small>
                    </div>
                    <div id="image-preview" class="mt-2" style="display: none;">
                        <img id="preview-img" src="#" style="max-width: 150px; border-radius: 10px; border: 2px solid #e60012;">
                    </div>
                </div>
            </div>
        </div>
        
        <div id="scan-result" class="mt-3"></div>
        
        <div id="scan-detail" style="display: none;">
            <div class="card mt-3 border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="bg-danger text-white p-3 rounded-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-check-circle fs-4"></i>
                                <span class="fw-bold ms-2">SCAN BERHASIL</span>
                            </div>
                            <span id="detail-status-badge" class="badge bg-light text-dark px-3 py-2">Menunggu</span>
                        </div>
                    </div>
                    
                    <div class="p-3">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="fas fa-box fa-2x text-danger"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Nomor Resi</div>
                                        <div class="fw-bold fs-5" id="detail-resi">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="bg-light p-2 rounded">
                                    <div class="text-muted small"><i class="fas fa-user me-1"></i> Pengirim</div>
                                    <div class="fw-semibold" id="detail-pengirim">-</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light p-2 rounded">
                                    <div class="text-muted small"><i class="fas fa-user me-1"></i> Penerima</div>
                                    <div class="fw-semibold" id="detail-penerima">-</div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="bg-light p-2 rounded">
                                    <div class="text-muted small"><i class="fas fa-map-marker-alt me-1"></i> Alamat</div>
                                    <div class="fw-semibold" id="detail-alamat">-</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light p-2 rounded">
                                    <div class="text-muted small"><i class="fas fa-tag me-1"></i> Jenis Tugas</div>
                                    <div class="fw-semibold" id="detail-tugas">-</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light p-2 rounded">
                                    <div class="text-muted small"><i class="fas fa-calendar me-1"></i> Tanggal Order</div>
                                    <div class="fw-semibold" id="detail-tanggal">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white border-top-0 p-3 d-flex gap-2">
                        <button class="btn btn-outline-secondary flex-fill py-2" onclick="closeScanModal()">
                            <i class="fas fa-times me-1"></i> Tutup
                        </button>
                        <button class="btn btn-danger flex-fill py-2" onclick="goToDetail()">
                            <i class="fas fa-eye me-1"></i> Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-0">
                <img src="" id="modalImage" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrcodeScanner = null;
let lastScannedShipmentId = null;

function openScanModal() {
    const scanDetail = document.getElementById('scan-detail');
    const scanResult = document.getElementById('scan-result');
    const qrReader = document.getElementById('qr-reader');
    const imagePreview = document.getElementById('image-preview');
    const qrImageInput = document.getElementById('qr-image-input');
    
    if (scanDetail) scanDetail.style.display = 'none';
    if (scanResult) scanResult.innerHTML = '';
    if (qrReader) qrReader.innerHTML = '';
    if (imagePreview) imagePreview.style.display = 'none';
    if (qrImageInput) qrImageInput.value = '';
    lastScannedShipmentId = null;
    
    const modal = document.getElementById('scanModal');
    if (modal) modal.classList.add('show');
    
    setTimeout(() => {
        startScanner();
    }, 100);
}

function closeScanModal() {
    if (html5QrcodeScanner) {
        try {
            html5QrcodeScanner.stop();
        } catch(e) {}
        html5QrcodeScanner = null;
    }
    
    const modal = document.getElementById('scanModal');
    if (modal) modal.classList.remove('show');
    
    const qrReader = document.getElementById('qr-reader');
    if (qrReader) qrReader.innerHTML = '';
    
    const scanResult = document.getElementById('scan-result');
    if (scanResult) scanResult.innerHTML = '';
    
    const scanDetail = document.getElementById('scan-detail');
    if (scanDetail) scanDetail.style.display = 'none';
    
    const imagePreview = document.getElementById('image-preview');
    if (imagePreview) imagePreview.style.display = 'none';
    
    const qrImageInput = document.getElementById('qr-image-input');
    if (qrImageInput) qrImageInput.value = '';
    
    lastScannedShipmentId = null;
}

function startScanner() {
    const qrReader = document.getElementById('qr-reader');
    if (!qrReader) return;
    
    qrReader.innerHTML = '';
    html5QrcodeScanner = new Html5Qrcode("qr-reader");
    html5QrcodeScanner.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 250, height: 250 } },
        (decodedText) => {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop();
            }
            verifyAndShowDetail(decodedText);
        },
        (error) => { console.log(error); }
    ).catch(err => {
        const scanResult = document.getElementById('scan-result');
        if (scanResult) {
            scanResult.innerHTML = '<div class="alert alert-danger">Gagal mengakses kamera. Pastikan izin kamera diberikan.</div>';
        }
    });
}

function scanImageFile() {
    const input = document.getElementById('qr-image-input');
    const file = input.files[0];
    
    if (!file) {
        alert('Pilih file gambar terlebih dahulu');
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('preview-img');
        if (preview) preview.src = e.target.result;
        const imagePreview = document.getElementById('image-preview');
        if (imagePreview) imagePreview.style.display = 'block';
    };
    reader.readAsDataURL(file);
    
    const scanResult = document.getElementById('scan-result');
    if (scanResult) {
        scanResult.innerHTML = '<div class="alert alert-info text-center py-3"><i class="fas fa-spinner fa-spin me-2"></i> Memproses gambar...</div>';
    }
    
    const html5QrCode = new Html5Qrcode("qr-reader-temp");
    const qrContainer = document.createElement('div');
    qrContainer.id = 'qr-reader-temp';
    qrContainer.style.display = 'none';
    document.body.appendChild(qrContainer);
    
    html5QrCode.scanFile(file, true)
        .then(decodedText => {
            verifyAndShowDetail(decodedText);
            html5QrCode.clear();
            if (qrContainer) qrContainer.remove();
        })
        .catch(err => {
            console.log(err);
            if (scanResult) {
                scanResult.innerHTML = '<div class="alert alert-danger">Tidak dapat membaca QR/Barcode dari gambar. Pastikan gambar jelas dan berisi QR code yang valid.</div>';
            }
            const scanDetail = document.getElementById('scan-detail');
            if (scanDetail) scanDetail.style.display = 'none';
            html5QrCode.clear();
            if (qrContainer) qrContainer.remove();
            setTimeout(() => {
                if (scanResult) scanResult.innerHTML = '';
            }, 3000);
        });
}

function verifyAndShowDetail(trackingNumber) {
    console.log('Verifikasi resi:', trackingNumber);
    
    const scanResult = document.getElementById('scan-result');
    if (scanResult) {
        scanResult.innerHTML = '<div class="text-center py-3"><i class="fas fa-spinner fa-spin text-danger me-2"></i> Memverifikasi resi...</div>';
    }
    
    const scanDetail = document.getElementById('scan-detail');
    if (scanDetail) scanDetail.style.display = 'none';
    
    $.ajax({
        url: '{{ route("admin.courier.scan-order") }}',
        method: 'POST',
        data: { 
            _token: '{{ csrf_token() }}', 
            tracking_number: trackingNumber 
        },
        success: function(response) {
            console.log('Response dari server:', response);
            
            if (response.success && response.data) {
                if (scanResult) scanResult.innerHTML = '';
                
                const data = response.data;
                lastScannedShipmentId = data.id;
                console.log('ID tersimpan:', lastScannedShipmentId);
                
                let statusBadge = '';
                let statusClass = '';
                if (data.status == 'pending') { statusBadge = 'Menunggu'; statusClass = 'bg-warning text-dark'; }
                else if (data.status == 'picked_up') { statusBadge = 'Dijemput'; statusClass = 'bg-info text-dark'; }
                else if (data.status == 'in_transit') { statusBadge = 'Dalam Perjalanan'; statusClass = 'bg-primary text-white'; }
                else if (data.status == 'arrived_at_branch') { statusBadge = 'Tiba di Cabang'; statusClass = 'bg-purple text-white'; }
                else if (data.status == 'out_for_delivery') { statusBadge = 'Sedang Diantar'; statusClass = 'bg-secondary text-white'; }
                else if (data.status == 'delivered') { statusBadge = 'Selesai'; statusClass = 'bg-success text-white'; }
                
                const statusBadgeEl = document.getElementById('detail-status-badge');
                if (statusBadgeEl) {
                    statusBadgeEl.innerHTML = statusBadge;
                    statusBadgeEl.className = `badge ${statusClass} px-3 py-2`;
                }
                
                document.getElementById('detail-resi').innerHTML = data.tracking_number;
                document.getElementById('detail-pengirim').innerHTML = data.sender_name || '-';
                document.getElementById('detail-penerima').innerHTML = data.receiver_name || '-';
                
                let alamat = data.role === 'pickup' ? (data.sender_address || '-') : (data.receiver_address || '-');
                document.getElementById('detail-alamat').innerHTML = alamat;
                
                let tugasText = data.role === 'pickup' ? '📦 Penjemputan' : '🚚 Pengiriman';
                document.getElementById('detail-tugas').innerHTML = tugasText;
                document.getElementById('detail-tanggal').innerHTML = data.created_at || '-';
                
                if (scanDetail) scanDetail.style.display = 'block';
                scanDetail.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                
            } else {
                if (scanResult) {
                    scanResult.innerHTML = '<div class="alert alert-danger text-center py-3">✗ ' + response.message + '</div>';
                }
                if (scanDetail) scanDetail.style.display = 'none';
                setTimeout(() => {
                    if (scanResult) scanResult.innerHTML = '';
                }, 3000);
            }
        },
        error: function(xhr) { 
            let errorMsg = 'Terjadi kesalahan';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            console.error('Error:', errorMsg);
            if (scanResult) {
                scanResult.innerHTML = '<div class="alert alert-danger text-center py-3">✗ ' + errorMsg + '</div>';
            }
            if (scanDetail) scanDetail.style.display = 'none';
            setTimeout(() => {
                if (scanResult) scanResult.innerHTML = '';
            }, 3000);
        }
    });
}

function goToDetail() {
    console.log('goToDetail dipanggil, lastScannedShipmentId:', lastScannedShipmentId);
    if (lastScannedShipmentId && lastScannedShipmentId !== 'null' && lastScannedShipmentId !== 'undefined') {
        window.location.href = '/admin/paket/' + lastScannedShipmentId;
    } else {
        alert('ID paket tidak ditemukan. Silakan scan ulang resi.');
    }
}

function previewImage(src) {
    const modalImage = document.getElementById('modalImage');
    if (modalImage) modalImage.src = src;
    const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
    imageModal.show();
}

document.addEventListener('DOMContentLoaded', function() {
    const closeButtons = document.querySelectorAll('.btn-close');
    closeButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            closeScanModal();
        });
    });
});
</script>

<div id="qr-reader-temp" style="display: none;"></div>

@stack('scripts')

<!-- SweetAlert2 -->
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Tampilkan flash message dari session
    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#e60012',
            timer: 3000,
            showConfirmButton: true
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Gagal!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#e60012'
        });
    @endif

    @if(session('warning'))
        Swal.fire({
            title: 'Peringatan!',
            text: '{{ session('warning') }}',
            icon: 'warning',
            confirmButtonColor: '#e60012'
        });
    @endif
</script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>