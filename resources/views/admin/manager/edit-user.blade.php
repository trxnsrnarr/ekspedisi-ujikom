@extends('admin.layouts.app')

@section('title', 'Edit User - ' . $user->name)

@section('content')
<style>
    .form-card {
        background: white;
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .form-header {
        border-bottom: 2px solid #e60012;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }
    .btn-back {
        background: #e60012;
        color: white;
        border: none;
        border-radius: 40px;
        padding: 8px 24px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 20px;
    }
    .btn-back:hover {
        background: #cc0010;
        color: white;
    }
    .user-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e60012;
    }
    .upload-area {
        border: 2px dashed #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .upload-area:hover {
        border-color: #e60012;
        background: #fff5f5;
    }
    .password-strength {
        font-size: 12px;
        margin-top: 5px;
    }
</style>

<div class="container-fluid">
    <a href="{{ route('admin.users') }}" class="btn-back">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="form-card">
                <div class="form-header">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-user-edit text-danger me-2"></i> Edit User
                    </h5>
                    <p class="text-muted mb-0 small">Edit informasi user: {{ $user->name }}</p>
                </div>

                <form id="editUserForm" action="{{ route('admin.manager.update-user', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Informasi Dasar -->
                    <h6 class="fw-bold mb-3">Informasi Dasar</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                            <small class="text-muted">Role tidak dapat diubah</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="2">{{ $user->address }}</textarea>
                    </div>

                    <!-- Cabang -->
                    <div class="mb-3">
                        <label class="form-label">Cabang</label>
                        <select name="branch_id" class="form-select">
                            <option value="">Pilih Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ $user->branch_id == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }} ({{ $branch->city }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">Status Akun</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $user->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$user->is_active ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <!-- Foto Profil -->
                    <div class="mb-4">
                        <label class="form-label">Foto Profil</label>
                        <div class="text-center mb-3">
                            @if($user->photo && file_exists(storage_path('app/public/' . $user->photo)))
                                <img src="{{ asset('storage/' . $user->photo) }}" class="user-avatar-large" id="currentPhoto">
                            @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                    <i class="fas fa-user fa-4x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="upload-area text-center p-3" onclick="document.getElementById('photoInput').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2 d-block"></i>
                            <p class="mb-0">Klik untuk upload foto baru</p>
                            <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
                        </div>
                        <input type="file" id="photoInput" name="photo" class="d-none" accept="image/*">
                        <div id="photoPreview" class="text-center mt-2" style="display: none;">
                            <img id="previewImg" src="#" style="max-width: 100px; border-radius: 50%;">
                        </div>
                    </div>

                    <hr>

                    <!-- Ganti Password -->
                    <h6 class="fw-bold mb-3 mt-3">Ganti Password</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                                <div class="password-strength" id="passwordStrength"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" id="passwordConfirmation" class="form-control" placeholder="Ketik ulang password baru">
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info small mt-2">
                        <i class="fas fa-info-circle me-2"></i>
                        Password akan diubah hanya jika diisi. Biarkan kosong jika tidak ingin mengubah password.
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-danger rounded-pill px-4">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-times me-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Preview foto sebelum upload
document.getElementById('photoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('previewImg');
            const previewDiv = document.getElementById('photoPreview');
            preview.src = event.target.result;
            previewDiv.style.display = 'block';
            
            // Sembunyikan gambar lama
            const oldImg = document.getElementById('currentPhoto');
            if (oldImg) oldImg.style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
});

// Password strength checker
document.getElementById('password').addEventListener('keyup', function() {
    const password = this.value;
    const strengthDiv = document.getElementById('passwordStrength');
    
    if (password.length === 0) {
        strengthDiv.innerHTML = '';
        return;
    }
    
    let strength = '';
    let color = '';
    
    if (password.length < 6) {
        strength = 'Terlalu pendek (minimal 6 karakter)';
        color = 'text-danger';
    } else if (password.length >= 6 && password.length < 8) {
        strength = 'Lemah';
        color = 'text-warning';
    } else if (password.length >= 8 && !/[A-Z]/.test(password)) {
        strength = 'Sedang (tambah huruf besar)';
        color = 'text-info';
    } else if (password.length >= 8 && /[A-Z]/.test(password) && /[0-9]/.test(password)) {
        strength = 'Kuat';
        color = 'text-success';
    } else {
        strength = 'Sedang';
        color = 'text-info';
    }
    
    strengthDiv.innerHTML = '<i class="fas fa-shield-alt me-1"></i> Kekuatan password: <span class="' + color + '">' + strength + '</span>';
});

// Submit form
$('#editUserForm').on('submit', function(e) {
    e.preventDefault();
    
    const password = $('#password').val();
    const passwordConfirmation = $('#passwordConfirmation').val();
    
    if (password !== passwordConfirmation) {
        Swal.fire('Gagal!', 'Password dan konfirmasi password tidak sesuai', 'error');
        return;
    }
    
    const formData = new FormData(this);
    formData.append('_method', 'PUT');
    
    Swal.fire({
        title: 'Menyimpan...',
        text: 'Mohon tunggu',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                Swal.fire('Berhasil!', 'User berhasil diupdate', 'success').then(() => {
                    window.location.href = '{{ route("admin.users") }}';
                });
            } else {
                Swal.fire('Gagal!', response.message || 'Terjadi kesalahan', 'error');
            }
        },
        error: function(xhr) {
            let errorMsg = 'Terjadi kesalahan';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            Swal.fire('Gagal!', errorMsg, 'error');
        }
    });
});
</script>
@endsection