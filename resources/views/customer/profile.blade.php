@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
        padding: 40px 0;
        margin-top: -26px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }
    
    .btn-back-custom {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        border: none;
        color: #e60012;
        border-radius: 40px;
        padding: 10px 24px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .btn-back-custom:hover {
        transform: translateX(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }
    
    .profile-avatar {
        width: 120px;
        height: 120px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .profile-avatar:hover {
        transform: scale(1.05);
    }
    
    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-avatar i {
        font-size: 15px;
        color: #e60012;
    }
    
    .avatar-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0,0,0,0.7);
        color: white;
        text-align: center;
        padding: 8px;
        font-size: 11px;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }
    
    .profile-avatar:hover .avatar-overlay {
        transform: translateY(0);
    }
    
    .profile-name {
        font-size: 28px;
        font-weight: 800;
        color: white;
        margin-bottom: 5px;
    }
    
    .profile-email, .profile-phone {
        color: rgba(255,255,255,0.9);
        margin-bottom: 5px;
    }
    
    .menu-sidebar {
        background: white;
        border-radius: 20px;
        padding: 10px 0;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .menu-sidebar-item {
        padding: 12px 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .menu-sidebar-item:hover {
        background: #fff5f5;
        padding-left: 25px;
    }
    
    .menu-sidebar-item.active {
        background: #fff5f5;
        border-left-color: #e60012;
        color: #e60012;
    }
    
    .menu-sidebar-item i {
        width: 22px;
        color: #9ca3af;
    }
    
    .menu-sidebar-item.active i {
        color: #e60012;
    }
    
    .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        margin-bottom: 24px;
        overflow: hidden;
    }
    
    .card-header {
        background: white;
        border-bottom: 1px solid #f0f0f0;
        padding: 18px 24px;
        font-weight: 700;
    }
    
    .card-header i {
        color: #e60012;
        margin-right: 10px;
    }
    
    .card-body {
        padding: 24px;
    }
    
    .form-label {
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 8px;
        color: #4a5568;
    }
    
    .form-control {
        border-radius: 12px;
        padding: 12px 16px;
        border: 1.5px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #e60012;
        box-shadow: 0 0 0 3px rgba(230,0,18,0.1);
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(230,0,18,0.3);
    }
    
    .info-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .info-label {
        width: 140px;
        font-weight: 600;
        color: #4a5568;
    }
    
    .info-value {
        flex: 1;
        color: #2d3748;
    }
    
    .stat-card {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        background: white;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .stat-icon {
        width: 55px;
        height: 55px;
        background: #ffe5e5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
    }
    
    .stat-icon i {
        font-size: 24px;
        color: #e60012;
    }
    
    .address-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }
    
    .address-card:hover {
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transform: translateX(5px);
    }
    
    @media (max-width: 768px) {
        .profile-header {
            text-align: center;
            padding: 30px 0;
            margin-top: -65px;
        }
        .profile-name {
            font-size: 22px;
        }
        .menu-sidebar {
            margin-bottom: 20px;
        }
        .info-row {
            flex-direction: column;
        }
        .info-label {
            width: 100%;
            margin-bottom: 5px;
        }
    }
</style>

<!-- Profile Header -->
<div class="profile-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <a href="{{ route('customer.dashboard') }}" class="btn-back-custom">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <!-- Form Ganti Foto Terpisah -->
                <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data" id="photoForm" style="display: none;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="update_photo_only" value="1">
                    <input type="file" id="photoInput" name="photo" accept="image/*">
                </form>
                
                <div class="profile-avatar" onclick="document.getElementById('photoInput').click()">
                    @if($customer->photo && file_exists(storage_path('app/public/' . $customer->photo)))
                        <img src="{{ asset('storage/' . $customer->photo) }}" alt="Profile Photo">
                    @else
                        <i class="fas fa-user-circle"></i>
                    @endif
                    <div class="avatar-overlay">
                        <i class="fas fa-camera"></i> Ganti Foto
                    </div>
                </div>
            </div>
            <div class="col-md-8 text-center text-md-start">
                <h1 class="profile-name">{{ $customer->name }}</h1>
                <p class="profile-email">
                    <i class="fas fa-envelope me-2"></i> {{ $customer->email }}
                </p>
                <p class="profile-phone">
                    <i class="fas fa-phone-alt me-2"></i> {{ $customer->phone ?? 'Belum diisi' }}
                </p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="menu-sidebar">
                <div class="menu-sidebar-item active" data-tab="general">
                    <i class="fas fa-user-circle"></i> Umum
                </div>
                <div class="menu-sidebar-item" data-tab="additional">
                    <i class="fas fa-id-card"></i> Profil Tambahan
                </div>
                <div class="menu-sidebar-item" data-tab="address">
                    <i class="fas fa-map-marker-alt"></i> Alamat
                </div>
                <div class="menu-sidebar-item" data-tab="security">
                    <i class="fas fa-lock"></i> Keamanan
                </div>
                <div class="menu-sidebar-item" data-tab="stats">
                    <i class="fas fa-chart-line"></i> Statistik
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-md-9">
            <!-- Tab: Umum -->
            <div id="tab-general" class="profile-tab">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user-edit"></i> Informasi Umum
                    </div>
                    <div class="card-body">
                        <form action="{{ route('customer.profile.update') }}" method="POST" id="profileForm">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="update_profile_only" value="1">
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="address" class="form-control" rows="3">{{ old('address', $customer->address) }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-custom" id="submitProfileBtn">
                                        <i class="fas fa-save me-2"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Tab: Profil Tambahan -->
            <div id="tab-additional" class="profile-tab" style="display: none;">
                <div class="card">
                    <div class="card-header"><i class="fas fa-id-card"></i> Informasi Tambahan</div>
                    <div class="card-body">
                        <div class="info-row"><div class="info-label">ID Customer</div><div class="info-value">#{{ str_pad($customer->id, 6, '0', STR_PAD_LEFT) }}</div></div>
                        <div class="info-row"><div class="info-label">Member Sejak</div><div class="info-value">{{ $customer->created_at->format('d F Y') }}</div></div>
                        <div class="info-row"><div class="info-label">Terakhir Update</div><div class="info-value">{{ $customer->updated_at->format('d F Y H:i') }}</div></div>
                        <div class="info-row"><div class="info-label">Status</div><div class="info-value"><span class="badge bg-success">Aktif</span></div></div>
                    </div>
                </div>
            </div>
            
            <!-- Tab: Alamat -->
            <div id="tab-address" class="profile-tab" style="display: none;">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-map-marker-alt"></i> Alamat Saya
                        <button type="button" class="btn btn-sm btn-danger float-end" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="addressList"><div class="text-center py-4"><div class="spinner-border text-danger"></div><p>Memuat alamat...</p></div></div>
                    </div>
                </div>
            </div>
            
            <!-- Tab: Keamanan -->
            <div id="tab-security" class="profile-tab" style="display: none;">
                <div class="card">
                    <div class="card-header"><i class="fas fa-lock"></i> Ubah Password</div>
                    <div class="card-body">
                        <form action="{{ route('customer.profile.password') }}" method="POST" id="passwordForm">
                            @csrf @method('PUT')
                            <div class="mb-3"><label class="form-label">Password Lama *</label><input type="password" name="current_password" class="form-control" required></div>
                            <div class="mb-3"><label class="form-label">Password Baru *</label><input type="password" name="new_password" class="form-control" required><small>Minimal 6 karakter</small></div>
                            <div class="mb-3"><label class="form-label">Konfirmasi Password Baru *</label><input type="password" name="new_password_confirmation" class="form-control" required></div>
                            <button type="submit" class="btn btn-primary-custom" id="submitPasswordBtn"><i class="fas fa-key me-2"></i> Ubah Password</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Tab: Statistik -->
            <div id="tab-stats" class="profile-tab" style="display: none;">
                <div class="card">
                    <div class="card-header"><i class="fas fa-chart-line"></i> Statistik Pengiriman</div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4 mb-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-box"></i></div><h3 class="fw-bold mb-0">{{ $totalShipments ?? 0 }}</h3><small>Total Kiriman</small></div></div>
                            <div class="col-4 mb-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-check-circle"></i></div><h3 class="fw-bold mb-0">{{ $completedShipments ?? 0 }}</h3><small>Selesai</small></div></div>
                            <div class="col-4 mb-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-truck"></i></div><h3 class="fw-bold mb-0">{{ $activeShipments ?? 0 }}</h3><small>Proses</small></div></div>
                        </div>
                        <div class="alert alert-info mt-3"><i class="fas fa-money-bill-wave me-2"></i><strong>Total Belanja:</strong> Rp {{ number_format($totalSpent ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Alamat -->
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Tambah Alamat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addAddressForm">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3"><label class="form-label">Nama Penerima *</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Nomor Telepon *</label><input type="text" name="phone" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Alamat *</label><textarea name="address" class="form-control" rows="2" required></textarea></div>
                    <div class="mb-3"><label class="form-label">Kota</label><input type="text" name="city" class="form-control"></div>
                    <input type="hidden" name="type" value="receiver">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" id="submitAddressBtn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Tab switching
    $('.menu-sidebar-item').on('click', function() {
        $('.menu-sidebar-item').removeClass('active');
        $(this).addClass('active');
        var tab = $(this).data('tab');
        $('.profile-tab').hide();
        $('#tab-' + tab).fadeIn(200);
    });
    
    loadAddresses();
    
    // Handle form submission with AJAX untuk notifikasi yang bagus
    $('#profileForm').on('submit', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Menyimpan...',
            text: 'Sedang memperbarui profil Anda',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Profil berhasil diperbarui',
                    confirmButtonColor: '#e60012',
                    timer: 2000,
                    showConfirmButton: true,
                    backdrop: true
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                let errorMsg = 'Terjadi kesalahan';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors)[0][0];
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMsg,
                    confirmButtonColor: '#e60012'
                });
            }
        });
    });
    
    // Handle photo upload
    $('#photoInput').on('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            Swal.fire({
                icon: 'error',
                title: 'Format Tidak Valid',
                text: 'Hanya file JPG, JPEG, PNG yang diperbolehkan',
                confirmButtonColor: '#e60012'
            });
            return;
        }
        
        // Validasi ukuran (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 2MB',
                confirmButtonColor: '#e60012'
            });
            return;
        }
        
        Swal.fire({
            title: 'Mengupload Foto...',
            text: 'Sedang mengganti foto profil',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');
        formData.append('update_photo_only', '1');
        formData.append('photo', file);
        
        $.ajax({
            url: '{{ route("customer.profile.update") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Foto profil berhasil diubah',
                    confirmButtonColor: '#e60012',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Gagal mengupload foto. Silakan coba lagi.',
                    confirmButtonColor: '#e60012'
                });
            }
        });
    });
    
    // Handle password change
    $('#passwordForm').on('submit', function(e) {
        e.preventDefault();
        
        const newPass = $('input[name="new_password"]').val();
        const confirmPass = $('input[name="new_password_confirmation"]').val();
        
        if (newPass !== confirmPass) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Konfirmasi password baru tidak sesuai',
                confirmButtonColor: '#e60012'
            });
            return;
        }
        
        if (newPass.length < 6) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Password baru minimal 6 karakter',
                confirmButtonColor: '#e60012'
            });
            return;
        }
        
        Swal.fire({
            title: 'Mengubah Password...',
            text: 'Sedang memperbarui password Anda',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Password berhasil diubah',
                    confirmButtonColor: '#e60012',
                    timer: 2000,
                    showConfirmButton: true
                }).then(() => {
                    $('#passwordForm')[0].reset();
                });
            },
            error: function(xhr) {
                let errorMsg = 'Gagal mengubah password';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMsg,
                    confirmButtonColor: '#e60012'
                });
            }
        });
    });
});

function loadAddresses() {
    $.ajax({
        url: '/customer/address-book',
        method: 'GET',
        success: function(addresses) {
            let html = '';
            if (!addresses || addresses.length === 0) {
                html = '<div class="text-center py-4 text-muted"><i class="fas fa-inbox fa-3x mb-3 d-block"></i>Belum ada alamat</div>';
            } else {
                addresses.forEach(addr => {
                    html += `<div class="address-card"><div class="d-flex justify-content-between"><div><h6 class="fw-bold mb-1">${escapeHtml(addr.name)}</h6><p class="mb-1 small"><i class="fas fa-phone-alt me-1"></i> ${escapeHtml(addr.phone)}</p><p class="mb-0 small"><i class="fas fa-map-pin me-1"></i> ${escapeHtml(addr.address)}, ${escapeHtml(addr.city)}</p></div><span class="badge bg-secondary">${addr.type === 'sender' ? 'Pengirim' : 'Penerima'}</span></div></div>`;
                });
            }
            $('#addressList').html(html);
        },
        error: function() {
            $('#addressList').html('<div class="text-center py-4 text-danger">Gagal memuat alamat</div>');
        }
    });
}

$('#addAddressForm').on('submit', function(e) {
    e.preventDefault();
    
    Swal.fire({
        title: 'Menyimpan Alamat...',
        text: 'Sedang menambahkan alamat baru',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '/customer/address-book',
        method: 'POST',
        data: $(this).serialize(),
        success: function(response) {
            if (response.success) {
                $('#addAddressModal').modal('hide');
                $('#addAddressForm')[0].reset();
                loadAddresses();
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Alamat berhasil ditambahkan',
                    confirmButtonColor: '#e60012',
                    timer: 1500,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: response.message || 'Gagal menambahkan alamat',
                    confirmButtonColor: '#e60012'
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan. Silakan coba lagi.',
                confirmButtonColor: '#e60012'
            });
        }
    });
});

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, m => m === '&' ? '&amp;' : (m === '<' ? '&lt;' : '&gt;'));
}
</script>
@endsection