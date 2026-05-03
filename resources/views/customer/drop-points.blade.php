@extends('layouts.app')

@section('title', 'Cari Drop Point')

@section('content')
<style>
    /* Hero Section */
    .drop-hero {
        background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
        padding: 60px 0;
        margin-top: -36px;
        position: relative;
        overflow: hidden;
    }
    
    .drop-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    
    .drop-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    
    .badge-drop {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 14px;
        color: white;
        margin-bottom: 20px;
    }
    
    .drop-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        color: white;
    }
    
    .drop-hero p {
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
    
    /* Search Card */
    .card-search {
        border: none;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        background: white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-search:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 50px rgba(230,0,18,0.15);
    }
    
    .search-box {
        border-radius: 50px;
        padding: 14px 24px;
        border: 1.5px solid #e2e8f0;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .search-box:focus {
        border-color: #e60012;
        box-shadow: 0 0 0 3px rgba(230,0,18,0.1);
        outline: none;
    }
    
    .btn-search {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border-radius: 50px;
        padding: 14px 32px;
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-search::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }
    
    .btn-search:hover::before {
        left: 100%;
    }
    
    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(230,0,18,0.3);
    }
    
    /* Branch Card */
    .branch-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 0;
        border: 1px solid #eee;
        transition: all 0.3s ease;
        animation: fadeInUp 0.5s ease-out;
        height: 100%;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .branch-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(230,0,18,0.12);
        border-color: #e60012;
    }
    
    .branch-icon {
        width: 55px;
        height: 55px;
        background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .branch-card:hover .branch-icon {
        background: #e60012;
        transform: scale(1.05);
    }
    
    .branch-icon i {
        font-size: 24px;
        color: #e60012;
        transition: all 0.3s ease;
    }
    
    .branch-card:hover .branch-icon i {
        color: white;
    }
    
    .branch-card h6 {
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    /* Feature Cards */
    .feature-drop-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        height: 100%;
        margin-bottom: 20px;
    }
    
    .feature-drop-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(230,0,18,0.12);
    }
    
    .feature-drop-icon {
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
    
    .feature-drop-card:hover .feature-drop-icon {
        background: #e60012;
        transform: scale(1.1) rotateY(360deg);
    }
    
    .feature-drop-icon i {
        font-size: 30px;
        color: #e60012;
        transition: all 0.3s ease;
    }
    
    .feature-drop-card:hover .feature-drop-icon i {
        color: white;
    }
    
    .feature-drop-card h5 {
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .feature-drop-card p {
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
    
    /* Empty State */
    .empty-state {
        background: white;
        border-radius: 24px;
        padding: 50px;
        text-align: center;
        animation: fadeInUp 0.5s ease-out;
    }
    
    .empty-state i {
        font-size: 70px;
        color: #cbd5e1;
        margin-bottom: 20px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .drop-hero {
            text-align: center;
            padding: 40px 0;
            margin-top: -65px;
        }
        
        .drop-hero h1 {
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
        
        .btn-search {
            margin-top: 10px;
            width: 100%;
        }
        
        .input-group {
            flex-direction: column;
        }
        
        .search-box {
            border-radius: 50px;
            margin-bottom: 10px;
        }
        
        .btn-back-custom {
            margin-left: 0;
        }
    }
    
    @media (max-width: 480px) {
        .branch-card {
            padding: 15px;
        }
        
        .branch-icon {
            width: 45px;
            height: 45px;
        }
        
        .branch-icon i {
            font-size: 20px;
        }
    }
</style>

<!-- Hero Section -->
<section class="drop-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="badge-drop animate__animated animate__fadeInUp">
                    <i class="fas fa-map-marker-alt me-2"></i> Drop Point
                </div>
                <h1 class="animate__animated animate__fadeInLeft animate__slow">
                    Cari Drop Point Terdekat
                </h1>
                <p class="animate__animated animate__fadeInLeft animate__delay-1s">
                    Temukan cabang dan drop point terdekat dari lokasi Anda untuk kemudahan kirim paket.
                </p>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-icon-wrapper animate__animated animate__zoomIn animate__slow">
                    <i class="fas fa-map-marked-alt"></i>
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
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Search Section -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-search p-4 p-md-5 animate__animated animate__fadeInUp">
                <div class="text-center mb-4">
                    <h5 class="fw-bold">
                        <i class="fas fa-search text-danger me-2"></i> Cari Drop Point
                    </h5>
                    <p class="text-muted small">Masukkan nama kota untuk mencari drop point terdekat</p>
                </div>
                
                <div class="d-flex gap-3 flex-wrap">
                    <input type="text" id="searchCity" class="search-box flex-grow-1" 
                           placeholder="Masukkan nama kota (contoh: Bogor, Jakarta, Surabaya)"
                           onkeypress="if(event.key === 'Enter') searchBranches()">
                    <button class="btn-search" onclick="searchBranches()">
                        <i class="fas fa-search me-2"></i> Cari Drop Point
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Branch List Result -->
    <div class="row justify-content-center mt-4">
        <div class="col-lg-10">
            <div id="branchList">
                <div class="empty-state animate__animated animate__fadeIn">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5 class="fw-bold mt-3">Belum Ada Pencarian</h5>
                    <p class="text-muted">Silakan cari drop point berdasarkan kota di atas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Section -->
    <div class="row mt-5 pt-4">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold section-title">Keunggulan Drop Point</h2>
            <p class="text-muted">Kemudahan mengirim paket di cabang kami</p>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-drop-card animate__animated animate__fadeInUp">
                <div class="feature-drop-icon">
                    <i class="fas fa-map-pin"></i>
                </div>
                <h5>Strategis</h5>
                <p>Lokasi mudah dijangkau</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-drop-card animate__animated animate__fadeInUp animate__delay-1s">
                <div class="feature-drop-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h5>Jam Operasional</h5>
                <p>Buka dari pagi hingga malam</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-drop-card animate__animated animate__fadeInUp animate__delay-2s">
                <div class="feature-drop-icon">
                    <i class="fas fa-box"></i>
                </div>
                <h5>Packing Gratis</h5>
                <p>Bantuan packing aman</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-drop-card animate__animated animate__fadeInUp animate__delay-3s">
                <div class="feature-drop-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h5>CS Ramah</h5>
                <p>Pelayanan terbaik</p>
            </div>
        </div>
    </div>
</div>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function searchBranches() {
    const city = document.getElementById('searchCity').value.trim();
    
    if (!city) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Masukkan nama kota terlebih dahulu',
            confirmButtonColor: '#e60012',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    const branchList = document.getElementById('branchList');
    branchList.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-danger" role="status" style="width: 50px; height: 50px;"></div>
            <p class="mt-3 text-muted">Mencari drop point di kota ${escapeHtml(city)}...</p>
        </div>
    `;
    
    $.ajax({
        url: '/get-branches-by-city-name',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            city_name: city
        },
        success: function(branches) {
            if (branches && branches.length > 0) {
                let html = '<div class="row g-4">';
                branches.forEach((branch, index) => {
                    const delay = index * 0.05;
                    html += `
                        <div class="col-md-6 col-xl-4 animate__animated animate__fadeInUp" style="animation-delay: ${delay}s;">
                            <div class="branch-card">
                                <div class="d-flex gap-3">
                                    <div class="branch-icon">
                                        <i class="fas fa-store"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">${escapeHtml(branch.name)}</h6>
                                        <p class="small text-muted mb-1">
                                            <i class="fas fa-map-pin me-1"></i> ${escapeHtml(branch.address)}
                                        </p>
                                        <p class="small text-muted mb-2">
                                            <i class="fas fa-city me-1"></i> ${escapeHtml(branch.city)}
                                        </p>
                                        <div class="mt-2">
                                            <span class="badge bg-light text-dark">
                                                <i class="fas fa-check-circle text-success me-1"></i> Buka
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                branchList.innerHTML = html;
                
                // Haptic feedback
                if (navigator.vibrate) navigator.vibrate(50);
            } else {
                branchList.innerHTML = `
                    <div class="empty-state animate__animated animate__fadeIn">
                        <i class="fas fa-store-slash"></i>
                        <h5 class="fw-bold mt-3">Tidak Ditemukan</h5>
                        <p class="text-muted">Tidak ada drop point di kota "${escapeHtml(city)}"</p>
                        <button class="btn btn-outline-danger rounded-pill mt-2" onclick="searchBranches()">
                            <i class="fas fa-search me-2"></i> Coba Lagi
                        </button>
                    </div>
                `;
            }
        },
        error: function() {
            branchList.innerHTML = `
                <div class="empty-state animate__animated animate__fadeIn">
                    <i class="fas fa-exclamation-triangle" style="color: #e60012;"></i>
                    <h5 class="fw-bold mt-3">Terjadi Kesalahan</h5>
                    <p class="text-muted">Gagal memuat data. Silakan coba lagi.</p>
                    <button class="btn btn-danger rounded-pill mt-2" onclick="searchBranches()">
                        <i class="fas fa-sync me-2"></i> Coba Lagi
                    </button>
                </div>
            `;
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

// Enter key support
document.getElementById('searchCity')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchBranches();
    }
});
</script>
@endsection