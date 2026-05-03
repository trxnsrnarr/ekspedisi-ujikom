@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<!-- Hero Section Contact -->
<section class="contact-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="contact-hero-content">
                    <div class="badge-contact mb-3 animate__animated animate__fadeInUp">
                        <i class="fas fa-headset me-2"></i> Hubungi Kami
                    </div>
                    <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInLeft">
                        Kami Siap Membantu Anda
                    </h1>
                    <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
                        Ada pertanyaan? Tim customer service kami siap membantu 24/7
                    </p>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="contact-hero-image animate__animated animate__zoomIn">
                    <div class="hero-icon-wrapper">
                        <i class="fas fa-headset fa-6x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container py-5">
    <div class="row g-5">
        <!-- Contact Info Cards -->
        <div class="col-lg-5">
            <div class="contact-info-wrapper">
                <div class="section-badge mb-3">
                    <span class="badge-red">Kontak Kami</span>
                </div>
                <h2 class="fw-bold mb-4">Informasi Kontak</h2>
                <p class="text-muted mb-4">Hubungi kami melalui berbagai channel berikut</p>
                
                <div class="contact-info-cards">
                    <!-- Alamat Card -->
                    <div class="contact-card animate__animated animate__fadeInUp">
                        <div class="contact-card-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-card-content">
                            <h6 class="fw-bold mb-1">Alamat Kantor</h6>
                            <p class="mb-0 text-muted">{{ $contact->address ?? 'Jl. Raya Tajem No. 234, Yogyakarta' }}</p>
                        </div>
                    </div>
                    
                    <!-- Telepon Card -->
                    <div class="contact-card animate__animated animate__fadeInUp animate__delay-1s">
                        <div class="contact-card-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-card-content">
                            <h6 class="fw-bold mb-1">Telepon</h6>
                            <p class="mb-0 text-muted">{{ $contact->phone ?? '+62 812 3456 7890' }}</p>
                        </div>
                    </div>
                    
                    <!-- WhatsApp Card -->
                    <div class="contact-card animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="contact-card-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="contact-card-content">
                            <h6 class="fw-bold mb-1">WhatsApp</h6>
                            <p class="mb-0 text-muted">{{ $contact->whatsapp ?? '6281234567890' }}</p>
                            <a href="https://wa.me/{{ $contact->whatsapp ?? '6281234567890' }}" target="_blank" class="btn-wa-chat">
                                Chat Now <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Email Card -->
                    <div class="contact-card animate__animated animate__fadeInUp animate__delay-3s">
                        <div class="contact-card-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-card-content">
                            <h6 class="fw-bold mb-1">Email</h6>
                            <p class="mb-0 text-muted">{{ $contact->email ?? 'info@ekspedisionline.com' }}</p>
                            <a href="mailto:{{ $contact->email ?? 'info@ekspedisionline.com' }}" class="btn-email-send">
                                Send Email <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="social-section mt-4">
                    <h6 class="fw-bold mb-3">Ikuti Kami</h6>
                    <div class="d-flex gap-3">
                        @if($contact->facebook)
                        <a href="{{ $contact->facebook }}" target="_blank" class="social-circle facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        @endif
                        @if($contact->instagram)
                        <a href="{{ $contact->instagram }}" target="_blank" class="social-circle instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        @endif
                        @if($contact->twitter)
                        <a href="{{ $contact->twitter }}" target="_blank" class="social-circle twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        @endif
                        @if($contact->youtube)
                        <a href="{{ $contact->youtube }}" target="_blank" class="social-circle youtube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="contact-form-wrapper animate__animated animate__fadeInRight">
                <div class="section-badge mb-3">
                    <span class="badge-red">Kirim Pesan</span>
                </div>
                <h2 class="fw-bold mb-2">Ada yang bisa kami bantu?</h2>
                <p class="text-muted mb-4">Isi form berikut, tim kami akan segera merespon</p>
                
                <form action="{{ route('customer.contact.store') }}" method="POST" class="contact-form" id="contactForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $customer->name ?? '') }}" placeholder="Nama Lengkap" required>
                                <label for="name"><i class="fas fa-user me-2"></i>Nama Lengkap</label>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $customer->email ?? '') }}" placeholder="Email" required>
                                <label for="email"><i class="fas fa-envelope me-2"></i>Email</label>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $customer->phone ?? '') }}" placeholder="No. Telepon">
                                <label for="phone"><i class="fas fa-phone me-2"></i>No. Telepon</label>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" 
                                       value="{{ old('subject') }}" placeholder="Subjek" required>
                                <label for="subject"><i class="fas fa-tag me-2"></i>Subjek</label>
                                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea name="message" id="message" rows="5" class="form-control @error('message') is-invalid @enderror" 
                                          placeholder="Pesan Anda" required style="height: 150px">{{ old('message') }}</textarea>
                                <label for="message"><i class="fas fa-comment me-2"></i>Pesan Anda</label>
                                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-submit" id="submitContactBtn">
                                <span><i class="fas fa-paper-plane me-2"></i> Kirim Pesan</span>
                                <i class="fas fa-spinner fa-spin ms-2 d-none"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Map -->
            @if($contact && $contact->map_embed)
            <div class="map-wrapper mt-4 animate__animated animate__fadeInUp">
                <div class="map-container">
                    <iframe src="{{ $contact->map_embed }}" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
/* ============================================
   CONTACT HERO SECTION
   ============================================ */
.contact-hero {
    background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
    padding: 60px 0;
    margin-top: -36px;
    position: relative;
    overflow: hidden;
}

.contact-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}

.contact-hero::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.03);
    border-radius: 50%;
}

.badge-contact {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 6px 18px;
    border-radius: 30px;
    font-size: 14px;
    color: white;
}

.contact-hero-content h1 {
    color: white;
}

.contact-hero-content p {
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
   CONTACT INFO CARDS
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

.contact-card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    display: flex;
    gap: 18px;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-bottom: 15px;
    border: 1px solid rgba(230,0,18,0.08);
}

.contact-card:hover {
    transform: translateX(10px);
    box-shadow: 0 10px 30px rgba(230,0,18,0.12);
    border-color: #e60012;
}

.contact-card-icon {
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.contact-card:hover .contact-card-icon {
    background: #e60012;
    transform: scale(1.05);
}

.contact-card-icon i {
    font-size: 24px;
    color: #e60012;
    transition: all 0.3s ease;
}

.contact-card:hover .contact-card-icon i {
    color: white;
}

.contact-card-content {
    flex: 1;
}

.contact-card-content h6 {
    margin-bottom: 5px;
}

.btn-wa-chat, .btn-email-send {
    display: inline-block;
    font-size: 12px;
    color: #e60012;
    text-decoration: none;
    margin-top: 5px;
    transition: all 0.3s ease;
}

.btn-wa-chat:hover, .btn-email-send:hover {
    color: #b8000e;
    transform: translateX(5px);
}

/* ============================================
   SOCIAL MEDIA BUTTONS
   ============================================ */
.social-circle {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-decoration: none;
    font-size: 20px;
}

.social-circle.facebook {
    background: #1877f2;
    color: white;
}

.social-circle.instagram {
    background: linear-gradient(45deg, #f09433, #d62976);
    color: white;
}

.social-circle.twitter {
    background: #1da1f2;
    color: white;
}

.social-circle.youtube {
    background: #ff0000;
    color: white;
}

.social-circle:hover {
    transform: translateY(-5px) scale(1.1);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

/* ============================================
   CONTACT FORM
   ============================================ */
.contact-form-wrapper {
    background: white;
    border-radius: 24px;
    padding: 35px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

.form-floating {
    margin-bottom: 0;
}

.form-floating > .form-control {
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 1rem 0.75rem;
    transition: all 0.3s ease;
}

.form-floating > .form-control:focus {
    border-color: #e60012;
    box-shadow: 0 0 0 3px rgba(230,0,18,0.1);
}

.form-floating > label {
    padding: 1rem 0.75rem;
    color: #666;
}

.btn-submit {
    background: #e60012;
    color: white;
    border: none;
    border-radius: 12px;
    padding: 14px 32px;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-submit:hover {
    background: #b8000e;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(230,0,18,0.3);
}

/* ============================================
   MAP WRAPPER
   ============================================ */
.map-wrapper {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.map-container {
    border-radius: 20px;
    overflow: hidden;
}

.map-container iframe {
    transition: all 0.3s ease;
}

.map-wrapper:hover iframe {
    transform: scale(1.01);
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 768px) {
    .contact-hero {
        padding: 40px 0;
        text-align: center;
        margin-top: -65px;
    }
    
    .hero-icon-wrapper {
        width: 180px;
        height: 180px;
        margin-top: 30px;
    }
    
    .hero-icon-wrapper i {
        font-size: 70px;
    }
    
    .contact-card {
        flex-direction: column;
        text-align: center;
    }
    
    .contact-card-icon {
        margin: 0 auto;
    }
    
    .contact-form-wrapper {
        padding: 25px;
        margin-top: 20px;
    }
    
    .btn-submit {
        width: 100%;
    }
    
    .social-circle {
        width: 40px;
        height: 40px;
        font-size: 18px;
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

<!-- SweetAlert2 CSS & JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // NOTIFIKASI DARI SESSION (Flash Message)
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#e60012',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: true,
            backdrop: true,
            didOpen: () => {
                Swal.showLoading();
                setTimeout(() => {
                    Swal.close();
                }, 3000);
            }
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: '{{ implode('<br>', $errors->all()) }}',
            confirmButtonColor: '#e60012',
            confirmButtonText: 'OK'
        });
    @endif
});

// Animasi loading pada tombol submit
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    const btn = document.getElementById('submitContactBtn');
    const span = btn.querySelector('span');
    const spinner = btn.querySelector('.fa-spinner');
    
    if (span) span.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Mengirim...';
    if (spinner) spinner.classList.remove('d-none');
    btn.disabled = true;
    
    // Reset setelah submit (akan di-reload atau redirect)
    setTimeout(() => {
        btn.disabled = false;
        if (span) span.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Kirim Pesan';
        if (spinner) spinner.classList.add('d-none');
    }, 3000);
});
</script>

@endsection