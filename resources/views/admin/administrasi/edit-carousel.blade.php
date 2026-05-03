@extends('admin.layouts.app')

@section('title', 'Edit Carousel - ' . $carousel->title)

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
    .image-preview {
        max-width: 300px;
        max-height: 150px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #e60012;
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
    <a href="{{ route('admin.index') }}#carousel" class="btn-back">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Administrasi
    </a>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="form-card">
                <div class="form-header">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-images text-danger me-2"></i> Edit Slide Banner
                    </h5>
                    <p class="text-muted mb-0 small">Edit informasi slide banner carousel</p>
                </div>

                <form id="editCarouselForm" action="{{ route('admin.update-carousel', $carousel->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Judul <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="{{ $carousel->title }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Subtitle</label>
                                <input type="text" name="subtitle" class="form-control" value="{{ $carousel->subtitle }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3">{{ $carousel->description }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tombol (Button Text)</label>
                                <input type="text" name="button_text" class="form-control" value="{{ $carousel->button_text }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Link Tombol</label>
                                <input type="text" name="button_link" class="form-control" value="{{ $carousel->button_link }}">
                                <small class="text-muted">Contoh: /customer/single-order atau https://...</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Warna Background</label>
                                <input type="color" name="bg_color" class="form-control form-control-color" value="{{ $carousel->bg_color ?? '#e60012' }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Urutan (Sort Order)</label>
                                <input type="number" name="sort_order" class="form-control" value="{{ $carousel->sort_order }}">
                                <small class="text-muted">Semakin kecil angka, semakin awal muncul</small>
                            </div>
                        </div>
                    </div>

                    <!-- Gambar Saat Ini -->
                    <div class="mb-4">
                        <label class="form-label">Gambar Saat Ini</label>
                        <div class="text-center mb-3">
                            @if($carousel->image && file_exists(public_path($carousel->image)))
                                <img src="{{ asset($carousel->image) }}" class="image-preview" id="currentImage">
                            @else
                                <div class="bg-light rounded p-4 text-center">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                    <p class="mt-2 mb-0">Belum ada gambar</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Upload Gambar Baru -->
                    <div class="mb-4">
                        <label class="form-label">Ganti Gambar</label>
                        <div class="upload-area text-center p-3" onclick="document.getElementById('imageInput').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2 d-block"></i>
                            <p class="mb-0">Klik untuk upload gambar baru</p>
                            <small class="text-muted">Format: JPG, PNG (Max 2MB) | Rekomendasi: 1920x600px</small>
                        </div>
                        <input type="file" id="imageInput" name="image" class="d-none" accept="image/*">
                        <div id="imagePreview" class="text-center mt-3" style="display: none;">
                            <img id="previewImg" src="#" class="image-preview" style="max-width: 100%;">
                            <p class="text-muted mt-2">Gambar baru akan mengganti yang lama</p>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $carousel->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$carousel->is_active ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        <small class="text-muted">Slide yang tidak aktif tidak akan ditampilkan di website</small>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-danger rounded-pill px-4">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.index') }}#carousel" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-times me-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Hapus semua script AJAX, ganti dengan ini:

// Preview gambar sebelum upload
document.getElementById('imageInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('previewImg');
            const previewDiv = document.getElementById('imagePreview');
            preview.src = event.target.result;
            previewDiv.style.display = 'block';
            
            const currentImg = document.getElementById('currentImage');
            if (currentImg) currentImg.style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
});

// Validasi password confirmation (tanpa AJAX)
document.getElementById('editCarouselForm')?.addEventListener('submit', function(e) {
    // Biarkan form submit biasa, tidak perlu e.preventDefault()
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
</script>
@endsection