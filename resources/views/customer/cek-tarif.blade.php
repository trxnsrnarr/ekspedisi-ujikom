@extends('layouts.app')

@section('title', 'Cek Biaya Pengiriman')

@section('content')
<style>
    /* Hero Section */
    .rate-hero {
        background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
        padding: 60px 0;
        margin-top: -36px;
        position: relative;
        overflow: hidden;
    }
    
    .rate-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    
    .rate-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    
    .badge-rate {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 14px;
        color: white;
        margin-bottom: 20px;
    }
    
    .rate-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        color: white;
    }
    
    .rate-hero p {
        color: rgba(255,255,255,0.9);
        font-size: 1.1rem;
    }
    
    .hero-icon-wrapper {
        width: 250px;
        height: 250px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    
    .hero-icon-wrapper i {
        font-size: 100px;
        color: white;
    }
    
    /* Back Button */
    .btn-back-custom {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        border: 1.5px solid #e2e8f0;
        color: #4a5568;
        border-radius: 40px;
        padding: 10px 24px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        margin-bottom: 20px;
    }
    
    .btn-back-custom:hover {
        border-color: #e60012;
        color: #e60012;
        transform: translateX(-5px);
        box-shadow: 0 5px 15px rgba(230,0,18,0.1);
    }
    
    .btn-back-custom i {
        transition: transform 0.3s ease;
    }
    
    .btn-back-custom:hover i {
        transform: translateX(-3px);
    }
    
    /* Calculator Card */
    .card-calculator {
        border: none;
        border-radius: 32px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-top: -50px;
        background: white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-calculator:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 50px rgba(230,0,18,0.15);
    }
    
    .form-label {
        font-weight: 600;
        font-size: 0.8rem;
        margin-bottom: 8px;
        color: #2d3748;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-control, .form-select {
        border-radius: 14px;
        padding: 14px 18px;
        border: 1.5px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #e60012;
        box-shadow: 0 0 0 3px rgba(230,0,18,0.1);
        transform: scale(1.02);
    }
    
    .service-option {
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        flex: 1;
    }
    
    .service-option:hover {
        border-color: #e60012;
        background: #fff5f5;
        transform: translateY(-3px);
    }
    
    .service-option.active {
        border-color: #e60012;
        background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
        box-shadow: 0 4px 15px rgba(230,0,18,0.15);
    }
    
    .service-option strong {
        font-size: 1rem;
    }
    
    .btn-calculate {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border: none;
        border-radius: 16px;
        padding: 16px 32px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-calculate::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }
    
    .btn-calculate:hover::before {
        left: 100%;
    }
    
    .btn-calculate:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(230,0,18,0.4);
    }
    
    /* Result Card */
    .result-card {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        border-radius: 24px;
        padding: 30px;
        color: white;
        animation: slideUp 0.5s ease-out;
        position: relative;
        overflow: hidden;
    }
    
    .result-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .result-price {
        font-size: 56px;
        font-weight: 800;
        color: #ff4d4d;
        text-shadow: 0 2px 10px rgba(255,77,77,0.3);
    }
    
    /* Feature Cards */
    .feature-rate-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        height: 100%;
        margin-bottom: 20px;
    }
    
    .feature-rate-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(230,0,18,0.12);
    }
    
    .feature-rate-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        transition: all 0.3s ease;
    }
    
    .feature-rate-card:hover .feature-rate-icon {
        background: #e60012;
        transform: scale(1.1) rotateY(360deg);
    }
    
    .feature-rate-icon i {
        font-size: 30px;
        color: #e60012;
        transition: all 0.3s ease;
    }
    
    .feature-rate-card:hover .feature-rate-icon i {
        color: white;
    }
    
    .feature-rate-card h5 {
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .feature-rate-card p {
        color: #666;
        font-size: 14px;
    }
    
    /* Section Title */
    .section-title {
        position: relative;
        display: inline-block;
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 15px;
    }
    
    .section-title:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #e60012, #ff4d4d);
        border-radius: 3px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .rate-hero {
            text-align: center;
            padding: 40px 0;
            margin-top: -65px;
        }
        
        .rate-hero h1 {
            font-size: 2rem;
        }
        
        .hero-icon-wrapper {
            width: 180px;
            height: 180px;
            margin-top: 30px;
        }
        
        .hero-icon-wrapper i {
            font-size: 70px;
        }
        
        .result-price {
            font-size: 36px;
        }
        
        .card-calculator {
            margin-top: -30px;
        }
        
        .btn-back-custom {
            margin-left: 15px;
        }
    }
    
    @media (max-width: 480px) {
        .service-option strong {
            font-size: 0.8rem;
        }
        .service-option small {
            font-size: 0.7rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="rate-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="badge-rate animate__animated animate__fadeInUp">
                    <i class="fas fa-calculator me-2"></i> Kalkulator Tarif
                </div>
                <h1 class="animate__animated animate__fadeInLeft animate__slow">
                    Cek Biaya Pengiriman
                </h1>
                <p class="animate__animated animate__fadeInLeft animate__delay-1s">
                    Dapatkan estimasi biaya pengiriman dengan mudah dan cepat. Pilih rute, masukkan berat, dan hitung tarifnya.
                </p>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-icon-wrapper animate__animated animate__zoomIn animate__slow">
                    <i class="fas fa-truck-fast"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    <!-- Tombol Kembali -->
    <div class="row">
        <div class="col-12">
            <a href="{{ route('customer.dashboard') }}" class="btn-back-custom animate__animated animate__fadeInRight">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Calculator Card -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-calculator p-4 p-md-5 animate__animated animate__fadeInUp">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i> Kota Asal
                        </label>
                        <div class="city-select">
                            <select id="originCity" class="form-select">
                                <option value="">Pilih Kota Asal</option>
                                @foreach($allCities as $city)
                                    <option value="{{ $city }}">{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-map-pin text-danger me-1"></i> Kota Tujuan
                        </label>
                        <div class="city-select">
                            <select id="destinationCity" class="form-select">
                                <option value="">Pilih Kota Tujuan</option>
                                @foreach($allCities as $city)
                                    <option value="{{ $city }}">{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-weight-hanging text-danger me-1"></i> Berat (kg)
                        </label>
                        <input type="number" id="weight" class="form-control" value="1" step="0.5" min="0.5">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-truck text-danger me-1"></i> Layanan
                        </label>
                        <div class="d-flex gap-3">
                            <div class="service-option service-reg" data-service="reguler">
                                <strong>📦 Reguler</strong>
                                <small class="d-block text-muted">Estimasi 2-5 hari</small>
                            </div>
                            <div class="service-option service-ond" data-service="one_day">
                                <strong>⚡ One Day</strong>
                                <small class="d-block text-muted">Sampai besok</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-calculate w-100" onclick="calculateCost()">
                            <i class="fas fa-calculator me-2"></i> Hitung Biaya
                        </button>
                    </div>
                </div>
                
                <div id="result" class="mt-4" style="display: none;">
                    <div class="result-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <p class="text-white-50 mb-1">
                                    <i class="fas fa-route me-1"></i> <span id="resultRoute">-</span>
                                </p>
                                <h2 class="result-price mb-0" id="resultPrice">Rp 0</h2>
                                <p class="mb-0 mt-2" id="resultDesc"></p>
                            </div>
                            <div class="text-end">
                                <i class="fas fa-check-circle fa-3x text-success opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Section -->
    <div class="row mt-5 pt-4">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold section-title">Mengapa Memilih Kami?</h2>
            <p class="text-muted">Layanan pengiriman terpercaya untuk kebutuhan Anda</p>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-rate-card animate__animated animate__fadeInUp">
                <div class="feature-rate-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h5>Cepat</h5>
                <p>Pengiriman cepat tepat waktu</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-rate-card animate__animated animate__fadeInUp animate__delay-1s">
                <div class="feature-rate-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5>Aman</h5>
                <p>Asuransi perlindungan barang</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-rate-card animate__animated animate__fadeInUp animate__delay-2s">
                <div class="feature-rate-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h5>Transparan</h5>
                <p>Biaya jelas tanpa embel-embel</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-rate-card animate__animated animate__fadeInUp animate__delay-3s">
                <div class="feature-rate-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h5>Support 24/7</h5>
                <p>Layanan pelanggan siap membantu</p>
            </div>
        </div>
    </div>
</div>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let selectedService = 'reguler';

// Service option click handler with animation
document.querySelectorAll('.service-option').forEach(opt => {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.service-option').forEach(o => o.classList.remove('active'));
        this.classList.add('active');
        selectedService = this.dataset.service;
        
        // Haptic feedback (vibrate if supported)
        if (navigator.vibrate) navigator.vibrate(50);
    });
});
document.querySelector('.service-reg').classList.add('active');

async function calculateCost() {
    const origin = document.getElementById('originCity').value;
    const dest = document.getElementById('destinationCity').value;
    const weight = parseFloat(document.getElementById('weight').value);
    
    // Validasi dengan SweetAlert
    if (!origin) {
        await Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Silakan pilih kota asal',
            confirmButtonColor: '#e60012',
            confirmButtonText: 'OK'
        });
        document.getElementById('originCity').focus();
        return;
    }
    if (!dest) {
        await Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Silakan pilih kota tujuan',
            confirmButtonColor: '#e60012'
        });
        document.getElementById('destinationCity').focus();
        return;
    }
    if (origin === dest) {
        await Swal.fire({
            icon: 'error',
            title: 'Rute Tidak Valid',
            text: 'Kota asal dan tujuan tidak boleh sama',
            confirmButtonColor: '#e60012'
        });
        return;
    }
    if (isNaN(weight) || weight <= 0) {
        await Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Berat harus lebih dari 0 kg',
            confirmButtonColor: '#e60012'
        });
        document.getElementById('weight').focus();
        return;
    }
    
    // Show loading dengan SweetAlert
    Swal.fire({
        title: 'Sedang Menghitung',
        text: 'Mohon tunggu sebentar...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        },
        timer: 1000,
        timerProgressBar: true,
        showConfirmButton: false
    });
    
    // Show result container
    const resultDiv = document.getElementById('result');
    resultDiv.style.display = 'block';
    document.getElementById('resultPrice').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghitung...';
    document.getElementById('resultRoute').innerHTML = `${origin} → ${dest}`;
    document.getElementById('resultDesc').innerHTML = 'Sedang mencari tarif terbaik...';
    
    // Call API
    $.ajax({
        url: '/get-shipping-cost',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            origin_city: origin,
            destination_city: dest,
            weight: weight,
            service_type: selectedService
        },
        success: function(response) {
            if (response.success) {
                const price = response.price;
                const pricePerKg = response.price_per_kg;
                const days = response.estimated_days;
                
                document.getElementById('resultPrice').innerHTML = `Rp ${new Intl.NumberFormat('id-ID').format(price)}`;
                document.getElementById('resultDesc').innerHTML = `
                    <i class="fas fa-tag me-1"></i> ${selectedService === 'reguler' ? 'Reguler' : 'One Day'} | 
                    <i class="fas fa-calendar-alt me-1"></i> Estimasi ${days} hari | 
                    <i class="fas fa-weight-hanging me-1"></i> ${weight} kg |
                    <i class="fas fa-money-bill-wave me-1"></i> Rp ${new Intl.NumberFormat('id-ID').format(pricePerKg)}/kg
                `;
                
                // Animation on result
                const resultCard = document.querySelector('.result-card');
                resultCard.style.animation = 'none';
                resultCard.offsetHeight;
                resultCard.style.animation = 'slideUp 0.5s ease-out';
                
            } else {
                document.getElementById('resultPrice').innerHTML = 'Rp 0';
                document.getElementById('resultDesc').innerHTML = response.message || 'Tarif tidak tersedia untuk rute ini';
                document.getElementById('resultPrice').style.color = '#ff4d4d';
                
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: response.message || 'Tarif tidak tersedia untuk rute ini',
                    confirmButtonColor: '#e60012'
                });
            }
        },
        error: function(xhr) {
            console.error(xhr);
            document.getElementById('resultPrice').innerHTML = 'Rp 0';
            document.getElementById('resultDesc').innerHTML = 'Terjadi kesalahan. Silakan coba lagi.';
            
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan saat menghitung tarif. Silakan coba lagi.',
                confirmButtonColor: '#e60012'
            });
        }
    });
}
</script>
@endsection