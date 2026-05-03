@extends('admin.layouts.app')

@section('title', 'Kelola Kurir')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-motorcycle me-2 text-danger"></i>Kelola Kurir</h4>
            <p class="text-muted">Manajemen data kurir</p>
        </div>
        <button class="btn btn-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#addKurirModal">
            <i class="fas fa-plus me-1"></i> Tambah Kurir
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-danger"></i>Daftar Kurir</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Cabang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kurirs as $index => $kurir)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($kurir->photo)
                                        <img src="{{ asset('storage/' . $kurir->photo) }}" class="rounded-circle" width="35" height="35">
                                    @else
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <i class="fas fa-user text-muted"></i>
                                        </div>
                                    @endif
                                    {{ $kurir->name }}
                                </div>
                             </td>
                            <td>{{ $kurir->email }}</td>
                            <td>{{ $kurir->phone }}</td>
                            <td>{{ $kurir->branch->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $kurir->is_active ? 'success' : 'danger' }} rounded-pill">
                                    {{ $kurir->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                             </td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="location.href='{{ route('admin.edit-user', $kurir->id) }}'">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteUser({{ $kurir->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                             </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada kurir</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kurir -->
<div class="modal fade" id="addKurirModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Tambah Kurir</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addKurirForm">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cabang</label>
                        <select name="branch_id" class="form-select" required>
                            <option value="">Pilih Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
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
$('#addKurirForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '{{ route("admin.add-kurir") }}',
        method: 'POST',
        data: $(this).serialize(),
        success: function(response) {
            if (response.success) {
                Swal.fire('Berhasil!', 'Kurir berhasil ditambahkan', 'success').then(() => location.reload());
            } else {
                Swal.fire('Gagal!', response.message, 'error');
            }
        },
        error: function(xhr) {
            Swal.fire('Error!', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
        }
    });
});

function editKurir(id) {
    window.location.href = '/admin/administrasi/kurir/' + id + '/edit';
}

function deleteKurir(id) {
    Swal.fire({
        title: 'Hapus Kurir?',
        text: 'Kurir akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/administrasi/kurir/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    Swal.fire('Terhapus!', 'Kurir berhasil dihapus', 'success').then(() => location.reload());
                }
            });
        }
    });
}
</script>
@endsection