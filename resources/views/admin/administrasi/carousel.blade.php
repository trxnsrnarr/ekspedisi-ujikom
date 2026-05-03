@extends('admin.layouts.app')

@section('title', 'Kelola Carousel')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-images me-2 text-danger"></i>Kelola Carousel</h4>
            <p class="text-muted">Mengelola banner slider halaman utama</p>
        </div>
        <button class="btn btn-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#addCarouselModal">
            <i class="fas fa-plus me-1"></i> Tambah Slide
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-danger"></i>Daftar Slide Banner</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Subtitle</th>
                            <th>Tombol</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($carousels as $carousel)
                        <tr>
                            <td>
                                @if($carousel->image && file_exists(public_path($carousel->image)))
                                    <img src="{{ asset($carousel->image) }}" class="rounded" width="80" height="50" style="object-fit: cover;">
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

<!-- Modal Tambah Carousel -->
<div class="modal fade" id="addCarouselModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Tambah Slide Banner</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCarouselForm" enctype="multipart/form-data">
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
                        <input type="file" name="image" class="form-control" accept="image/*" required>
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

<script>
$('#addCarouselForm').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
        url: '{{ route("admin.add-carousel") }}',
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

function editCarousel(id) {
    window.location.href = '/admin/administrasi/carousel/' + id + '/edit';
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
                url: '/admin/administrasi/carousel/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    Swal.fire('Terhapus!', 'Slide berhasil dihapus', 'success').then(() => location.reload());
                }
            });
        }
    });
}
</script>
@endsection