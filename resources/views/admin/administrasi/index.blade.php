@extends('admin.layouts.app')

@section('title', 'Administrasi')

@section('content')

<style>
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(230,0,18,0.1);
    }
    .nav-tabs .nav-link {
        color: #4a5568;
        padding: 12px 24px;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        margin: 0 4px;
    }
    .nav-tabs .nav-link:hover {
        background: #fff5f5;
        color: #e60012;
    }
    .nav-tabs .nav-link.active {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(230,0,18,0.2);
    }
    .table th {
        font-weight: 600;
        background: #f8f9fa;
    }
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    .carousel-preview {
        width: 80px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
    }
    .logo-preview {
        max-height: 60px;
        max-width: 150px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #e60012;
        box-shadow: 0 0 0 3px rgba(230,0,18,0.1);
    }
    .btn-danger-custom {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border: none;
        transition: all 0.3s ease;
    }
    .btn-danger-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(230,0,18,0.3);
    }
    .upload-area {
        border: 2px dashed #e2e8f0;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .upload-area:hover {
        border-color: #e60012;
        background: #fff5f5;
    }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-user-shield me-2 text-danger"></i>Administrasi</h4>
            <p class="text-muted">Kelola user, website settings, banner, logo, dan kontak</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total User</p>
                        <h3 class="fw-bold mb-0">{{ $users->count() }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-users fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Carousel</p>
                        <h3 class="fw-bold mb-0">{{ $carousels->count() }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-images fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Cabang</p>
                        <h3 class="fw-bold mb-0">{{ $branches->count() }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-store fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Status Website</p>
                        <h3 class="fw-bold mb-0 text-success">Aktif</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-globe fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">
                <i class="fas fa-users me-2"></i>Manajemen User
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="website-tab" data-bs-toggle="tab" data-bs-target="#website" type="button" role="tab">
                <i class="fas fa-globe me-2"></i>Pengaturan Website
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="carousel-tab" data-bs-toggle="tab" data-bs-target="#carousel" type="button" role="tab">
                <i class="fas fa-images me-2"></i>Banner & Carousel
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="logo-tab" data-bs-toggle="tab" data-bs-target="#logo" type="button" role="tab">
                <i class="fas fa-image me-2"></i>Logo & Branding
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab">
                <i class="fas fa-address-card me-2"></i>Kontak & About Us
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="adminTabContent">
        
        <!-- ==================== TAB 1: MANAJEMEN USER ==================== -->
        <div class="tab-pane fade show active" id="users" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-users me-2 text-danger"></i>Daftar User</h6>
                    <button class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        <i class="fas fa-plus me-1"></i> Tambah Kurir
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Cabang</th>
                                    <th>Status</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($user->photo)
                                                <img src="{{ asset('storage/' . $user->photo) }}" class="user-avatar">
                                            @else
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-muted"></i>
                                                </div>
                                            @endif
                                            <span class="fw-bold">{{ $user->name }}</span>
                                        </div>
                                     </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'manager' ? 'warning' : ($user->role == 'cashier' ? 'info' : 'secondary')) }} rounded-pill">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                     </td>
                                    <td>{{ $user->branch->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }} rounded-pill">
                                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                     </td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
<!-- Kolom Aksi untuk Manajemen User -->
<td>
    @if($user->role == 'courier')
        <button class="btn btn-sm btn-outline-danger" onclick="location.href='{{ route('admin.edit-user', $user->id) }}'">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger" onclick="deleteUser({{ $user->id }})">
            <i class="fas fa-trash"></i>
        </button>
    @else
        <span class="text-muted small">
            <i class="fas fa-lock me-1"></i> 
            @if($user->role == 'admin')
                Super Admin
            @else
                {{ ucfirst($user->role) }}
            @endif
        </span>
    @endif
</td>
                                </tr>
                                @empty
                                <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada user</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: PENGATURAN WEBSITE ==================== -->
        <div class="tab-pane fade" id="website" role="tabpanel">
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-building me-2 text-danger"></i>Informasi Perusahaan</h6>
                        </div>
                        <div class="card-body">
                            <form id="websiteSettingForm">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Nama Perusahaan</label>
                                    <input type="text" name="company_name" class="form-control" value="{{ $websiteSettings['company_name'] ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tagline</label>
                                    <input type="text" name="company_tagline" class="form-control" value="{{ $websiteSettings['company_tagline'] ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Meta Description</label>
                                    <textarea name="meta_description" class="form-control" rows="2">{{ $websiteSettings['meta_description'] ?? '' }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Meta Keywords</label>
                                    <input type="text" name="meta_keywords" class="form-control" value="{{ $websiteSettings['meta_keywords'] ?? '' }}">
                                </div>
                                <button type="submit" class="btn btn-danger-custom rounded-pill px-4">Simpan Pengaturan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 3: BANNER & CAROUSEL ==================== -->
        <div class="tab-pane fade" id="carousel" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-images me-2 text-danger"></i>Banner Carousel</h6>
                    <button class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addCarouselModal">
                        <i class="fas fa-plus me-1"></i> Tambah Slide
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr><th>Gambar</th><th>Judul</th><th>Subtitle</th><th>Tombol</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                                @forelse($carousels as $carousel)
                                <tr>
                                    <td>
                                        @if($carousel->image && file_exists(public_path($carousel->image)))
                                            <img src="{{ asset($carousel->image) }}" class="carousel-preview">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 50px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                     </td>
                                    <td>{{ Str::limit($carousel->title, 30) }}</td>
                                    <td>{{ Str::limit($carousel->subtitle, 30) }}</td>
                                    <td>{{ $carousel->button_text }}</td>
                                    <td>{{ $carousel->sort_order }}</td>
                                    <td>
                                        <span class="badge bg-{{ $carousel->is_active ? 'success' : 'danger' }} rounded-pill">
                                            {{ $carousel->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                     </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger" onclick="editCarousel({{ $carousel->id }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteCarousel({{ $carousel->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                     </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada slide banner</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 4: LOGO & BRANDING ==================== -->
        <div class="tab-pane fade" id="logo" role="tabpanel">
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-image me-2 text-danger"></i>Logo Utama</h6>
                        </div>
                        <div class="card-body text-center">
                            @if($logoMain && file_exists(public_path($logoMain)))
                                <img src="{{ asset($logoMain) }}" class="logo-preview mb-3">
                            @else
                                <div class="bg-light rounded p-4 mb-3">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            @endif
                            <form id="logoMainForm" enctype="multipart/form-data" action="{{ route('admin.upload-logo') }}" method="POST">
                                @csrf
                                <div class="upload-area" onclick="document.getElementById('logoMainInput').click()">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <p class="mb-0">Klik untuk upload logo</p>
                                    <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
                                </div>
                                <input type="file" id="logoMainInput" name="logo_main" class="d-none" accept="image/*">
                                <button type="submit" class="btn btn-danger-custom rounded-pill px-4 mt-3">Upload Logo</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-image me-2 text-danger"></i>Logo Footer (White)</h6>
                        </div>
                        <div class="card-body text-center">
                            @if($logoWhite && file_exists(public_path($logoWhite)))
                                <img src="{{ asset($logoWhite) }}" class="logo-preview mb-3">
                            @else
                                <div class="bg-light rounded p-4 mb-3">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            @endif
                            <form id="logoWhiteForm" enctype="multipart/form-data" action="{{ route('admin.upload-logo') }}" method="POST">
                                @csrf
                                <div class="upload-area" onclick="document.getElementById('logoWhiteInput').click()">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <p class="mb-0">Klik untuk upload logo</p>
                                    <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
                                </div>
                                <input type="file" id="logoWhiteInput" name="logo_white" class="d-none" accept="image/*">
                                <button type="submit" class="btn btn-danger-custom rounded-pill px-4 mt-3">Upload Logo</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 5: KONTAK & ABOUT US ==================== -->
        <div class="tab-pane fade" id="contact" role="tabpanel">
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-address-card me-2 text-danger"></i>Informasi Kontak</h6>
                        </div>
                        <div class="card-body">
                            <form id="contactInfoForm" action="{{ route('admin.save-contact') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="address" class="form-control" rows="2">{{ $contactInfo->address ?? '' }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Telepon</label>
                                    <input type="text" name="phone" class="form-control" value="{{ $contactInfo->phone ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ $contactInfo->email ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">WhatsApp</label>
                                    <input type="text" name="whatsapp" class="form-control" value="{{ $contactInfo->whatsapp ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Facebook</label>
                                    <input type="url" name="facebook" class="form-control" value="{{ $contactInfo->facebook ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Instagram</label>
                                    <input type="url" name="instagram" class="form-control" value="{{ $contactInfo->instagram ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Twitter</label>
                                    <input type="url" name="twitter" class="form-control" value="{{ $contactInfo->twitter ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">YouTube</label>
                                    <input type="url" name="youtube" class="form-control" value="{{ $contactInfo->youtube ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Google Maps Embed</label>
                                    <textarea name="map_embed" class="form-control" rows="3" placeholder="<iframe src='...'></iframe>">{{ $contactInfo->map_embed ?? '' }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-danger-custom rounded-pill px-4">Simpan Kontak</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2 text-danger"></i>About Us</h6>
                        </div>
                        <div class="card-body">
                            <form id="aboutUsForm" method="POST" action="{{ route('admin.save-about') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="title" class="form-control" value="{{ $aboutUs->title ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="description" class="form-control" rows="4">{{ $aboutUs->description ?? '' }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Visi</label>
                                    <textarea name="vision" class="form-control" rows="3">{{ $aboutUs->vision ?? '' }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Misi</label>
                                    <textarea name="mission" class="form-control" rows="3">{{ $aboutUs->mission ?? '' }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Gambar About Us</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if($aboutUs && $aboutUs->image && file_exists(public_path($aboutUs->image)))
                                        <img src="{{ asset($aboutUs->image) }}" class="img-fluid mt-2" style="max-height: 80px;">
                                    @endif
                                </div>
                                <div class="form-check mb-3">
                                    <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ ($aboutUs->is_active ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label">Aktifkan About Us</label>
                                </div>
                                <button type="submit" class="btn btn-danger-custom rounded-pill px-4">Simpan About Us</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Tambah User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addUserForm" action="{{ route('admin.add-user') }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="courier">Kurir</option>
                        </select>
                        <small class="text-muted">Hanya user dengan role Kurir yang dapat ditambahkan</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cabang</label>
                        <select name="branch_id" class="form-select">
                            <option value="">Pilih Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Carousel -->
<div class="modal fade" id="addCarouselModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Tambah Slide Banner</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCarouselForm" action="{{ route('admin.add-carousel') }}" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subtitle</label>
                                <input type="text" name="subtitle" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Button Text</label>
                                <input type="text" name="button_text" class="form-control" value="Kirim Sekarang">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Link Button</label>
                                <input type="text" name="button_link" class="form-control" value="{{ route('customer.single-order') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Warna Background</label>
                                <input type="color" name="bg_color" class="form-control form-control-color" value="#e60012">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Urutan</label>
                                <input type="number" name="sort_order" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
                        <label class="form-check-label">Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Website Setting Form
// Website Setting Form
$('#websiteSettingForm, #trackingSettingForm').on('submit', function(e) {
    e.preventDefault();
    
    Swal.fire({
        title: 'Menyimpan...',
        text: 'Mohon tunggu',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '/admin/administrasi/save-settings',  // ← PAKAI URL LENGKAP
        method: 'POST',
        data: $(this).serialize(),
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                Swal.fire('Berhasil!', response.message || 'Pengaturan website disimpan', 'success');
            } else {
                Swal.fire('Gagal!', response.message || 'Terjadi kesalahan', 'error');
            }
        },
        error: function(xhr) {
            console.log('Error:', xhr);
            let errorMsg = 'Terjadi kesalahan';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.status === 404) {
                errorMsg = 'Route tidak ditemukan';
            } else if (xhr.status === 419) {
                errorMsg = 'CSRF token tidak valid. Refresh halaman.';
            }
            Swal.fire('Gagal!', errorMsg, 'error');
        }
    });
});

    // Contact Info Form
    $('#contactInfoForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire('Berhasil!', 'Kontak berhasil disimpan', 'success');
            },
            error: function() {
                Swal.fire('Gagal!', 'Terjadi kesalahan', 'error');
            }
        });
    });

    // About Us Form
    $('#aboutUsForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire('Berhasil!', 'About Us berhasil disimpan', 'success');
            },
            error: function() {
                Swal.fire('Gagal!', 'Terjadi kesalahan', 'error');
            }
        });
    });

    // Add User Form
    $('#addUserForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire('Berhasil!', 'User berhasil ditambahkan', 'success').then(() => location.reload());
                } else {
                    Swal.fire('Gagal!', response.message || 'Terjadi kesalahan', 'error');
                }
            },
            error: function(xhr) {
                Swal.fire('Error!', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
            }
        });
    });

    // Add Carousel Form
    $('#addCarouselForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire('Berhasil!', 'Slide banner berhasil ditambahkan', 'success').then(() => location.reload());
            },
            error: function() {
                Swal.fire('Gagal!', 'Terjadi kesalahan', 'error');
            }
        });
    });

// Ganti dengan ini (biarkan form submit biasa)
$('#logoMainForm, #logoWhiteForm').on('submit', function(e) {
    // Biarkan form submit biasa, tidak perlu preventDefault
    // Tampilkan loading
    Swal.fire({
        title: 'Menyimpan...',
        text: 'Mohon tunggu',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    return true;
});
});

function editUser(id) {
    window.location.href = '{{ url("admin/administrasi/user") }}/' + id + '/edit';
}

function deleteUser(id) {
    Swal.fire({
        title: 'Hapus User?',
        text: 'User akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ url("admin/administrasi/user") }}/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Terhapus!', 'User berhasil dihapus', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                }
            });
        }
    });
}

function editCarousel(id) {
    window.location.href = '{{ url("admin/administrasi/carousel") }}/' + id + '/edit';
}

function deleteCarousel(id) {
    Swal.fire({
        title: 'Hapus Slide?',
        text: 'Slide banner akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ url("admin/administrasi/carousel") }}/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    Swal.fire('Terhapus!', 'Slide berhasil dihapus', 'success').then(() => location.reload());
                }
            });
        }
    });
}

// Trigger file input on click upload area
document.getElementById('logoMainInput')?.addEventListener('change', function() {
    document.getElementById('logoMainForm').submit();
});
document.getElementById('logoWhiteInput')?.addEventListener('change', function() {
    document.getElementById('logoWhiteForm').submit();
});
</script>
@endpush
@endsection