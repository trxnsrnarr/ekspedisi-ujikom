@extends('admin.layouts.app')

@section('title', 'Tracking Pengiriman')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <br><br>
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-danger"></i>Daftar Pengiriman</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="trackingTable">
                    <thead class="table-light">
                        <tr>
                            <th>No. Resi</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Rute</th>
                            <th>Status</th>
                            <th>Kurir</th>
                            <th>Last Update</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                        <tr>
                            <!-- No. Resi -->
                            <td><strong>{{ $shipment->tracking_number ?? '-' }}</strong></td>
                            
                            <!-- Pengirim -->
                            <td>{{ $shipment->sender_name ?? '-' }}</td>
                            
                            <!-- Penerima -->
                            <td>{{ $shipment->receiver_name ?? '-' }}</td>
                            
                            <!-- Rute -->
                            <td>
                                {{ $shipment->originBranch->city ?? '?' }} → {{ $shipment->destinationBranch->city ?? '?' }}
                            </td>
                            
                            <!-- Status -->
                            <td>
                                @php
                                    $statusClass = match($shipment->status) {
                                        'pending' => 'status-pending',
                                        'picked_up' => 'status-picked_up',
                                        'in_transit' => 'status-in_transit',
                                        'arrived_at_branch' => 'status-arrived_at_branch',
                                        'out_for_delivery' => 'status-out_for_delivery',
                                        'delivered' => 'status-delivered',
                                        'cancelled' => 'status-cancelled',
                                        default => 'status-pending'
                                    };
                                    $statusText = match($shipment->status) {
                                        'pending' => 'Menunggu',
                                        'picked_up' => 'Dijemput',
                                        'in_transit' => 'Dalam Perjalanan',
                                        'arrived_at_branch' => 'Tiba di Cabang',
                                        'out_for_delivery' => 'Sedang Dikirim',
                                        'delivered' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                        default => ucfirst(str_replace('_', ' ', $shipment->status))
                                    };
                                @endphp
                                <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            
                            <!-- Kurir -->
                            <td>
                                @if($shipment->status == 'delivered')
                                    -
                                @elseif($shipment->courier_id)
                                    {{ $shipment->courier->name ?? '-' }}
                                @elseif($shipment->pickup_by_courier_id)
                                    {{ $shipment->pickupCourier->name ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            
                            <!-- Last Update -->
                            <td>{{ $shipment->updated_at ? $shipment->updated_at->format('d/m/Y H:i') : '-' }}</td>
                            
<!-- Aksi -->
<td>
    <div class="d-flex gap-2">
        <a href="{{ url('/admin/administrasi/paket/' . $shipment->id) }}" class="btn btn-sm btn-danger rounded-pill" title="Detail">
            <i class="fas fa-eye"></i>
        </a>
        @if(in_array($shipment->status, ['pending', 'picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery']))
            <a href="{{ url('/admin/administrasi/paket/' . $shipment->id . '/tracking') }}" class="btn btn-sm btn-info rounded-pill text-white" title="Update Tracking" style="background: #06b6d4; border: none;">
                <i class="fas fa-truck"></i>
            </a>
        @endif
        @if($shipment->payment_status != 'paid')
            <button onclick="confirmPayment({{ $shipment->id }})" class="btn btn-sm btn-success rounded-pill" title="Konfirmasi Pembayaran">
                <i class="fas fa-money-bill-wave"></i>
            </button>
        @endif
    </div>
</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                Belum ada data pengiriman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
                {{ $shipments->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<style>
.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}
.status-pending { background: #fed7aa; color: #f59e0b; }
.status-picked_up { background: #dbeafe; color: #3b82f6; }
.status-in_transit { background: #e9d5ff; color: #8b5cf6; }
.status-arrived_at_branch { background: #cffafe; color: #06b6d4; }
.status-out_for_delivery { background: #fee2e2; color: #ef4444; }
.status-delivered { background: #d1fae5; color: #059669; }
.status-cancelled { background: #f3f4f6; color: #6b7280; }

.btn-edit {
    background: #f59e0b;
    color: white;
    border: none;
}
.btn-edit:hover {
    background: #d97706;
    transform: translateY(-1px);
    color: white;
}

.btn-info {
    background: #06b6d4;
    color: white;
    border: none;
}
.btn-info:hover {
    background: #0891b2;
    color: white;
}
</style>

<script>
$('#searchForm').on('submit', function(e) {
    e.preventDefault();
    const search = $('#searchTracking').val();
    const status = $('#filterStatus').val();
    
    // Buat URL dengan parameter
    let url = '{{ route("admin.tracking") }}?';
    if (search) url += 'search=' + encodeURIComponent(search);
    if (status) {
        if (search) url += '&';
        url += 'status=' + encodeURIComponent(status);
    }
    
    window.location.href = url;
});

// Biar input tetap terisi setelah reload
$(document).ready(function() {
    // Ambil parameter dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const searchValue = urlParams.get('search');
    const statusValue = urlParams.get('status');
    
    if (searchValue) {
        $('#searchTracking').val(searchValue);
    }
    if (statusValue) {
        $('#filterStatus').val(statusValue);
    }
});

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