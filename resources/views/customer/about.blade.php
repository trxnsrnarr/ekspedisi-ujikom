@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<!-- Hero Section About -->
<section class="about-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-hero-content">
                    <div class="badge-about mb-3 animate__animated animate__fadeInUp">
                        <i class="fas fa-info-circle me-2"></i> Tentang Kami
                    </div>
                    <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInLeft">
                        {{ $about->title ?? 'Tentang EkspedisiOnline' }}
                    </h1>
                    <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
                        {{ $companyTagline ?? 'Layanan pengiriman terpercaya ke seluruh Indonesia' }}
                    </p>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="about-hero-image animate__animated animate__zoomIn">
                    <div class="hero-icon-wrapper">
                        <i class="fas fa-truck-fast fa-6x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-6">
            <div class="about-content">
                <div class="section-badge mb-3">
                    <span class="badge-red">Profil Perusahaan</span>
                </div>
                <h2 class="fw-bold mb-4">{{ $about->title ?? 'Tentang EkspedisiOnline' }}</h2>
                <div class="about-description">
                    {!! $about->description ?? '<p>EkspedisiOnline adalah perusahaan logistik yang berkomitmen memberikan layanan pengiriman cepat, aman, dan terpercaya ke seluruh Indonesia. Dengan jaringan luas dan teknologi tracking real-time, kami memastikan setiap paket sampai tepat waktu.</p>' !!}
                </div>
                
                @if($about->vision)
                <div class="vision-card mt-4">
                    <div class="vision-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="vision-content">
                        <h5 class="fw-bold">Visi</h5>
                        <p class="mb-0">{{ $about->vision }}</p>
                    </div>
                </div>
                @endif
                
                @if($about->mission)
                <div class="mission-card mt-3">
                    <div class="mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="mission-content">
                        <h5 class="fw-bold">Misi</h5>
                        <p class="mb-0">{{ $about->mission }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="about-image-wrapper">
                @if($about && $about->image && file_exists(public_path($about->image)))
                    <div class="about-image-container">
                        <img src="{{ asset($about->image) }}" alt="Tentang Kami" class="about-image">
                        <div class="image-overlay"></div>
                    </div>
                @else
                    <div class="about-image-placeholder">
                        <i class="fas fa-building fa-6x text-muted"></i>
                        <p>Gambar Perusahaan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Nilai Perusahaan -->
<section class="values-section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="badge-red">Nilai Kami</span>
            <h2 class="fw-bold">Core Values</h2>
            <p class="text-muted">Prinsip yang menjadi dasar kami dalam melayani</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h5>Cepat</h5>
                    <p>Pengiriman tepat waktu</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5>Aman</h5>
                    <p>Barang terjamin sampai</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h5>Terpercaya</h5>
                    <p>Integritas tinggi</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5>Inovatif</h5>
                    <p>Terus berkembang</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-wrapper">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold">Siap mengirim paket Anda?</h3>
                    <p class="mb-0 opacity-75">Nikmati layanan pengiriman terbaik dari EkspedisiOnline</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="{{ route('customer.single-order') }}" class="btn-cta">
                        Kirim Sekarang <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ============================================
   ABOUT HERO SECTION
   ============================================ */
.about-hero {
    background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
    padding: 60px 0;
    margin-top: -36px;
    position: relative;
    overflow: hidden;
}

.about-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}

.about-hero::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.03);
    border-radius: 50%;
}

.badge-about {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 6px 18px;
    border-radius: 30px;
    font-size: 14px;
    color: white;
}

.about-hero-content h1 {
    color: white;
}

.about-hero-content p {
    color: rgba(255,255,255,0.9);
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

/* ============================================
   ABOUT CONTENT
   ============================================ */
.section-badge {
    margin-bottom: 15px;
}

.badge-red {
    display: inline-block;
    background: #ffe5e5;
    color: #e60012;
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
}

.about-description {
    line-height: 1.8;
    color: #555;
}

.vision-card, .mission-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    gap: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    border: 1px solid rgba(230,0,18,0.1);
}

.vision-card:hover, .mission-card:hover {
    transform: translateX(8px);
    box-shadow: 0 10px 30px rgba(230,0,18,0.1);
    border-color: #e60012;
}

.vision-icon, .mission-icon {
    width: 50px;
    height: 50px;
    background: #ffe5e5;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.vision-icon i, .mission-icon i {
    font-size: 24px;
    color: #e60012;
}

.vision-content h5, .mission-content h5 {
    margin-bottom: 5px;
}

.vision-content p, .mission-content p {
    color: #666;
    font-size: 14px;
}

/* ============================================
   ABOUT IMAGE
   ============================================ */
.about-image-wrapper {
    position: relative;
}

.about-image-container {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.about-image {
    width: 100%;
    height: auto;
    transition: all 0.5s ease;
}

.about-image-container:hover .about-image {
    transform: scale(1.05);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(230,0,18,0.2), transparent);
}

.about-image-placeholder {
    background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
    border-radius: 24px;
    height: 400px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

/* ============================================
   STATISTIK ABOUT
   ============================================ */
.stats-about {
    background: white;
    padding: 60px 0;
}

.stat-card-about {
    background: white;
    border-radius: 20px;
    padding: 30px 20px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
}

.stat-card-about::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #e60012, #ff4d4d);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.stat-card-about:hover::before {
    transform: scaleX(1);
}

.stat-card-about:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 35px rgba(230,0,18,0.15);
}

.stat-icon-about {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    transition: all 0.3s ease;
}

.stat-card-about:hover .stat-icon-about {
    background: #e60012;
    transform: scale(1.1);
}

.stat-icon-about i {
    font-size: 32px;
    color: #e60012;
    transition: all 0.3s ease;
}

.stat-card-about:hover .stat-icon-about i {
    color: white;
}

.stat-number {
    font-size: 36px;
    font-weight: 800;
    color: #333;
    display: inline-block;
}

.stat-card-about:hover .stat-number {
    color: #e60012;
}

.stat-plus, .stat-hour {
    font-size: 24px;
    font-weight: 700;
    color: #e60012;
    display: inline-block;
    margin-left: 5px;
}

.stat-label {
    font-size: 14px;
    color: #666;
    margin-top: 5px;
}

/* ============================================
   VALUES SECTION
   ============================================ */
.values-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.value-card {
    background: white;
    border-radius: 20px;
    padding: 30px 20px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    cursor: pointer;
}

.value-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 35px rgba(230,0,18,0.15);
}

.value-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    transition: all 0.3s ease;
}

.value-card:hover .value-icon {
    background: #e60012;
    transform: scale(1.1);
}

.value-icon i {
    font-size: 32px;
    color: #e60012;
    transition: all 0.3s ease;
}

.value-card:hover .value-icon i {
    color: white;
}

.value-card h5 {
    font-weight: 700;
    margin-bottom: 8px;
}

.value-card p {
    font-size: 13px;
    color: #666;
    margin-bottom: 0;
}

/* ============================================
   CTA SECTION
   ============================================ */
.cta-section {
    padding: 60px 0;
    background: white;
}

.cta-wrapper {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    border-radius: 24px;
    padding: 50px 40px;
    color: white;
}

.btn-cta {
    background: white;
    color: #e60012;
    padding: 12px 32px;
    border-radius: 40px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-cta:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    color: #e60012;
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 768px) {
    .about-hero {
        padding: 40px 0;
        text-align: center;
    }
    .hero-icon-wrapper {
        width: 180px;
        height: 180px;
        margin-top: 30px;
    }
    .hero-icon-wrapper i {
        font-size: 70px;
    }
    .vision-card, .mission-card {
        flex-direction: column;
        text-align: center;
    }
    .vision-icon, .mission-icon {
        margin: 0 auto;
    }
    .stat-number {
        font-size: 28px;
    }
    .cta-wrapper {
        padding: 30px 20px;
        text-align: center;
    }
    .value-card {
        padding: 20px 15px;
    }
}

@media (max-width: 992px) and (min-width: 769px) {
    .hero-icon-wrapper {
        width: 200px;
        height: 200px;
    }
    .hero-icon-wrapper i {
        font-size: 80px;
    }
}
</style>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<script>
// Animasi counter untuk statistik
document.addEventListener('DOMContentLoaded', function() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    const animateNumber = (element) => {
        const target = parseInt(element.getAttribute('data-count'));
        if (isNaN(target)) return;
        
        let current = 0;
        const increment = target / 50;
        const updateNumber = () => {
            current += increment;
            if (current < target) {
                element.innerText = Math.floor(current);
                requestAnimationFrame(updateNumber);
            } else {
                element.innerText = target;
            }
        };
        updateNumber();
    };
    
    // Observer untuk memulai animasi saat elemen terlihat
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateNumber(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    statNumbers.forEach(stat => observer.observe(stat));
});
</script>

@endsection