@extends('admin.layouts.app')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-avatar-lg {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e60012;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    .avatar-upload-wrapper {
        position: relative;
        display: inline-block;
    }
    .avatar-upload-btn {
        position: absolute;
        bottom: 8px;
        right: 8px;
        background: #e60012;
        border: 2px solid white;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
        transition: all 0.3s;
    }
    .avatar-upload-btn:hover {
        background: #cc0010;
        transform: scale(1.05);
    }
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s;
        border-left: 4px solid #e60012;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .stat-number {
        font-size: 32px;
        font-weight: 800;
        color: #e60012;
    }
    .stat-label {
        font-size: 13px;
        color: #64748b;
        margin-top: 5px;
    }
    .info-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .info-card .card-header {
        background: #f8f9fa;
        border-bottom: 2px solid #e60012;
        padding: 15px 20px;
        font-weight: 600;
        border-radius: 16px 16px 0 0;
    }
    .form-control:focus {
        border-color: #e60012;
        box-shadow: 0 0 0 0.2rem rgba(230,0,18,0.25);
    }
    .btn-save {
        background: #e60012;
        color: white;
        border: none;
        padding: 10px 30px;
        border-radius: 40px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-save:hover {
        background: #cc0010;
        transform: translateY(-2px);
        color: white;
    }
    .password-strength {
        height: 4px;
        border-radius: 4px;
        margin-top: 8px;
        transition: all 0.3s;
    }
    .strength-weak { background: #dc2626; width: 25%; }
    .strength-medium { background: #f59e0b; width: 50%; }
    .strength-strong { background: #10b981; width: 75%; }
    .strength-very-strong { background: #059669; width: 100%; }
    .role-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }
    .role-courier { background: #dbeafe; color: #1e40af; }
    .role-admin { background: #fee2e2; color: #991b1b; }
    .role-manager { background: #fef3c7; color: #92400e; }
    .role-cashier { background: #d1fae5; color: #065f46; }
    
    /* Timeline untuk riwayat (khusus courier) */
    .timeline-profile {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item-profile {
        position: relative;
        padding-bottom: 20px;
        border-left: 2px solid #e2e8f0;
        margin-left: 15px;
    }
    .timeline-item-profile:last-child {
        border-left: none;
        padding-bottom: 0;
    }
    .timeline-icon-profile {
        position: absolute;
        left: -26px;
        background: white;
        padding: 3px;
        border-radius: 50%;
    }
    .timeline-content-profile {
        padding-left: 20px;
    }
</style>

<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <!-- Left Column - Avatar & Info (SAMA UNTUK SEMUA ROLE) -->
        <div class="col-lg-4">
            <div class="info-card mb-4 text-center p-4">
                <div class="avatar-upload-wrapper mb-3">
                    @php 
                        $avatar = $user->photo ?? null;
                        $avatarUrl = $avatar && file_exists(storage_path('app/public/' . $avatar)) 
                            ? asset('storage/' . $avatar) 
                            : 'https://ui-avatars.com/api/?background=e60012&color=fff&name=' . urlencode($user->name) . '&size=130';
                    @endphp
                    <img src="{{ $avatarUrl }}" class="profile-avatar-lg" id="profileAvatar" alt="Profile">
                    <label class="avatar-upload-btn" onclick="$('#photoInput').click()">
                        <i class="fas fa-camera fa-sm"></i>
                    </label>
                    <form id="photoForm" action="{{ route('admin.profile.update-photo') }}" method="POST" enctype="multipart/form-data" style="display: none;">
                        @csrf
                        <input type="file" name="photo" id="photoInput" accept="image/*" onchange="uploadPhoto()">
                    </form>
                </div>
                <h4 class="mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-2">
                    <i class="fas fa-envelope me-1"></i> {{ $user->email }}
                </p>
                <span class="role-badge role-{{ $user->role }} mb-3 d-inline-block">
                    <i class="fas {{ $user->role == 'courier' ? 'fa-truck' : ($user->role == 'admin' ? 'fa-shield-alt' : ($user->role == 'manager' ? 'fa-chart-line' : 'fa-cash-register')) }} me-1"></i>
                    {{ ucfirst($user->role) }}
                </span>
                
                @if($user->branch_id)
                <div class="mt-3 p-3 bg-light rounded-3">
                    <small class="text-muted d-block">Cabang</small>
                    <strong><i class="fas fa-store me-1"></i> {{ $user->branch->name ?? 'Tidak ada cabang' }}</strong>
                </div>
                @endif
                
                <div class="mt-3 p-3 bg-light rounded-3">
                    <small class="text-muted d-block">Bergabung Sejak</small>
                    <strong><i class="fas fa-calendar-alt me-1"></i> {{ $user->created_at->format('d F Y') }}</strong>
                </div>
            </div>
        </div>
        
        <!-- Right Column - BEDA BERDASARKAN ROLE -->
        <div class="col-lg-8">
            
            <!-- ==================== COURIER SECTION ==================== -->
            @if($role == 'courier')
            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['pending_pickups'] ?? 0 }}</div>
                        <div class="stat-label">Penjemputan (Proses)</div>
                        <small class="text-muted">Belum 3x scan</small>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['pending_deliveries'] ?? 0 }}</div>
                        <div class="stat-label">Pengiriman (Proses)</div>
                        <small class="text-muted">Dalam perjalanan</small>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['completed_pickups'] ?? 0 }}</div>
                        <div class="stat-label">Riwayat Penjemputan</div>
                        <small class="text-muted">Sudah selesai</small>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['completed_deliveries'] ?? 0 }}</div>
                        <div class="stat-label">Riwayat Pengiriman</div>
                        <small class="text-muted">Sudah sampai</small>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- ==================== ADMIN SECTION ==================== -->
            @if($role == 'admin')
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total_users'] ?? 0 }}</div>
                        <div class="stat-label">Total Users</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total_shipments'] ?? 0 }}</div>
                        <div class="stat-label">Total Pengiriman</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}</div>
                        <div class="stat-label">Total Pendapatan</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total_customers'] ?? 0 }}</div>
                        <div class="stat-label">Total Customer</div>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- ==================== MANAGER SECTION ==================== -->
            @if($role == 'manager')
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['branch_shipments'] ?? 0 }}</div>
                        <div class="stat-label">Pengiriman Cabang</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">Rp {{ number_format($stats['branch_revenue'] ?? 0, 0, ',', '.') }}</div>
                        <div class="stat-label">Pendapatan Cabang</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['active_shipments'] ?? 0 }}</div>
                        <div class="stat-label">Pengiriman Aktif</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total_couriers'] ?? 0 }}</div>
                        <div class="stat-label">Kurir Cabang</div>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- ==================== CASHIER SECTION ==================== -->
            @if($role == 'cashier')
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['pending_payments'] ?? 0 }}</div>
                        <div class="stat-label">Menunggu Bayar</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['today_payments'] ?? 0 }}</div>
                        <div class="stat-label">Pembayaran Hari Ini</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">Rp {{ number_format($stats['today_revenue'] ?? 0, 0, ',', '.') }}</div>
                        <div class="stat-label">Pendapatan Hari Ini</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">Rp {{ number_format($stats['this_month_revenue'] ?? 0, 0, ',', '.') }}</div>
                        <div class="stat-label">Pendapatan Bulan Ini</div>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Edit Profile Form (SAMA UNTUK SEMUA ROLE) -->
            <div class="info-card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-edit me-2 text-danger"></i> Edit Profil
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nomor Telepon</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $user->phone) }}" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $user->address) }}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Change Password Form (SAMA UNTUK SEMUA ROLE) -->
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-key me-2 text-danger"></i> Ubah Password
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Password Lama</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Password Baru</label>
                                <input type="password" name="new_password" id="newPassword" class="form-control" required>
                                <div class="password-strength" id="passwordStrength"></div>
                                <small class="text-muted">Minimal 6 karakter</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                <input type="password" name="new_password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn-save">
                                <i class="fas fa-lock me-2"></i> Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Upload photo function
function uploadPhoto() {
    const fileInput = document.getElementById('photoInput');
    const file = fileInput.files[0];
    
    if (!file) return;
    
    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!allowedTypes.includes(file.type)) {
        Swal.fire('Error!', 'Hanya file JPG, JPEG, PNG yang diperbolehkan', 'error');
        return;
    }
    
    if (file.size > 2 * 1024 * 1024) {
        Swal.fire('Error!', 'Ukuran file maksimal 2MB', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('photo', file);
    formData.append('_token', '{{ csrf_token() }}');
    
    Swal.fire({
        title: 'Mengupload...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
    
    $.ajax({
        url: '{{ route("admin.profile.update-photo") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                $('#profileAvatar').attr('src', response.photo_url + '?t=' + new Date().getTime());
                Swal.fire('Berhasil!', 'Foto profil berhasil diupdate', 'success');
            } else {
                Swal.fire('Gagal!', response.message, 'error');
            }
        },
        error: function(xhr) {
            let msg = 'Terjadi kesalahan';
            if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;
            Swal.fire('Gagal!', msg, 'error');
        }
    });
}

// Password strength checker
$('#newPassword').on('input', function() {
    const password = this.value;
    const strengthDiv = $('#passwordStrength');
    
    if (password.length === 0) {
        strengthDiv.removeClass('strength-weak strength-medium strength-strong strength-very-strong');
        return;
    }
    
    let strength = 0;
    if (password.length >= 6) strength++;
    if (password.length >= 10) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^a-zA-Z0-9]/.test(password)) strength++;
    
    strengthDiv.removeClass('strength-weak strength-medium strength-strong strength-very-strong');
    
    if (strength <= 2) strengthDiv.addClass('strength-weak');
    else if (strength <= 3) strengthDiv.addClass('strength-medium');
    else if (strength <= 4) strengthDiv.addClass('strength-strong');
    else strengthDiv.addClass('strength-very-strong');
});
</script>
@endsection