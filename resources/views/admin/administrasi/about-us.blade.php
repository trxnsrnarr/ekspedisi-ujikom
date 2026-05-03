@extends('admin.layouts.app')

@section('title', 'Kelola About Us')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-info-circle me-2 text-danger"></i>Kelola About Us</h4>
            <p class="text-muted">Mengelola halaman tentang kami</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-danger"></i>Edit About Us</h6>
        </div>
        <div class="card-body">
            <form id="aboutUsForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" name="title" class="form-control" value="{{ $aboutUs->title ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="8">{{ $aboutUs->description ?? '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Visi</label>
                            <textarea name="vision" class="form-control" rows="3">{{ $aboutUs->vision ?? '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Misi</label>
                            <textarea name="mission" class="form-control" rows="3">{{ $aboutUs->mission ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            @if($aboutUs && $aboutUs->image && file_exists(public_path($aboutUs->image)))
                                <div class="mb-2">
                                    <img src="{{ asset($aboutUs->image) }}" class="img-fluid rounded" style="max-height: 200px;">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ ($aboutUs->is_active ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label">Aktifkan About Us</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-danger rounded-pill px-4">
                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
$('#aboutUsForm').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
        url: '{{ route("admin.save-about") }}',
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
</script>
@endsection