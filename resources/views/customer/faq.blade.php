@extends('layouts.app')

@section('title', 'Pusat Bantuan')

@section('content')
<style>
    /* Hero Section */
    .faq-hero {
        background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
        padding: 60px 0;
        margin-top: -36px;
        position: relative;
        overflow: hidden;
    }
    
    .faq-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    
    .faq-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    
    .badge-faq {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 14px;
        color: white;
        margin-bottom: 20px;
    }
    
    .faq-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        color: white;
    }
    
    .faq-hero p {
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
    
    /* Search Box */
    .search-faq {
        background: white;
        border-radius: 60px;
        padding: 5px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .search-faq:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(230,0,18,0.12);
    }
    
    .search-faq input {
        border: none;
        padding: 16px 25px;
        border-radius: 60px;
        font-size: 1rem;
    }
    
    .search-faq input:focus {
        outline: none;
        box-shadow: none;
    }
    
    .search-faq button {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border: none;
        border-radius: 60px;
        padding: 12px 32px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .search-faq button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }
    
    .search-faq button:hover::before {
        left: 100%;
    }
    
    .search-faq button:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(230,0,18,0.3);
    }
    
    /* Category Tabs */
    .category-wrapper {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
    }
    
    .category-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: white;
        border-radius: 40px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        color: #4a5568;
        border: 1.5px solid #e2e8f0;
    }
    
    .category-tab i {
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .category-tab:hover {
        border-color: #e60012;
        color: #e60012;
        transform: translateY(-2px);
    }
    
    .category-tab.active {
        background: #e60012;
        color: white;
        border-color: #e60012;
        box-shadow: 0 5px 15px rgba(230,0,18,0.2);
    }
    
    /* FAQ Accordion */
    .faq-item {
        background: white;
        border-radius: 16px;
        margin-bottom: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        animation: fadeInUp 0.5s ease-out;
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
    
    .faq-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(230,0,18,0.1);
    }
    
    .faq-question {
        padding: 20px 24px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        color: #1a202c;
        transition: all 0.3s ease;
    }
    
    .faq-question:hover {
        background: #fff5f5;
    }
    
    .faq-question span i {
        color: #e60012;
        margin-right: 12px;
    }
    
    .faq-question i:last-child {
        color: #e60012;
        transition: transform 0.3s ease;
    }
    
    .faq-answer {
        padding: 0 24px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.4s ease;
        background: linear-gradient(135deg, #fafbfc 0%, #ffffff 100%);
        border-top: 0px solid #edf2f7;
        color: #4a5568;
        line-height: 1.6;
    }
    
    .faq-answer p {
        margin-bottom: 10px;
    }
    
    .faq-answer ul, .faq-answer ol {
        padding-left: 20px;
        margin-bottom: 10px;
    }
    
    .faq-item.active .faq-answer {
        padding: 20px 24px;
        max-height: 500px;
        border-top: 1px solid #edf2f7;
    }
    
    .faq-item.active .faq-question i:last-child {
        transform: rotate(180deg);
    }
    
    /* Contact Cards */
    .contact-card {
        background: white;
        border-radius: 20px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        height: 100%;
        cursor: pointer;
        animation: fadeInUp 0.5s ease-out;
    }
    
    .contact-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(230,0,18,0.15);
        border-bottom: 3px solid #e60012;
    }
    
    .contact-icon {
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
    
    .contact-card:hover .contact-icon {
        background: #e60012;
        transform: scale(1.1);
    }
    
    .contact-icon i {
        font-size: 30px;
        color: #e60012;
        transition: all 0.3s ease;
    }
    
    .contact-card:hover .contact-icon i {
        color: white;
    }
    
    .contact-card h6 {
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    /* Empty State */
    .empty-faq {
        background: white;
        border-radius: 24px;
        padding: 50px;
        text-align: center;
        animation: fadeInUp 0.5s ease-out;
    }
    
    .empty-faq i {
        font-size: 70px;
        color: #cbd5e1;
        margin-bottom: 20px;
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
        .faq-hero {
            text-align: center;
            padding: 40px 0;
            margin-top: -65px;
        }
        
        .faq-hero h1 {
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
        
        .search-faq {
            flex-direction: column;
            padding: 15px;
            border-radius: 30px;
        }
        
        .search-faq input {
            margin-bottom: 10px;
            text-align: center;
        }
        
        .search-faq button {
            width: 100%;
        }
        
        .category-tab {
            padding: 6px 16px;
            font-size: 12px;
        }
        
        .faq-question {
            padding: 15px 18px;
            font-size: 14px;
        }
        
        .faq-answer {
            font-size: 13px;
        }
        
        .btn-back-custom {
            margin-left: 0;
        }
    }
    
    @media (max-width: 480px) {
        .category-tab {
            padding: 5px 12px;
            font-size: 11px;
        }
        
        .contact-card {
            padding: 20px 15px;
        }
        
        .contact-icon {
            width: 55px;
            height: 55px;
        }
        
        .contact-icon i {
            font-size: 24px;
        }
    }
</style>

<!-- Hero Section -->
<section class="faq-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="badge-faq animate__animated animate__fadeInUp">
                    <i class="fas fa-question-circle me-2"></i> Pusat Bantuan
                </div>
                <h1 class="animate__animated animate__fadeInLeft animate__slow">
                    Ada yang bisa kami bantu?
                </h1>
                <p class="animate__animated animate__fadeInLeft animate__delay-1s">
                    Temukan jawaban atas pertanyaan Anda seputar pengiriman, pembayaran, tracking, dan akun.
                </p>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-icon-wrapper animate__animated animate__zoomIn animate__slow">
                    <i class="fas fa-headset"></i>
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

    <!-- Search Box -->
    <div class="row justify-content-center mt-3">
        <div class="col-md-8">
            <div class="search-faq d-flex animate__animated animate__fadeInUp">
                <input type="text" id="searchFaq" class="form-control flex-grow-1" 
                       placeholder="Cari pertanyaan... (contoh: cara kirim, tracking, pembayaran)"
                       onkeypress="if(event.key === 'Enter') searchFaq()">
                <button onclick="searchFaq()">
                    <i class="fas fa-search me-2"></i> Cari Jawaban
                </button>
            </div>
        </div>
    </div>

    <!-- Category Tabs -->
    <div class="row justify-content-center mt-4">
        <div class="col-md-10">
            <div class="category-wrapper animate__animated animate__fadeInUp animate__delay-1s">
                <div class="category-tab active" data-category="all">
                    <i class="fas fa-th-large"></i> Semua
                </div>
                <div class="category-tab" data-category="pengiriman">
                    <i class="fas fa-truck"></i> Pengiriman
                </div>
                <div class="category-tab" data-category="pembayaran">
                    <i class="fas fa-money-bill-wave"></i> Pembayaran
                </div>
                <div class="category-tab" data-category="tracking">
                    <i class="fas fa-map-marker-alt"></i> Tracking
                </div>
                <div class="category-tab" data-category="akun">
                    <i class="fas fa-user"></i> Akun & Profil
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ List -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div id="faqList">
                @forelse($faqs as $faq)
                <div class="faq-item animate__animated animate__fadeInUp" data-category="{{ $faq->category }}" data-question="{{ strtolower($faq->question) }}" data-answer="{{ strtolower(strip_tags($faq->answer)) }}">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>
                            <i class="fas fa-question-circle text-danger"></i> 
                            {{ $faq->question }}
                        </span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        {!! $faq->answer !!}
                    </div>
                </div>
                @empty
                <div class="empty-faq">
                    <i class="fas fa-inbox"></i>
                    <h5 class="fw-bold mt-3">Belum Ada FAQ</h5>
                    <p class="text-muted">Silakan hubungi customer service kami untuk pertanyaan lebih lanjut</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Kontak Kami Section -->
    <div class="row mt-5 pt-4">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold section-title">💬 Masih Punya Pertanyaan?</h2>
            <p class="text-muted">Tim support kami siap membantu Anda 24/7</p>
        </div>
        <div class="col-md-4 mb-3">
            <div class="contact-card animate__animated animate__fadeInUp" onclick="window.location.href='tel:{{ $contact->phone ?? '02112345678' }}'">
                <div class="contact-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h6 class="fw-bold">Telepon</h6>
                <p class="mb-0 text-primary">{{ $contact->phone ?? '(021) 1234 5678' }}</p>
                <small class="text-muted">Senin-Minggu, 24 Jam</small>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="contact-card animate__animated animate__fadeInUp animate__delay-1s" onclick="window.location.href='https://wa.me/{{ $contact->whatsapp ?? '6281234567890' }}'">
                <div class="contact-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h6 class="fw-bold">WhatsApp</h6>
                <p class="mb-0 text-primary">{{ $contact->whatsapp ?? '0812 3456 7890' }}</p>
                <small class="text-muted">Fast Response</small>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="contact-card animate__animated animate__fadeInUp animate__delay-2s" onclick="window.location.href='mailto:{{ $contact->email ?? 'cs@ekspedisionline.com' }}'">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h6 class="fw-bold">Email</h6>
                <p class="mb-0 text-primary">{{ $contact->email ?? 'cs@ekspedisionline.com' }}</p>
                <small class="text-muted">Balas dalam 1x24 jam</small>
            </div>
        </div>
    </div>
</div>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Toggle FAQ
function toggleFaq(element) {
    const faqItem = element.closest('.faq-item');
    faqItem.classList.toggle('active');
}

// Search FAQ
function searchFaq() {
    const keyword = document.getElementById('searchFaq').value.toLowerCase().trim();
    const faqItems = document.querySelectorAll('.faq-item');
    let found = false;
    
    if (!keyword) {
        // Reset semua tampilan
        faqItems.forEach(item => {
            item.style.display = 'block';
        });
        document.querySelectorAll('.category-tab').forEach(tab => {
            if (tab.dataset.category === 'all') {
                tab.classList.add('active');
            } else {
                tab.classList.remove('active');
            }
        });
        return;
    }
    
    faqItems.forEach(item => {
        const question = item.dataset.question || '';
        const answer = item.dataset.answer || '';
        
        if (question.includes(keyword) || answer.includes(keyword)) {
            item.style.display = 'block';
            found = true;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Reset category active
    document.querySelectorAll('.category-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelector('.category-tab[data-category="all"]').classList.add('active');
    
    if (!found) {
        Swal.fire({
            icon: 'info',
            title: 'Tidak Ditemukan',
            text: 'Pertanyaan tidak ditemukan. Coba dengan kata kunci lain.',
            confirmButtonColor: '#e60012',
            confirmButtonText: 'OK'
        });
    }
}

// Category filter
document.querySelectorAll('.category-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        const category = this.dataset.category;
        const faqItems = document.querySelectorAll('.faq-item');
        let visibleCount = 0;
        
        // Kosongkan search box
        document.getElementById('searchFaq').value = '';
        
        faqItems.forEach(item => {
            if (category === 'all' || item.dataset.category === category) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        // Haptic feedback
        if (navigator.vibrate) navigator.vibrate(50);
    });
});

// Buka FAQ pertama secara otomatis (opsional)
document.addEventListener('DOMContentLoaded', function() {
    const firstFaq = document.querySelector('.faq-item');
    if (firstFaq && !firstFaq.classList.contains('active')) {
        // Jangan auto open, biarkan user yang klik
    }
    
    // Tambahkan scroll behavior untuk hash link
    if (window.location.hash) {
        const targetId = window.location.hash.substring(1);
        const targetElement = document.getElementById(targetId);
        if (targetElement) {
            setTimeout(() => {
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                targetElement.classList.add('active');
            }, 500);
        }
    }
});
</script>
@endsection