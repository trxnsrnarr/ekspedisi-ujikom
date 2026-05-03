@extends('admin.layouts.app')

@section('title', 'Kelola Kontak')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-address-card me-2 text-danger"></i>Kelola Kontak</h4>
            <p class="text-muted">Mengelola informasi kontak perusahaan</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-danger"></i>Informasi Kontak</h6>
        </div>
        <div class="card-body">
            <form id="contactInfoForm">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Alamat Kantor</label>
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
                    </div>
                    <div class="col-md-6">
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
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Google Maps Embed</label>
                    <textarea name="map_embed" class="form-control" rows="3" placeholder="<iframe src='...'></iframe>">{{ $contactInfo->map_embed ?? '' }}</textarea>
                    <small class="text-muted">Masukkan kode embed dari Google Maps</small>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ ($contactInfo->is_active ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label">Aktifkan Kontak</label>
                </div>
                <button type="submit" class="btn btn-danger rounded-pill px-4">
                    <i class="fas fa-save me-2"></i> Simpan Kontak
                </button>
            </form>
        </div>
    </div>
</div>

<script>
$('#contactInfoForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '{{ route("admin.save-contact") }}',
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
</script>
@endsection