@extends('admin.layouts.app')

@section('title', 'Kelola Pengiriman')

@section('content')
<style>
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-badge.status-pending { background: #fed7aa; color: #f59e0b; }
    .status-badge.status-picked_up { background: #dbeafe; color: #3b82f6; }
    .status-badge.status-in_transit { background: #e9d5ff; color: #8b5cf6; }
    .status-badge.status-arrived_at_branch { background: #cffafe; color: #06b6d4; }
    .status-badge.status-out_for_delivery { background: #fee2e2; color: #ef4444; }
    .status-badge.status-delivered { background: #d1fae5; color: #10b981; }
    .branch-filter {
        max-width: 300px;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-truck me-2 text-danger"></i>Kelola Pengiriman</h4>
            <p class="text-muted">Atur penugasan kurir untuk pengiriman paket</p>
        </div>
    </div>

    <!-- Informasi Jumlah Data -->
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card bg-light border-0">
                <div class="card-body text-center py-2">
                    <small class="text-muted">Total Pesanan</small>
                    <h5 class="mb-0 fw-bold">{{ $pendingDeliveries->count() + $activeDeliveries->count() }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning bg-opacity-10 border-0">
                <div class="card-body text-center py-2">
                    <small class="text-muted">Perlu Kurir</small>
                    <h5 class="mb-0 fw-bold text-warning">{{ $pendingDeliveries->count() }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success bg-opacity-10 border-0">
                <div class="card-body text-center py-2">
                    <small class="text-muted">Sedang Dikirim</small>
                    <h5 class="mb-0 fw-bold text-success">{{ $activeDeliveries->count() }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info bg-opacity-10 border-0">
                <div class="card-body text-center py-2">
                    <small class="text-muted">Kurir Tersedia</small>
                    <h5 class="mb-0 fw-bold text-info">{{ $couriers->count() }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pengiriman Perlu Kurir -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-warning"></i>Daftar Pengiriman Perlu Kurir 
                <span class="badge bg-warning ms-2">{{ $pendingDeliveries->count() }} Pesanan</span>
            </h6>
        </div>
        <div class="card-body">
            @if($pendingDeliveries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
<!-- Daftar Pengiriman Perlu Kurir -->
<thead class="table-light">
    <tr>
        <th>No. Resi</th>
        <th>Penerima</th>
        <th>Alamat</th>
        <th>Kota Tujuan</th>
        <th>Opsi Kirim</th>
        <th>Status</th>
        <th>Kurir</th>
        <th>Aksi</th>
    </tr>
</thead>
<tbody>
    @foreach($pendingDeliveries as $delivery)
    <tr>
        <td><strong>{{ $delivery->tracking_number }}</strong></td>
        <td>{{ $delivery->receiver_name }}</td>
        <td>{{ Str::limit($delivery->receiver_address, 40) }}</td>
        <td>{{ $delivery->destinationBranch->city ?? '-' }}</td>
        <td>
            @if($delivery->receiver_delivery_option == 'delivery')
                <span class="badge bg-primary">🚚 Diantar ke Rumah</span>
            @else
                <span class="badge bg-info">🏢 Ambil di Cabang</span>
            @endif
        </td>
        <td><span class="badge bg-warning rounded-pill">Menunggu Kurir</span></td>
        <td>
            <select id="courier_{{ $delivery->id }}" class="form-select form-select-sm" style="width: 180px;">
                <option value="">Pilih Kurir</option>
                @foreach($couriers as $courier)
                    <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <button class="btn btn-sm btn-danger rounded-pill px-3" onclick="assignDeliveryCourier({{ $delivery->id }})">
                <i class="fas fa-user-check me-1"></i> Assign
            </button>
        </td>
    </tr>
    @endforeach
</tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h5 class="fw-bold">Tidak Ada Pengiriman</h5>
                <p class="text-muted">Tidak ada pengiriman yang perlu ditugaskan kurir untuk branch ini.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Pengiriman Aktif -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-truck me-2 text-primary"></i>Pengiriman Aktif 
                <span class="badge bg-primary ms-2">{{ $activeDeliveries->count() }} Pesanan</span>
            </h6>
        </div>
        <div class="card-body">
            @if($activeDeliveries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
<thead class="table-light">
    <tr>
        <th>No. Resi</th>
        <th>Penerima</th>
        <th>Kota Tujuan</th>
        <th>Opsi Kirim</th>
        <th>Kurir</th>
        <th>Status</th>
        <th>Last Update</th>
        <th>Aksi</th>
    </tr>
</thead>
<tbody>
    @foreach($activeDeliveries as $delivery)
    <tr>
        <td><strong>{{ $delivery->tracking_number }}</strong></td>
        <td>{{ $delivery->receiver_name }}</td>
        <td>{{ $delivery->destinationBranch->city ?? '-' }}</td>
        <td>
            @if($delivery->receiver_delivery_option == 'delivery')
                <span class="badge bg-primary">🚚 Diantar ke Rumah</span>
            @else
                <span class="badge bg-info">🏢 Ambil di Cabang</span>
            @endif
        </td>
        <td>
            @if($delivery->receiver_delivery_option == 'delivery')
                {{ $delivery->courier->name ?? '-' }}
            @else
                <span class="text-muted">(Ambil sendiri)</span>
            @endif
        </td>
        <td><span class="status-badge status-{{ $delivery->status }}">{{ ucfirst(str_replace('_', ' ', $delivery->status)) }}</span></td>
        <td>{{ $delivery->updated_at->format('d/m/Y H:i') }}</td>
        <td>
            <a href="{{ route('admin.administrasi.paket.detail', $delivery->id) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                <i class="fas fa-eye me-1"></i> Detail
            </a>
        </td>
    </tr>
    @endforeach
</tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                <p class="text-muted">Tidak ada pengiriman aktif untuk branch ini.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function assignDeliveryCourier(id) {
    const courierId = $('#courier_' + id).val();
    if (!courierId) {
        Swal.fire('Peringatan', 'Pilih kurir terlebih dahulu', 'warning');
        return;
    }
    
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin akan menugaskan kurir ini untuk pengiriman?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Assign',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/administrasi/assign-courier/' + id,  // ← TAMBAHKAN /admin/ DI DEPAN
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    courier_id: courierId,
                    type: 'delivery'
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Berhasil!', 'Kurir pengiriman berhasil ditugaskan', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal!', response.message || 'Terjadi kesalahan', 'error');
                    }
                },
                error: function(xhr) {
                    console.log(xhr);
                    let errorMsg = 'Terjadi kesalahan';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.status === 404) {
                        errorMsg = 'Route tidak ditemukan: /admin/administrasi/assign-courier/' + id;
                    }
                    Swal.fire('Gagal!', errorMsg, 'error');
                }
            });
        }
    });
}

function filterBranch(branchId) {
    $.ajax({
        url: '{{ route("admin.set-branch-filter") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            branch_id: branchId
        },
        success: function() {
            location.reload();
        }
    });
}

function clearBranchFilter() {
    $.ajax({
        url: '{{ route("admin.clear-branch-filter") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function() {
            location.reload();
        }
    });
}
</script>
@endsection