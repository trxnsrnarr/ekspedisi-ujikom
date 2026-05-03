@extends('admin.layouts.app')

@section('title', 'Pengajuan Pembatalan')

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
    .status-badge {
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .status-pending { background: #fef3c7; color: #d97706; }
    .status-approved { background: #d1fae5; color: #059669; }
    .status-rejected { background: #fee2e2; color: #dc2626; }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-ban me-2 text-danger"></i>Pengajuan Pembatalan</h4>
            <p class="text-muted">Kelola pengajuan pembatalan pengiriman dari customer</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Pengajuan</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-file-alt fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Menunggu</p>
                        <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending'] }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Disetujui</p>
                        <h3 class="fw-bold mb-0 text-success">{{ $stats['approved'] }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Ditolak</p>
                        <h3 class="fw-bold mb-0 text-danger">{{ $stats['rejected'] }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pengajuan -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-danger"></i>Daftar Pengajuan Pembatalan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>No. Resi</th>
                            <th>Customer</th>
                            <th>Alasan</th>
                            <th>Deskripsi</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cancelRequests as $index => $request)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $request->shipment->tracking_number ?? '-' }}</strong>
                                <br>
                                <small class="text-muted">Rp {{ number_format($request->shipment->total_price ?? 0, 0, ',', '.') }}</small>
                            </td>
                            <td>
                                {{ $request->customer->name ?? '-' }}
                                <br>
                                <small class="text-muted">{{ $request->customer->email ?? '-' }}</small>
                            </td>
                            <td>{{ $request->reason ?? '-' }}</td>
                            <td>{{ Str::limit($request->description, 50) ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($request->requested_at)->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($request->status == 'pending')
                                    <span class="status-badge status-pending">Menunggu</span>
                                @elseif($request->status == 'approved')
                                    <span class="status-badge status-approved">Disetujui</span>
                                @elseif($request->status == 'rejected')
                                    <span class="status-badge status-rejected">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($request->status == 'pending')
                                    <button class="btn btn-sm btn-success rounded-pill" onclick="approveRequest({{ $request->id }})" title="Setujui Pembatalan">
                                        <i class="fas fa-check"></i> 
                                    </button>
                                    <button class="btn btn-sm btn-danger rounded-pill" onclick="rejectRequest({{ $request->id }})" title="Tolak Pembatalan">
                                        <i class="fas fa-times"></i> 
                                    </button>
                                @else
                                    <span class="text-muted small">
                                        Diproses: {{ $request->processed_at ? \Carbon\Carbon::parse($request->processed_at)->format('d/m/Y H:i') : '-' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                Belum ada pengajuan pembatalan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
let currentRequestId = null;
let currentAction = null;

function approveRequest(id) {
    currentRequestId = id;
    currentAction = 'approved';
    
    Swal.fire({
        title: 'Setujui Pembatalan?',
        html: `
            <div class="text-center">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <p>Apakah Anda yakin ingin <strong>menyetujui</strong> pengajuan pembatalan ini?</p>
                <p class="text-danger fw-bold">⚠️ Status pengiriman akan berubah menjadi <strong>DIBATALKAN</strong> dan tidak dapat dikembalikan.</p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            processRequest();
        }
    });
}

function rejectRequest(id) {
    currentRequestId = id;
    currentAction = 'rejected';
    
    Swal.fire({
        title: 'Tolak Pembatalan?',
        html: `
            <div class="text-center">
                <i class="fas fa-question-circle fa-3x text-info mb-3"></i>
                <p>Apakah Anda yakin ingin <strong>menolak</strong> pengajuan pembatalan ini?</p>
                <p class="text-muted">Status pengiriman akan kembali menjadi <strong>PENDING</strong>.</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tolak',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            processRequest();
        }
    });
}

function processRequest() {
    Swal.fire({
        title: 'Memproses...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '{{ url("admin/administrasi/pengajuan") }}/' + currentRequestId,
        method: 'PUT',
        data: {
            _token: '{{ csrf_token() }}',
            status: currentAction
        },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonColor: '#e60012'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    title: 'Gagal!',
                    text: response.message || 'Terjadi kesalahan',
                    icon: 'error',
                    confirmButtonColor: '#e60012'
                });
            }
        },
        error: function(xhr) {
            let errorMsg = 'Terjadi kesalahan';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            Swal.fire({
                title: 'Gagal!',
                text: errorMsg,
                icon: 'error',
                confirmButtonColor: '#e60012'
            });
        }
    });
}
</script>
@endsection