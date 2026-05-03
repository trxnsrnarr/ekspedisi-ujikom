@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Hero Carousel Start - Bootstrap Native Carousel dengan Animasi Lebih Baik -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        @foreach($carousels as $key => $carousel)
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}" 
                class="{{ $key == 0 ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $key+1 }}"></button>
        @endforeach
    </div>
    
    <div class="carousel-inner">
        @foreach($carousels as $key => $carousel)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" style="background: {{ $carousel->bg_color }};">
            <div class="container">
                <div class="row align-items-center" style="min-height: 550px;">
                    <div class="col-lg-7 text-white">
                        <div class="badge-carousel mb-3 animate__animated animate__fadeInUp animate__faster">
                            <i class="fas fa-truck me-2"></i> EkspedisiOnline
                        </div>
                        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInLeft animate__slow">
                            {{ $carousel->title }}
                        </h1>
                        <h4 class="mb-3 animate__animated animate__fadeInLeft animate__delay-1s">
                            {{ $carousel->subtitle }}
                        </h4>
                        <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-2s">
                            {{ $carousel->description }}
                        </p>
                        <div class="d-flex gap-3 flex-wrap animate__animated animate__fadeInUp animate__delay-3s">
                            <a href="{{ $carousel->button_link }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold btn-hover-scale" style="color: {{ $carousel->bg_color }};">
                                {{ $carousel->button_text }} <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <a href="#" class="btn btn-outline-light btn-lg rounded-pill px-4 btn-hover-scale" onclick="showTracking(document.getElementById('trackingNumberInput').value)">
                                <i class="fas fa-search me-2"></i> Lacak Kiriman
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center mt-4 mt-lg-0">
                        @if($carousel->image && file_exists(public_path($carousel->image)))
                            <div class="hero-image-container animate__animated animate__zoomIn animate__slow">
                                <img src="{{ asset($carousel->image) }}" alt="{{ $carousel->title }}" class="hero-banner-img">
                            </div>
                        @else
                            <div class="hero-icon-circle animate__animated animate__pulse animate__infinite animate__slow">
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
<div class="container" style="margin-top: -40px; position: relative; z-index: 10;">
    <div class="tracking-card card-hover">
        <div class="row">
            <div class="col-md-12">
                <h5 class="mb-3"><i class="fas fa-search text-danger"></i> Lacak Resi</h5>
                <div class="tracking-input-group">
                    <input type="text" id="trackingNumberInput" class="form-control" placeholder="Masukkan nomor resi">
                    <button class="btn btn-danger btn-hover-scale" type="button" onclick="showTracking(document.getElementById('trackingNumberInput').value)">
                        <i class="fas fa-search"></i> Lacak
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-hover-scale" data-bs-toggle="modal" data-bs-target="#scanModal">
                        <i class="fas fa-qrcode"></i> Scan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Customer -->
<div class="container mt-4">
    <div class="row">
        <div class="col-md-3 mb-3">
            <a href="{{ route('customer.all-shipments') }}" class="text-decoration-none">
                <div class="card text-center p-3 hover-card border-0 shadow-sm stat-card">
                    <div class="bg-danger bg-opacity-10 rounded-circle mx-auto mb-2 stat-icon">
                        <i class="fas fa-box fa-2x text-danger"></i>
                    </div>
                    <h3 class="mb-0 fw-bold stat-number">{{ $totalShipments ?? 0 }}</h3>
                    <p class="text-muted small">Total Pengiriman</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('customer.active-shipments') }}" class="text-decoration-none">
                <div class="card text-center p-3 hover-card border-0 shadow-sm stat-card">
                    <div class="bg-danger bg-opacity-10 rounded-circle mx-auto mb-2 stat-icon">
                        <i class="fas fa-truck fa-2x text-danger"></i>
                    </div>
                    <h3 class="mb-0 fw-bold stat-number">{{ $activeShipments ?? 0 }}</h3>
                    <p class="text-muted small">Dalam Proses</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('customer.unpaid-shipments') }}" class="text-decoration-none">
                <div class="card text-center p-3 hover-card border-0 shadow-sm stat-card">
                    <div class="bg-warning bg-opacity-10 rounded-circle mx-auto mb-2 stat-icon">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                    <h3 class="mb-0 fw-bold stat-number">{{ $unpaidShipments ?? 0 }}</h3>
                    <p class="text-muted small">Belum Dibayar</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('customer.expense-shipments') }}" class="text-decoration-none">
                <div class="card text-center p-3 hover-card border-0 shadow-sm stat-card">
                    <div class="bg-danger bg-opacity-10 rounded-circle mx-auto mb-2 stat-icon">
                        <i class="fas fa-money-bill-wave fa-2x text-danger"></i>
                    </div>
                    <h3 class="mb-0 fw-bold stat-number">Rp {{ number_format($totalSpent ?? 0, 0, ',', '.') }}</h3>
                    <p class="text-muted small">Total Belanja</p>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Menu Grid -->
<div class="container mt-4">
    <div class="row g-4">
        <div class="col-6">
            <div class="menu-card text-center p-4" onclick="location.href='/customer/pickup'">
                <div class="menu-icon-wrapper mb-3">
                    @if(file_exists(public_path('img/logo/pickup.jpg')))
                        <img src="{{ asset('img/logo/pickup.jpg') }}" alt="Pickup" class="menu-icon-img">
                    @elseif(file_exists(public_path('img/logo/pickup.png')))
                        <img src="{{ asset('img/logo/pickup.png') }}" alt="Pickup" class="menu-icon-img">
                    @else
                        <div class="bg-danger bg-opacity-10 rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-box-open fa-2x text-danger"></i>
                        </div>
                    @endif
                </div>
                <h5 class="fw-bold">Pickup</h5>
                <p class="text-muted small mb-0">Jemput paket ke lokasi Anda</p>
            </div>
        </div>
        <div class="col-6">
            <div class="menu-card text-center p-4" onclick="location.href='/customer/dropoff'">
                <div class="menu-icon-wrapper mb-3">
                    @if(file_exists(public_path('img/logo/dropoff.jpg')))
                        <img src="{{ asset('img/logo/dropoff.jpg') }}" alt="Dropoff" class="menu-icon-img">
                    @elseif(file_exists(public_path('img/logo/dropoff.png')))
                        <img src="{{ asset('img/logo/dropoff.png') }}" alt="Dropoff" class="menu-icon-img">
                    @else
                        <div class="bg-danger bg-opacity-10 rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-store fa-2x text-danger"></i>
                        </div>
                    @endif
                </div>
                <h5 class="fw-bold">Dropoff</h5>
                <p class="text-muted small mb-0">Kirim di drop point terdekat</p>
            </div>
        </div>
    </div>
</div>
<br>

<!-- Layanan Pengiriman -->
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0 section-title">Layanan Pengiriman</h5>
        <p class="text-muted small mb-0">Pilih sesuai kebutuhan</p>
    </div>
    <br>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="service-card text-center card-hover">
                <div class="service-icon mx-auto">
                    <i class="fas fa-truck"></i>
                </div>
                <h4 class="fw-bold mt-3 mb-2">Reguler</h4>
                <p class="text-muted">Ekonomis & Terjangkau</p>
                <span class="badge bg-light text-dark px-3 py-2 mt-2"><i class="fas fa-calendar-alt me-1"></i> 2-5 Hari</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="service-card text-center card-hover">
                <div class="service-icon mx-auto">
                    <i class="fas fa-bolt"></i>
                </div>
                <h4 class="fw-bold mt-3 mb-2">One Day</h4>
                <p class="text-muted">Sampai Besok</p>
                <span class="badge bg-light text-dark px-3 py-2 mt-2"><i class="fas fa-calendar-alt me-1"></i> 1 Hari</span>
            </div>
        </div>
    </div>
</div>
<br><br>

<!-- Fitur Lainnya -->
<div class="container mt-5">
    <h5 class="fw-bold mb-4 text-center section-title">Fitur Lainnya</h5>
    <br>
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="fitur-card" onclick="location.href='{{ route("customer.cek-tarif") }}'">
                <div class="bg-danger bg-opacity-10 rounded-circle mx-auto mb-2 fitur-icon">
                    <i class="fas fa-money-bill-wave fa-2x text-danger"></i>
                </div>
                <h6 class="mb-0">Cek Tarif</h6>
                <small class="text-muted">Biaya Kirim</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="fitur-card" onclick="location.href='{{ route("customer.drop-points") }}'">
                <div class="bg-danger bg-opacity-10 rounded-circle mx-auto mb-2 fitur-icon">
                    <i class="fas fa-map-pin fa-2x text-danger"></i>
                </div>
                <h6 class="mb-0">Drop Point</h6>
                <small class="text-muted">Cabang Terdekat</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="fitur-card" onclick="location.href='{{ route("customer.shipments") }}'">
                <div class="bg-danger bg-opacity-10 rounded-circle mx-auto mb-2 fitur-icon">
                    <i class="fas fa-history fa-2x text-danger"></i>
                </div>
                <h6 class="mb-0">Riwayat</h6>
                <small class="text-muted">Histori Kiriman</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="fitur-card" onclick="location.href='{{ route("customer.faq") }}'">
                <div class="bg-danger bg-opacity-10 rounded-circle mx-auto mb-2 fitur-icon">
                    <i class="fas fa-question-circle fa-2x text-danger"></i>
                </div>
                <h6 class="mb-0">Pusat Bantuan</h6>
                <small class="text-muted">FAQ & Panduan</small>
            </div>
        </div>
    </div>
</div>

<!-- Banner Promo -->
<div class="container mt-5">
    <div class="promo-banner" onclick="location.href='{{ route('customer.single-order') }}'">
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
    </div>
</div>
<br><br>

<!-- Pengiriman Terbaru -->
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-0 section-title">📦 Pengiriman Terbaru</h5>
            <p class="text-muted small mt-2">Pengiriman terakhir Anda</p>
        </div>
        <a href="{{ route('customer.all-shipments') }}" class="btn-view-all">
            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    
    @php
        $customerId = Auth::guard('customer')->id();
        $latestShipment = App\Models\Shipment::with(['originBranch', 'destinationBranch', 'trackings' => function($q) {
            $q->orderBy('tracked_at', 'desc');
        }])
        ->where(function($q) use ($customerId) {
            $q->where('sender_id', $customerId)
              ->orWhere('receiver_id', $customerId);
        })
        ->orderBy('created_at', 'desc')
        ->first();
    @endphp
    
    @if($latestShipment)
    @php
        // Ambil status dari tracking terbaru
        $latestTracking = $latestShipment->trackings->first();
        $currentStatus = $latestTracking ? $latestTracking->status : $latestShipment->status;
        
        // Tentukan status badge
        $statusBadge = '';
        $statusIcon = '';
        $statusColor = '';
        $statusBg = '';
        
        switch($currentStatus) {
            case 'delivered':
                $statusBadge = 'Selesai';
                $statusIcon = 'fa-check-circle';
                $statusColor = '#10b981';
                $statusBg = '#d1fae5';
                break;
            case 'pending':
                $statusBadge = 'Menunggu';
                $statusIcon = 'fa-clock';
                $statusColor = '#f59e0b';
                $statusBg = '#fed7aa';
                break;
            case 'picked_up':
                $statusBadge = 'Dijemput';
                $statusIcon = 'fa-box-open';
                $statusColor = '#3b82f6';
                $statusBg = '#dbeafe';
                break;
            case 'in_transit':
                $statusBadge = 'Dalam Perjalanan';
                $statusIcon = 'fa-truck';
                $statusColor = '#8b5cf6';
                $statusBg = '#e9d5ff';
                break;
            case 'arrived_at_branch':
                $statusBadge = 'Tiba di Cabang';
                $statusIcon = 'fa-flag-checkered';
                $statusColor = '#06b6d4';
                $statusBg = '#cffafe';
                break;
            case 'out_for_delivery':
                $statusBadge = 'Sedang Dikirim';
                $statusIcon = 'fa-motorcycle';
                $statusColor = '#ef4444';
                $statusBg = '#fee2e2';
                break;
            case 'cancelled':
                $statusBadge = 'Dibatalkan';
                $statusIcon = 'fa-times-circle';
                $statusColor = '#6b7280';
                $statusBg = '#f3f4f6';
                break;
            default:
                $statusBadge = ucfirst(str_replace('_', ' ', $currentStatus));
                $statusIcon = 'fa-truck';
                $statusColor = '#6b7280';
                $statusBg = '#f3f4f6';
        }
        
        // Format harga
        $formattedPrice = 'Rp ' . number_format($latestShipment->total_price, 0, ',', '.');
        
        // Tentukan asal dan tujuan
        $origin = $latestShipment->originBranch->city ?? 'Tidak diketahui';
        $destination = $latestShipment->destinationBranch->city ?? 'Tidak diketahui';
        
        // Hitung progress percentage
        $progressPercent = 0;
        switch($currentStatus) {
            case 'delivered': $progressPercent = 100; break;
            case 'out_for_delivery': $progressPercent = 85; break;
            case 'arrived_at_branch': $progressPercent = 70; break;
            case 'in_transit': $progressPercent = 50; break;
            case 'picked_up': $progressPercent = 30; break;
            case 'pending': $progressPercent = 10; break;
            default: $progressPercent = 0;
        }
        
        // Format tanggal
        $formattedDate = \Carbon\Carbon::parse($latestShipment->shipment_date)->translatedFormat('d F Y');
    @endphp
    
    <div class="shipment-card" onclick="window.location.href='{{ route('customer.shipment.detail', $latestShipment->id) }}'">
        <!-- Header Card -->
        <div class="shipment-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="shipment-icon">
                    <i class="fas {{ $statusIcon }}"></i>
                </div>
                <div>
                    <div class="shipment-tracking-number">{{ $latestShipment->tracking_number }}</div>
                    <div class="shipment-date">
                        <i class="far fa-calendar-alt me-1"></i> {{ $formattedDate }}
                    </div>
                </div>
            </div>
            <div class="shipment-status" style="background: {{ $statusBg }}; color: {{ $statusColor }};">
                <i class="fas {{ $statusIcon }} me-1"></i> {{ $statusBadge }}
            </div>
        </div>
        
        <!-- Body Card -->
        <div class="shipment-card-body">
            <div class="row align-items-center">
                <div class="col-md-5 mb-3 mb-md-0">
                    <div class="route-info">
                        <div class="route-point">
                            <div class="route-dot origin"></div>
                            <div class="route-text">
                                <small class="text-muted">Asal</small>
                                <p class="mb-0 fw-semibold">{{ $origin }}</p>
                            </div>
                        </div>
                        <div class="route-line"></div>
                        <div class="route-point">
                            <div class="route-dot destination"></div>
                            <div class="route-text">
                                <small class="text-muted">Tujuan</small>
                                <p class="mb-0 fw-semibold">{{ $destination }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="shipment-weight">
                        <i class="fas fa-weight-hanging text-danger"></i>
                        <span>{{ $latestShipment->total_weight }} kg</span>
                    </div>
                    <div class="shipment-item">
                        <i class="fas fa-box text-muted"></i>
                        <span class="text-muted">{{ $latestShipment->item_name ?? 'Paket' }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="shipment-price">
                        <small class="text-muted">Total Biaya</small>
                        <h5 class="mb-0 text-danger fw-bold">{{ $formattedPrice }}</h5>
                    </div>
                    @if($latestShipment->payment_status == 'paid')
                        <span class="badge-payment paid">
                            <i class="fas fa-check-circle"></i> Lunas
                        </span>
                    @else
                        <span class="badge-payment unpaid">
                            <i class="fas fa-clock"></i> Belum Dibayar
                        </span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Footer Card -->
        <div class="shipment-card-footer">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="progress-shipment">
                    <div class="progress-label">
                        <span>Status Pengiriman</span>
                        @if($currentStatus == 'delivered')
                            <span class="text-success">Selesai ✓</span>
                        @elseif($currentStatus == 'pending')
                            <span class="text-warning">Menunggu Proses</span>
                        @else
                            <span>Sedang Diproses</span>
                        @endif
                    </div>
                    <div class="progress-bar-wrapper">
                        <div class="progress-bar-fill" style="width: {{ $progressPercent }}%;"></div>
                    </div>
                </div>
                <a href="{{ route('customer.shipment.detail', $latestShipment->id) }}" class="btn-detail">
                    Detail <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    @else
    <div class="empty-shipment">
        <div class="empty-icon">
            <i class="fas fa-inbox"></i>
        </div>
        <h5 class="fw-bold mt-3">Belum Ada Pengiriman</h5>
        <p class="text-muted">Mulai kirim paket Anda sekarang</p>
        <a href="{{ route('customer.single-order') }}" class="btn btn-danger rounded-pill px-4 mt-2">
            <i class="fas fa-plus me-2"></i> Kirim Sekarang
        </a>
    </div>
    @endif
</div>

<!-- Statistik Footer -->
<section class="stats mt-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-4">
                <h3 class="text-danger fw-bold mb-1 counter">{{ $totalShipments ?? 0 }}+</h3>
                <p class="text-muted small">Paket Terkirim</p>
            </div>
            <div class="col-4">
                <h3 class="text-danger fw-bold mb-1 counter">{{ $totalCustomers ?? 0 }}+</h3>
                <p class="text-muted small">Customer Puas</p>
            </div>
            <div class="col-4">
                <h3 class="text-danger fw-bold mb-1 counter">{{ $totalBranches ?? 0 }}+</h3>
                <p class="text-muted small">Drop Point</p>
            </div>
        </div>
    </div>
</section>

<style>
/* ============================================
   ANIMATIONS & HOVER EFFECTS
   ============================================ */
.btn-hover-scale {
    transition: all 0.3s ease;
}
.btn-hover-scale:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.card-hover {
    transition: all 0.3s ease;
}
.card-hover:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(230,0,18,0.15);
}

.hover-card {
    transition: all 0.3s ease;
    cursor: pointer;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
.hover-card:hover .stat-icon {
    transform: scale(1.1);
    transition: all 0.3s ease;
}

/* ============================================
   STATISTIK CARD
   ============================================ */
.stat-card {
    background: white;
    border-radius: 20px;
    padding: 25px 20px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: #e60012;
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 30px rgba(230,0,18,0.15);
}

.stat-icon {
    width: 65px;
    height: 65px;
    background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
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

.stat-card:hover .stat-icon i {
    color: white;
}

.stat-number {
    font-size: 32px;
    font-weight: 800;
    color: #333;
    margin-bottom: 5px;
    transition: all 0.3s ease;
}

.stat-card:hover .stat-number {
    color: #e60012;
    transform: scale(1.05);
}

.stat-label {
    font-size: 14px;
    color: #666;
    font-weight: 500;
}



/* ============================================
   MENU CARD PICKUP/DROPOFF
   ============================================ */
.menu-card {
    background: white;
    border-radius: 24px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
}

.menu-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(230,0,18,0.05), transparent);
    transition: left 0.5s ease;
}

.menu-card:hover::after {
    left: 100%;
}

.menu-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 35px rgba(230,0,18,0.2);
}

.menu-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    transition: all 0.3s ease;
}

/* Menu Icon Image */
/* Menu Icon Image - Versi Keren tapi Aman */
.menu-icon-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.menu-icon-img {
    width: 100px;
    height: 100px;
    object-fit: contain;
    border-radius: 50%;
    transition: all 0.3s ease;
    background: #fff5f5;
    padding: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

/* Hover effect - gambar membesar dan background berubah */
.menu-card:hover .menu-icon-img {
    transform: scale(1.08);
    background: #e60012;
    box-shadow: 0 8px 20px rgba(230,0,18,0.3);
}

/* Opsional: tambahan efek pada gambar itu sendiri */
.menu-card:hover .menu-icon-img {
    filter: drop-shadow(0 2px 5px rgba(0,0,0,0.2));
}

.menu-card:hover .menu-icon {
    background: #e60012;
    transform: scale(1.1);
}

.menu-icon i {
    font-size: 36px;
    color: #e60012;
    transition: all 0.3s ease;
}

.menu-card:hover .menu-icon i {
    color: white;
}

.menu-card h5 {
    font-weight: 700;
    margin-bottom: 8px;
}

.menu-card p {
    font-size: 13px;
    color: #666;
    margin-bottom: 0;
}

/* ============================================
   FITUR CARD
   ============================================ */
.fitur-card {
    background: white;
    border-radius: 20px;
    padding: 25px 15px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
}

.fitur-card::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: #e60012;
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.fitur-card:hover::before {
    transform: scaleX(1);
}

.fitur-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(230,0,18,0.15);
}

.fitur-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #fff0f0 0%, #ffe5e5 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    transition: all 0.4s ease;
}

.fitur-card:hover .fitur-icon {
    background: #e60012;
    transform: rotateY(360deg);
}

.fitur-icon i {
    font-size: 28px;
    color: #e60012;
    transition: all 0.3s ease;
}

.fitur-card:hover .fitur-icon i {
    color: white;
}

.fitur-card h6 {
    font-weight: 700;
    margin-bottom: 5px;
    font-size: 15px;
}

.fitur-card small {
    font-size: 11px;
    color: #999;
}

/* ============================================
   SERVICE CARD
   ============================================ */
.service-card {
    background: white;
    border-radius: 24px;
    padding: 30px 25px;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
}

.service-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #e60012, #ff4d4d);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.service-card:hover::before {
    transform: scaleX(1);
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 35px rgba(230,0,18,0.15);
}

.service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    transition: all 0.3s ease;
}

.service-card:hover .service-icon {
    background: #e60012;
    transform: scale(1.05);
}

.service-icon i {
    font-size: 36px;
    color: #e60012;
    transition: all 0.3s ease;
}

.service-card:hover .service-icon i {
    color: white;
}

.service-card h4 {
    font-weight: 700;
    margin-bottom: 10px;
}

.service-card p {
    color: #666;
    margin-bottom: 15px;
}

.service-badge {
    display: inline-block;
    background: #f0f0f0;
    padding: 6px 20px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    color: #555;
    transition: all 0.3s ease;
}

.service-card:hover .service-badge {
    background: #e60012;
    color: white;
}

/* ============================================
   SECTION TITLE
   ============================================ */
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

.section-subtitle {
    font-size: 14px;
    color: #888;
    margin-top: 15px;
}

/* ============================================
   HERO CAROUSEL
   ============================================ */
.hero-carousel {
    margin-top: -76px;
    position: relative;
    z-index: 1;
}

.carousel-item {
    transition: transform 0.6s ease-in-out, opacity 0.5s ease-in-out !important;
}

/* Animasi fade in untuk gambar saat slide aktif */
@keyframes fadeInScale {
    0% {
        opacity: 0;
        transform: scale(0.95);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

.carousel-item.active .hero-image-container {
    animation: fadeInScale 0.5s ease-out forwards;
}

/* Animasi teks */
.carousel-item .animate__animated {
    animation-duration: 0.5s;
}

.animate__delay-1s {
    animation-delay: 0.1s;
}

.animate__delay-2s {
    animation-delay: 0.2s;
}

.animate__delay-3s {
    animation-delay: 0.3s;
}

/* ============================================
   TOMBOL CAROUSEL PREV/NEXT
   ============================================ */
.carousel-control-prev,
.carousel-control-next {
    width: 45px;
    height: 45px;
    background: rgba(255,255,255,0.9);
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.hero-carousel:hover .carousel-control-prev,
.hero-carousel:hover .carousel-control-next {
    opacity: 1;
}

.carousel-control-prev {
    left: 20px;
}

.carousel-control-next {
    right: 20px;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    width: 24px;
    height: 24px;
    background-size: 60%;
    filter: invert(1);
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    background: #e60012;
    transform: translateY(-50%) scale(1.1);
}

.carousel-control-prev:hover .carousel-control-prev-icon,
.carousel-control-next:hover .carousel-control-next-icon {
    filter: invert(0);
}

/* ============================================
   CAROUSEL INDICATORS
   ============================================ */
.carousel-indicators button {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin: 0 6px;
    background: rgba(255,255,255,0.5);
    transition: all 0.3s ease;
}

.carousel-indicators button:hover {
    transform: scale(1.2);
    background: rgba(255,255,255,0.8);
}

.carousel-indicators button.active {
    background: #e60012;
    width: 30px;
    border-radius: 10px;
}

/* ============================================
   HERO BANNER IMAGE
   ============================================ */
.hero-image-container {
    position: relative;
    width: 100%;
    max-width: 500px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 400px;
}

.hero-banner-img {
    width: 100%;
    max-width: 85%;
    height: auto;
    max-height: 380px;
    object-fit: contain;
    filter: drop-shadow(0 10px 25px rgba(0,0,0,0.15));
    transition: transform 0.3s ease;
}

.hero-banner-img:hover {
    transform: scale(1.02);
    filter: drop-shadow(0 15px 35px rgba(0,0,0,0.2));
}

/* Hero icon circle */
.hero-icon-circle {
    width: 280px;
    height: 280px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    backdrop-filter: blur(5px);
}

.hero-icon-circle i {
    font-size: 120px;
    opacity: 0.9;
}

/* ============================================
   TRACKING CARD
   ============================================ */
.tracking-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.tracking-card:hover {
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
}

.tracking-input-group {
    display: flex;
    gap: 10px;
}

.tracking-input-group input {
    flex: 1;
    border: 1px solid #e0e0e0;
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
    transition: all 0.3s ease;
}

.tracking-input-group button:hover {
    background: #cc0010;
    transform: translateY(-2px);
}

/* ============================================
   PROMO BANNER
   ============================================ */
.promo-banner {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    border-radius: 24px;
    padding: 30px 35px;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}

.promo-banner::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -60%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    transform: rotate(25deg);
    transition: all 0.5s ease;
}

.promo-banner:hover::before {
    left: -30%;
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

.promo-banner h4 {
    font-weight: 800;
    margin-bottom: 8px;
    font-size: 28px;
}

.promo-banner p {
    opacity: 0.8;
    margin-bottom: 0;
}

.promo-icon i {
    font-size: 70px;
    opacity: 0.4;
    transition: all 0.3s ease;
}

.promo-banner:hover .promo-icon i {
    opacity: 0.7;
    transform: scale(1.05);
}

/* ============================================
   TABLE CARD (PENGIRIMAN TERBARU)
   ============================================ */
.table-card {
    border-radius: 20px;
    overflow: hidden;
}

.table-card .table {
    margin-bottom: 0;
}

.table-card .table th {
    font-weight: 700;
    background: #f8f9fa;
    border-bottom: 2px solid #e60012;
    padding: 15px;
}

.table-card .table td {
    padding: 15px;
    vertical-align: middle;
}

.table-card .table tr:hover {
    background: #fff5f5;
}

/* ============================================
   STATS FOOTER
   ============================================ */
.stats {
    background: white;
    padding: 40px 0;
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 768px) {
    .carousel-item { 
        min-height: 600px; 
        text-align: center; 
    }
    .carousel-item h1 { 
        font-size: 2rem; 
    }
    .tracking-input-group { 
        flex-direction: column; 
    }
    .tracking-input-group button { 
        padding: 12px; 
    }
    .hero-carousel { 
        margin-top: -65px; 
    }
    .section-title:after { 
        left: 50%; 
        transform: translateX(-50%); 
    }
    .section-title { 
        text-align: center; 
        display: block; 
    }
    .hero-image-container {
        max-width: 320px;
        min-height: 260px;
        margin-top: 20px;
    }
    .hero-banner-img {
        max-height: 240px;
        max-width: 85%;
    }
    .hero-icon-circle {
        width: 180px;
        height: 180px;
    }
    .hero-icon-circle i {
        font-size: 70px;
    }
    .carousel-control-prev,
    .carousel-control-next {
        display: none;
    }
}

/* Responsive untuk tablet */
@media (max-width: 992px) and (min-width: 769px) {
    .hero-image-container {
        max-width: 400px;
        min-height: 320px;
    }
    .hero-banner-img {
        max-height: 300px;
        max-width: 90%;
    }
    .hero-icon-circle {
        width: 220px;
        height: 220px;
    }
    .hero-icon-circle i {
        font-size: 90px;
    }
}

/* View All Button */
.btn-view-all {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    color: #e60012;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 30px;
    transition: all 0.3s ease;
}

.btn-view-all:hover {
    background: #ffe5e5;
    transform: translateX(5px);
}

.btn-view-all i {
    transition: transform 0.3s ease;
}

.btn-view-all:hover i {
    transform: translateX(3px);
}

/* Shipment Card */
.shipment-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.shipment-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    overflow: hidden;
    cursor: pointer;
    transition: all 0.3s ease;
}

.shipment-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(230,0,18,0.12);
}

.shipment-card-header {
    padding: 18px 24px;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-bottom: 1px solid #edf2f7;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.shipment-icon {
    width: 45px;
    height: 45px;
    background: #ffe5e5;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.shipment-icon i {
    font-size: 20px;
    color: #e60012;
}

.shipment-tracking-number {
    font-weight: 700;
    font-size: 16px;
    color: #1a202c;
    letter-spacing: 0.5px;
}

.shipment-date {
    font-size: 12px;
    color: #718096;
    margin-top: 4px;
}

.shipment-status {
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Body Card */
.shipment-card-body {
    padding: 20px 24px;
}

.route-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.route-point {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
}

.route-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

.route-dot.origin {
    background: #10b981;
    box-shadow: 0 0 0 2px rgba(16,185,129,0.2);
}

.route-dot.destination {
    background: #e60012;
    box-shadow: 0 0 0 2px rgba(230,0,18,0.2);
}

.route-text small {
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.route-text p {
    font-size: 14px;
    font-weight: 600;
}

.route-line {
    flex: 1;
    height: 2px;
    background: linear-gradient(90deg, #10b981, #e60012);
    position: relative;
}

.route-line::after {
    content: '';
    position: absolute;
    right: -4px;
    top: -3px;
    width: 8px;
    height: 8px;
    background: #e60012;
    border-radius: 50%;
}

.shipment-weight, .shipment-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 14px;
}

.shipment-weight span, .shipment-item span {
    font-weight: 500;
}

.shipment-price {
    margin-bottom: 8px;
}

.shipment-price small {
    font-size: 11px;
}

/* Badge Payment */
.badge-payment {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.badge-payment.paid {
    background: #d1fae5;
    color: #10b981;
}

.badge-payment.unpaid {
    background: #fed7aa;
    color: #f59e0b;
}

/* Footer Card */
.shipment-card-footer {
    padding: 16px 24px;
    background: #fafbfc;
    border-top: 1px solid #edf2f7;
}

.progress-shipment {
    flex: 1;
    margin-right: 20px;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    font-weight: 500;
    margin-bottom: 6px;
    color: #64748b;
}

.progress-bar-wrapper {
    height: 6px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #e60012, #ff4d4d);
    border-radius: 10px;
    transition: width 0.5s ease;
    width: 0%;
}

.btn-detail {
    background: transparent;
    border: 1px solid #e2e8f0;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    color: #4a5568;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-detail:hover {
    background: #e60012;
    border-color: #e60012;
    color: white;
    transform: translateX(3px);
}

/* Empty State */
.empty-shipment {
    background: white;
    border-radius: 24px;
    padding: 50px 30px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.empty-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.empty-icon i {
    font-size: 40px;
    color: #e60012;
}

/* Responsive */
@media (max-width: 768px) {
    .shipment-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .shipment-status {
        align-self: flex-start;
    }
    
    .route-info {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .route-line {
        width: 2px;
        height: 30px;
        margin-left: 5px;
    }
    
    .route-line::after {
        bottom: -4px;
        top: auto;
        right: auto;
        left: -3px;
    }
    
    .shipment-card-footer .d-flex {
        flex-direction: column;
        gap: 15px;
    }
    
    .progress-shipment {
        margin-right: 0;
        width: 100%;
    }
    
    .btn-detail {
        width: 100%;
        text-align: center;
    }
    
    .shipment-card-body .row > div {
        text-align: center;
    }
    
    .route-point {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .shipment-card-header,
    .shipment-card-body,
    .shipment-card-footer {
        padding: 15px;
    }
    
    .shipment-tracking-number {
        font-size: 14px;
    }
}
</style>

<!-- Tambahkan Animate.css untuk animasi -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
// =============================================
// QR CODE SCANNER - PERBAIKAN
// =============================================
let html5QrcodeScanner = null;
let isScanning = false;
let currentTrackingNumber = '';

document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi modal scan jika belum ada
    initScanModal();
    
    // Setup QR Scanner buttons
    const startCameraBtn = document.getElementById('startCameraBtn');
    if (startCameraBtn) {
        startCameraBtn.addEventListener('click', function() {
            startScanner();
        });
    }
    
    const uploadFileBtn = document.getElementById('uploadFileBtn');
    if (uploadFileBtn) {
        uploadFileBtn.addEventListener('click', function() {
            document.getElementById('qr-input-file').click();
        });
    }
    
    const qrInputFile = document.getElementById('qr-input-file');
    if (qrInputFile) {
        qrInputFile.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            Swal.fire({
                title: 'Memproses QR Code...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const html5QrCode = new Html5Qrcode("qr-reader");
            html5QrCode.scanFile(file, true)
                .then(decodedText => {
                    document.getElementById('trackingNumberInput').value = decodedText;
                    Swal.close();
                    setTimeout(() => { 
                        const modal = bootstrap.Modal.getInstance(document.getElementById('scanModal'));
                        if (modal) modal.hide();
                        showTracking(decodedText); 
                    }, 500);
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Membaca QR Code',
                        text: 'Pastikan QR code jelas dan terbaca',
                        confirmButtonColor: '#e60012'
                    });
                });
        });
    }
    
    const scanModal = document.getElementById('scanModal');
    if (scanModal) {
        scanModal.addEventListener('hidden.bs.modal', function () {
            if (html5QrcodeScanner && isScanning) { 
                html5QrcodeScanner.stop().catch(() => {}); 
                isScanning = false; 
            }
            const qrReader = document.getElementById('qr-reader');
            if (qrReader) qrReader.innerHTML = '';
        });
    }
});

function initScanModal() {
    // Cek apakah modal scan sudah ada, jika belum buat
    let scanModal = document.getElementById('scanModal');
    if (!scanModal) {
        scanModal = document.createElement('div');
        scanModal.className = 'modal fade';
        scanModal.id = 'scanModal';
        scanModal.setAttribute('tabindex', '-1');
        scanModal.innerHTML = `
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="fas fa-qrcode me-2"></i>Scan QR Code Resi</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div id="qr-reader" style="width: 100%;"></div>
                        <div class="mt-3">
                            <button id="startCameraBtn" class="btn btn-danger btn-sm">
                                <i class="fas fa-camera"></i> Mulai Scan
                            </button>
                            <button id="uploadFileBtn" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-upload"></i> Upload QR Code
                            </button>
                            <input type="file" id="qr-input-file" accept="image/*" style="display: none;">
                        </div>
                        <div class="mt-3 text-muted small">
                            <i class="fas fa-info-circle"></i> Arahkan kamera ke QR code resi
                        </div>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(scanModal);
    }
}

function startScanner() {
    const qrReader = document.getElementById('qr-reader');
    if (!qrReader) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Scanner tidak tersedia',
            confirmButtonColor: '#e60012'
        });
        return;
    }
    
    qrReader.innerHTML = '';
    
    Swal.fire({
        title: 'Mengaktifkan Kamera',
        text: 'Mohon izinkan akses kamera',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    html5QrcodeScanner = new Html5Qrcode("qr-reader");
    html5QrcodeScanner.start(
        { facingMode: "environment" }, 
        { fps: 10, qrbox: 250 }, 
        (decodedText) => {
            document.getElementById('trackingNumberInput').value = decodedText;
            html5QrcodeScanner.stop();
            isScanning = false;
            Swal.close();
            setTimeout(() => { 
                const modal = bootstrap.Modal.getInstance(document.getElementById('scanModal'));
                if (modal) modal.hide();
                showTracking(decodedText); 
            }, 500);
        }, 
        (errorMessage) => {
            // Ignore errors, continue scanning
        }
    ).catch(err => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal Mengakses Kamera',
            text: 'Pastikan Anda mengizinkan akses kamera',
            confirmButtonColor: '#e60012'
        });
    });
    isScanning = true;
    Swal.close();
}

// =============================================
// TRACKING FUNCTION DIPERBAIKI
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
    
    // Tampilkan loading dengan SweetAlert
    Swal.fire({
        title: 'Memuat Data Pengiriman',
        text: 'Mohon tunggu sebentar...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        },
        showConfirmButton: false
    });
    
    fetch(`/customer/track-by-number/${trackingNumber}`)
        .then(response => response.json())
        .then(data => {
            Swal.close();
            if (data.success) {
                renderModernTrackingModal(data);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Resi Tidak Ditemukan',
                    text: data.message || 'Nomor resi tidak ditemukan atau bukan milik Anda',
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

function renderModernTrackingModal(data) {
    const s = data.shipment;
    const trackings = data.trackings || [];
    
    // Ambil status dari shipment (bukan dari tracking terakhir)
    const currentStatus = s.status;
    const config = getStatusConfig(currentStatus);
    
    // Hitung progress berdasarkan status
    const progressPercent = getProgressPercentage(currentStatus);
    
    // Debug log
    console.log('Current Status:', currentStatus);
    console.log('Progress Percent:', progressPercent);
    console.log('Config:', config);
    
    // Buat modal HTML dengan desain modern
    const modalHtml = `
        <div class="tracking-modal-modern">
            <div class="tracking-modal-header" style="background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-truck fa-2x text-white opacity-75"></i>
                    </div>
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
                <!-- Progress Timeline -->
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
                
                <!-- Informasi Pengiriman -->
                <div class="tracking-info-grid">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt text-danger"></i>
                        <div>
                            <small class="text-muted">Dari</small>
                            <p class="mb-0 fw-bold">${s.origin_city || '-'}</p>
                        </div>
                    </div>
                    <div class="info-arrow">
                        <i class="fas fa-arrow-right text-muted"></i>
                    </div>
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
                
                <!-- Riwayat Tracking -->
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
                
                <!-- Informasi Pengirim & Penerima -->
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
                <a href="/customer/shipment-detail/${s.id}" class="btn btn-danger w-100">
                    <i class="fas fa-arrow-right me-2"></i> Lihat Detail Lengkap
                </a>
            </div>
        </div>
    `;
    
    // Buat modal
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
// Helper functions - PERBAIKAN
function getProgressPercentage(status) {
    const progress = {
        'pending': 5,
        'cancel_request': 0,
        'cancelled': 0,
        'picked_up': 25,
        'in_transit': 50,
        'arrived_at_branch': 70,
        'out_for_delivery': 85,
        'delivered': 100
    };
    return progress[status] || 0;
}

function getStepStatus(currentStatus, stepKey) {
    // Urutan status yang benar
    const order = ['pending', 'picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery', 'delivered'];
    
    // Handle status khusus
    if (currentStatus === 'cancelled' || currentStatus === 'cancel_request') {
        if (stepKey === 'pending') return 'active';
        return '';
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
        'pending': 'fa-clock',
        'cancel_request': 'fa-clock',
        'picked_up': 'fa-box-open',
        'in_transit': 'fa-truck',
        'arrived_at_branch': 'fa-flag-checkered',
        'out_for_delivery': 'fa-motorcycle',
        'delivered': 'fa-check-circle',
        'cancelled': 'fa-times-circle'
    };
    return icons[status] || 'fa-circle';
}

function getStatusTextFromCode(status) {
    const texts = {
        'pending': 'Menunggu Konfirmasi',
        'cancel_request': 'Pengajuan Pembatalan',
        'picked_up': 'Paket Dijemput',
        'in_transit': 'Dalam Perjalanan',
        'arrived_at_branch': 'Tiba di Cabang',
        'out_for_delivery': 'Sedang Dikirim',
        'delivered': 'Pesanan Selesai',
        'cancelled': 'Dibatalkan'
    };
    return texts[status] || status;
}

// Status config untuk badge
function getStatusConfig(status) {
    const config = {
        'delivered': { color: '#10b981', bg: '#d1fae5', icon: 'fa-check-circle', text: 'Pesanan Selesai' },
        'pending': { color: '#f59e0b', bg: '#fed7aa', icon: 'fa-clock', text: 'Menunggu Konfirmasi' },
        'cancel_request': { color: '#f59e0b', bg: '#fed7aa', icon: 'fa-clock', text: 'Pengajuan Pembatalan' },
        'picked_up': { color: '#3b82f6', bg: '#dbeafe', icon: 'fa-box-open', text: 'Paket Dijemput' },
        'in_transit': { color: '#8b5cf6', bg: '#e9d5ff', icon: 'fa-truck', text: 'Dalam Perjalanan' },
        'arrived_at_branch': { color: '#06b6d4', bg: '#cffafe', icon: 'fa-flag-checkered', text: 'Tiba di Cabang' },
        'out_for_delivery': { color: '#ef4444', bg: '#fee2e2', icon: 'fa-motorcycle', text: 'Sedang Dikirim' },
        'cancelled': { color: '#6b7280', bg: '#f3f4f6', icon: 'fa-times-circle', text: 'Dibatalkan' }
    };
    return config[status] || config.pending;
}

function showPhotoModal(photoUrl) {
    Swal.fire({
        imageUrl: photoUrl,
        imageAlt: 'Bukti Pengiriman',
        showCloseButton: true,
        showConfirmButton: false,
        width: 'auto',
        customClass: {
            popup: 'photo-swal'
        }
    });
}

// Tambahkan CSS untuk tracking modal
const trackingStyle = document.createElement('style');
trackingStyle.textContent = `
    .tracking-modal-modern {
        font-family: 'Inter', sans-serif;
    }
    .tracking-modal-header {
        padding: 25px 25px 20px;
        position: relative;
    }
    .tracking-badge {
        display: inline-block;
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
    }
    .tracking-modal-body {
        padding: 25px;
    }
    .tracking-progress-section {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 25px;
    }
    .tracking-progress-bar {
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .tracking-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #e60012, #ff4d4d);
        border-radius: 10px;
        transition: width 0.5s ease;
    }
    .tracking-steps {
        display: flex;
        justify-content: space-between;
    }
    .tracking-step {
        text-align: center;
        flex: 1;
    }
    .step-dot {
        width: 12px;
        height: 12px;
        background: #cbd5e1;
        border-radius: 50%;
        margin: 0 auto 8px;
        transition: all 0.3s ease;
    }
    .tracking-step.active .step-dot {
        background: #e60012;
        box-shadow: 0 0 0 3px rgba(230,0,18,0.2);
    }
    .tracking-step.completed .step-dot {
        background: #10b981;
    }
    .step-label {
        font-size: 11px;
        color: #94a3b8;
    }
    .tracking-step.active .step-label {
        color: #e60012;
        font-weight: 600;
    }
    .tracking-step.completed .step-label {
        color: #10b981;
    }
    .tracking-info-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        background: #f8f9fa;
        border-radius: 16px;
        padding: 15px 20px;
        margin-bottom: 25px;
    }
    .info-item {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .info-item i {
        font-size: 20px;
        width: 30px;
    }
    .info-arrow {
        display: flex;
        align-items: center;
        color: #cbd5e1;
    }
    .tracking-timeline {
        max-height: 350px;
        overflow-y: auto;
        margin-bottom: 20px;
    }
    .timeline-item {
        display: flex;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #edf2f7;
        position: relative;
    }
    .timeline-item.latest {
        background: #fff5f5;
        margin: 0 -10px;
        padding: 15px 25px;
        border-radius: 12px;
    }
    .timeline-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .timeline-icon.success {
        background: #d1fae5;
        color: #10b981;
    }
    .timeline-icon.danger {
        background: #fee2e2;
        color: #ef4444;
    }
    .timeline-icon.info {
        background: #fee2e2;
        color: #e60012;
    }
    .timeline-content {
        flex: 1;
    }
    .contact-info-card {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8f9fa;
        padding: 12px;
        border-radius: 12px;
    }
    .tracking-modal-footer {
        padding: 20px 25px;
        background: #f8f9fa;
        border-top: 1px solid #edf2f7;
    }
    @media (max-width: 768px) {
        .tracking-info-grid {
            flex-direction: column;
        }
        .info-arrow {
            transform: rotate(90deg);
            text-align: center;
        }
        .tracking-steps {
            font-size: 10px;
        }
        .step-label {
            font-size: 9px;
        }
    }
`;
document.head.appendChild(trackingStyle);

// Pastikan fungsi global tersedia
window.showTracking = showTracking;
</script>
@endsection