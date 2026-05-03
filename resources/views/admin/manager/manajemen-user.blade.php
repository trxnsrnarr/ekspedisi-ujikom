@extends('admin.layouts.app')

@section('title', 'Manajemen User')

@section('content')
<style>
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    .table-users {
        width: 100%;
        border-collapse: collapse;
    }
    .table-users th, .table-users td {
        padding: 12px 15px;
        vertical-align: middle;
        border-bottom: 1px solid #edf2f7;
    }
    .table-users th {
        background: #f8f9fa;
        font-weight: 600;
        color: #4a5568;
    }
    .table-users tr:hover {
        background: #fff5f5;
    }
    .role-badge {
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }
    .role-admin { background: #fee2e2; color: #dc2626; }
    .role-manager { background: #fef3c7; color: #d97706; }
    .role-cashier { background: #dbeafe; color: #2563eb; }
    .role-courier { background: #e0e7ff; color: #4f46e5; }
    .status-active { background: #d1fae5; color: #059669; }
    .status-inactive { background: #f3f4f6; color: #6b7280; }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-users me-2 text-danger"></i>Manajemen User</h4>
            <p class="text-muted">Kelola user, kurir, cashier, dan manager</p>
        </div>
        <button class="btn btn-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-plus me-1"></i> Tambah User
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table-users">
                    <thead>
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
                        <i class="fas fa-user text-secondary"></i>
                    </div>
                @endif
                <div>
                    <div class="fw-bold">{{ $user->name }}</div>
                    <small class="text-muted">{{ $user->phone ?? '-' }}</small>
                </div>
            </div>
        </td>
        <td>{{ $user->email }}</td>
        <td>
            @php
                $roleClass = match($user->role) {
                    'admin' => 'role-admin',
                    'manager' => 'role-manager',
                    'cashier' => 'role-cashier',
                    'courier' => 'role-courier',
                    default => 'role-courier'
                };
            @endphp
            <span class="role-badge {{ $roleClass }}">
                {{ ucfirst($user->role) }}
            </span>
        </td>
        <td>{{ $user->branch->name ?? '-' }} ({{ $user->branch->city ?? '-' }})</td>
        <td>
            <span class="role-badge {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </td>
        <td>{{ $user->created_at->format('d/m/Y') }}</td>
        
        <!-- ========== AKSI - EDIT, DETAIL, HAPUS ========== -->
        @php
            $currentUserId = Auth::guard('admin')->id();
            $isCurrentUser = ($user->id == $currentUserId);
        @endphp

        <td>
            <div class="d-flex gap-1">
                <button class="btn btn-sm btn-outline-info rounded-circle" onclick="viewUser({{ $user->id }})" title="Detail">
                    <i class="fas fa-eye"></i>
                </button>
                
                @if(!$isCurrentUser)
                    <button class="btn btn-sm btn-outline-warning rounded-circle" onclick="editUser({{ $user->id }})" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger rounded-circle" onclick="deleteUser({{ $user->id }})" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                @else
                    <span class="text-muted small ms-2">
                        <i class="fas fa-user-check me-1"></i> Anda
                    </span>
                @endif
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8" class="text-center py-4">
            <i class="fas fa-inbox fa-3x text-muted mb-2 d-block"></i>
            <p class="text-muted">Belum ada user</p>
        </td>
    </tr>
    @endforelse
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail User -->
<div class="modal fade" id="userDetailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Detail User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <img id="detailPhoto" src="" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                </div>
                <table class="table table-borderless">
                    <tr>
                        <td width="100"><strong>Nama</strong></td>
                        <td>: <span id="detailName"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>: <span id="detailEmail"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Telepon</strong></td>
                        <td>: <span id="detailPhone"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Role</strong></td>
                        <td>: <span id="detailRole"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Cabang</strong></td>
                        <td>: <span id="detailBranch"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Alamat</strong></td>
                        <td>: <span id="detailAddress"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Status</strong></td>
                        <td>: <span id="detailStatus"></span></td>
                    </tr>
                    <tr>
                        <td><strong>Bergabung</strong></td>
                        <td>: <span id="detailJoined"></span></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Tambah User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addUserForm" action="{{ route('admin.manager.add-user') }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="manager">📊 Manager</option>
                            <option value="admin">👑 Admin</option>
                            <option value="cashier">💰 Cashier</option>
                            <option value="courier">🛵 Kurir</option>
                        </select>
                        <small class="text-muted">Role Admin tidak dapat ditambahkan</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Cabang</label>
                        <select name="branch_id" class="form-select">
                            <option value="">Pilih Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->city }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editUser(id) {
    window.location.href = '/admin/manager/user/' + id + '/edit';
}

function viewUser(id) {
    $.ajax({
        url: '/admin/manager/user/' + id,
        method: 'GET',
        success: function(data) {
            $('#detailName').text(data.name);
            $('#detailEmail').text(data.email);
            $('#detailPhone').text(data.phone || '-');
            $('#detailRole').text(data.role.charAt(0).toUpperCase() + data.role.slice(1));
            $('#detailBranch').text(data.branch ? (data.branch.name + ' (' + (data.branch.city || '-') + ')') : '-');
            $('#detailAddress').text(data.address || '-');
            $('#detailStatus').html(data.is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Nonaktif</span>');
            $('#detailJoined').text(data.created_at);
            
            if (data.photo) {
                $('#detailPhoto').attr('src', '/storage/' + data.photo);
            } else {
                $('#detailPhoto').attr('src', 'https://ui-avatars.com/api/?background=e60012&color=fff&name=' + encodeURIComponent(data.name));
            }
            
            $('#userDetailModal').modal('show');
        },
        error: function() {
            Swal.fire('Gagal!', 'Gagal memuat data user', 'error');
        }
    });
}

function deleteUser(id) {
    Swal.fire({
        title: 'Hapus User?',
        text: 'User akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/manager/user/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Terhapus!', 'User berhasil dihapus', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal!', response.message || 'Terjadi kesalahan', 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Gagal!', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

// HAPUS ATAU COMMENT bagian ini:
// $('#addUserForm').on('submit', function(e) { ... });
</script>
@endsection