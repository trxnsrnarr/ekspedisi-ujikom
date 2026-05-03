@extends('admin.layouts.app')

@section('title', 'Kelola Penjemputan')

@section('content')
<style>
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .branch-filter {
        max-width: 300px;
    }
</style>

@php
    // Helper function untuk format pickup date
    function formatPickupDate($date)
    {
        if (!$date) return '-';
        if ($date == 'Hari Ini') return date('d/m/Y');
        if ($date == 'Besok') return date('d/m/Y', strtotime('+1 day'));
        if ($date == 'Lusa') return date('d/m/Y', strtotime('+2 days'));
        try {
            return \Carbon\Carbon::parse($date)->format('d/m/Y');
        } catch (\Exception $e) {
            return $date;
        }
    }
@endphp

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-box-open me-2 text-danger"></i>Kelola Penjemputan</h4>
            <p class="text-muted">Atur penugasan kurir untuk penjemputan paket</p>
        </div>
    </div>

    <!-- Informasi Jumlah Data -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card bg-light border-0">
                <div class="card-body text-center py-2">
                    <small class="text-muted">Total Penjemputan</small>
                    <h5 class="mb-0 fw-bold">{{ $pendingPickups->count() + $activePickups->count() }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning bg-opacity-10 border-0">
                <div class="card-body text-center py-2">
                    <small class="text-muted">Menunggu Kurir (Pickup)</small>
                    <h5 class="mb-0 fw-bold text-warning">{{ $pendingPickups->count() }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info bg-opacity-10 border-0">
                <div class="card-body text-center py-2">
                    <small class="text-muted">Penjemputan Aktif</small>
                    <h5 class="mb-0 fw-bold text-info">{{ $activePickups->count() }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Penjemputan Menunggu Kurir (Pickup ke rumah customer) -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-clock me-2 text-warning"></i>Penjemputan Menunggu Kurir (Pickup) 
                <span class="badge bg-warning ms-2">{{ $pendingPickups->count() }} Pesanan</span>
            </h6>
        </div>
        <div class="card-body">
            @if($pendingPickups->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Resi</th>
                            <th>Pengirim</th>
                            <th>Alamat Penjemputan</th>
                            <th>Waktu Pickup</th>
                            <th>Kurir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingPickups as $pickup)
                        <tr>
                            <td><strong>{{ $pickup->tracking_number }}</strong></td>
                            <td>{{ $pickup->sender_name }}</td>
                            <td>{{ Str::limit($pickup->sender_address, 40) }}</td>
                            <td>
                                <span class="badge bg-info">
                                    <i class="fas fa-calendar-alt me-1"></i> 
                                    {{ formatPickupDate($pickup->pickup_date) }}
                                    @if($pickup->pickup_time)
                                        <i class="fas fa-clock ms-1 me-1"></i> {{ $pickup->pickup_time }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <select id="pickup_courier_{{ $pickup->id }}" class="form-select form-select-sm" style="width: 180px;">
                                    <option value="">Pilih Kurir</option>
                                    @foreach($couriers as $courier)
                                        <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-danger rounded-pill px-3" onclick="assignPickupCourier({{ $pickup->id }})">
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
                <h5 class="fw-bold">Tidak Ada Penjemputan Pickup</h5>
                <p class="text-muted">Tidak ada penjemputan ke rumah customer yang perlu ditugaskan kurir.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Penjemputan Aktif (Sudah ada kurir) -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-truck-fast me-2 text-info"></i>Penjemputan Aktif 
                <span class="badge bg-info ms-2">{{ $activePickups->count() }} Pesanan</span>
            </h6>
        </div>
        <div class="card-body">
            @if($activePickups->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Resi</th>
                            <th>Pengirim</th>
                            <th>Alamat Penjemputan</th>
                            <th>Kurir</th>
                            <th>Tipe</th>
                            <th>Status Penjemputan</th>
                            <th>Last Update</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
@foreach($activePickups as $pickup)
@php
    // Hitung hanya untuk pickup customer
    $pickedUpCount = 0;
    $lastTracking = \App\Models\ShipmentTracking::where('shipment_id', $pickup->id)
        ->orderBy('tracked_at', 'desc')
        ->first();
    
    // Tentukan tipe
    $isPickupCustomer = ($pickup->delivery_type == 'pickup');
    $tipePenjemputan = $isPickupCustomer ? '🏠 Pickup Customer' : '📦 Dropoff Cabang';
    
    // Hitung picked_up count HANYA untuk pickup customer
    if ($isPickupCustomer) {
        $pickedUpCount = \App\Models\ShipmentTracking::where('shipment_id', $pickup->id)
            ->where('status', 'picked_up')
            ->count();
    }
    
    // Tentukan status berdasarkan tipe
    if ($isPickupCustomer) {
        // Untuk Pickup Customer
        if ($pickedUpCount >= 3) {
            $statusBadge = '<span class="badge bg-success">✓ Sudah Dijemput (' . $pickedUpCount . '/3)</span>';
        } else {
            $statusBadge = '<span class="badge bg-warning">🔄 Proses Penjemputan (' . $pickedUpCount . '/3)</span>';
        }
    } else {
        // Untuk Dropoff Cabang - status berdasarkan tracking
        $lastStatus = $lastTracking->status ?? null;
        
        if ($lastStatus == 'picked_up' || $lastStatus == 'sorted' || $lastStatus == 'processing') {
            $statusBadge = '<span class="badge bg-info">📦 Sudah di Cabang, Menunggu Diproses</span>';
        } elseif ($lastStatus == 'in_transit') {
            $statusBadge = '<span class="badge bg-primary">🚚 Sedang Dikirim</span>';
        } elseif ($lastStatus == 'delivered') {
            $statusBadge = '<span class="badge bg-success">✅ Telah Diterima</span>';
        } else {
            // Dropoff baru masuk cabang, belum diproses
            $statusBadge = '<span class="badge bg-secondary">📦 Menunggu Proses Sorting</span>';
        }
    }
@endphp
<tr>
    <td><strong>{{ $pickup->tracking_number }}</strong></td>
    <td>{{ $pickup->sender_name }}</td>
    <td>{{ Str::limit($pickup->sender_address, 40) }}</td>
    <td>
        @php
            $courierName = '-';
            if ($pickup->pickup_by_courier_id) {
                $courier = \App\Models\User::find($pickup->pickup_by_courier_id);
                $courierName = $courier->name ?? '-';
            }
        @endphp
        {{ $courierName }}  <!-- ← INI YANG KURANG! -->
    </td>
    <td>{{ $tipePenjemputan }}</td>
    <td>{!! $statusBadge !!}</td>
    <td>
        @if($lastTracking)
            {{ \Carbon\Carbon::parse($lastTracking->tracked_at)->format('d/m/Y H:i') }}
        @else
            {{ $pickup->updated_at->format('d/m/Y H:i') }}
        @endif
    </td>
    <td>
        <a href="{{ route('admin.administrasi.paket.detail', $pickup->id) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">
            <i class="fas fa-eye me-1"></i>
        </a>
    </td>
</tr>
@endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">Tidak ada penjemputan aktif untuk branch ini.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function assignPickupCourier(id) {
    const courierId = $('#pickup_courier_' + id).val();
    if (!courierId) {
        Swal.fire('Peringatan', 'Pilih kurir terlebih dahulu', 'warning');
        return;
    }
    
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin akan menugaskan kurir ini untuk penjemputan?',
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
                    type: 'pickup'
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Berhasil!', 'Kurir penjemputan berhasil ditugaskan', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal!', response.message || 'Terjadi kesalahan', 'error');
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Terjadi kesalahan';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.status === 419) {
                        errorMsg = 'Session expired. Refresh halaman.';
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