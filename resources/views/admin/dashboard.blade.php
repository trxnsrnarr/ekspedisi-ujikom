@extends('admin.layouts.app')

@section('title', 'Dashboard')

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
    .order-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
    }
    .order-card:hover {
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-badge.status-pending { background: #fed7aa; color: #f59e0b; }
    .status-badge.status-picked_up { background: #dbeafe; color: #3b82f6; }
    .status-badge.status-in_transit { background: #e9d5ff; color: #8b5cf6; }
    .status-badge.status-delivered { background: #d1fae5; color: #10b981; }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-tachometer-alt me-2 text-danger"></i>Dashboard</h4>
            <p class="text-muted">Selamat datang, {{ Auth::guard('admin')->user()->name }}</p>
        </div>
        <div>
            <span class="badge bg-danger rounded-pill px-3 py-2">
                <i class="fas fa-calendar-alt me-1"></i> {{ date('d F Y') }}
            </span>
        </div>
    </div>

    <!-- ============================================= -->
    <!-- ADMIN & MANAGER STATS -->
    <!-- ============================================= -->
    @if(in_array($role, ['admin', 'manager']))
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Pengiriman</p>
                        <h3 class="fw-bold">{{ number_format($stats['total_shipments'] ?? 0) }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-box fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pendapatan</p>
                        <h3 class="fw-bold">Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-money-bill-wave fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Dalam Proses</p>
                        <h3 class="fw-bold">{{ number_format($stats['active_shipments'] ?? 0) }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-truck fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Customers</p>
                        <h3 class="fw-bold">{{ number_format($stats['total_customers'] ?? 0) }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-users fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ============================================= -->
    <!-- CASHIER STATS -->
    <!-- ============================================= -->
    @if($role == 'cashier')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pending Payment</p>
                        <h3 class="fw-bold">{{ $stats['pending_payments'] ?? 0 }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pembayaran Hari Ini</p>
                        <h3 class="fw-bold">{{ $stats['today_payments'] ?? 0 }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Revenue Hari Ini</p>
                        <h3 class="fw-bold">Rp {{ number_format($stats['total_revenue_today'] ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-money-bill-wave fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ============================================= -->
    <!-- COURIER SECTION -->
    <!-- ============================================= -->
    @if($role == 'courier')
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Penjemputan Saya</p>
                        <h3 class="fw-bold text-success">{{ $stats['penjemputan_saya'] ?? 0 }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-box-open fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pengiriman Saya</p>
                        <h3 class="fw-bold text-info">{{ $stats['pengiriman_saya'] ?? 0 }}</h3>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-truck fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Penjemputan Saya -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0"><i class="fas fa-box-open text-warning me-2"></i> Daftar Penjemputan Saya</h6>
                    <a href="{{ route('admin.penjemputan.saya') }}" class="btn btn-sm btn-outline-danger rounded-pill">
                        <i class="fas fa-eye me-1"></i> Lihat Semua
                    </a>
                </div>
                <div style="max-height: 350px; overflow-y: auto;">
                    @forelse($myPickups as $pickup)
                    <div class="order-card">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                    <strong class="fs-6">{{ $pickup->tracking_number }}</strong>
                                    <span class="status-badge status-{{ $pickup->status }}">{{ ucfirst($pickup->status) }}</span>
                                </div>
                                <div class="small text-muted">
                                    <i class="fas fa-user me-1"></i> {{ $pickup->sender_name }}<br>
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $pickup->sender_address }}
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <a href="{{ route('admin.paket.detail', $pickup->id) }}" class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Belum ada penjemputan yang ditugaskan
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pengiriman Saya -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0"><i class="fas fa-truck text-primary me-2"></i> Daftar Pengiriman Saya</h6>
                    <a href="{{ route('admin.pengiriman.saya') }}" class="btn btn-sm btn-outline-danger rounded-pill">
                        <i class="fas fa-eye me-1"></i> Lihat Semua
                    </a>
                </div>
                <div style="max-height: 350px; overflow-y: auto;">
                    @forelse($myDeliveries as $delivery)
                    <div class="order-card">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                    <strong class="fs-6">{{ $delivery->tracking_number }}</strong>
                                    <span class="status-badge status-{{ $delivery->status }}">{{ ucfirst(str_replace('_', ' ', $delivery->status)) }}</span>
                                </div>
                                <div class="small text-muted">
                                    <i class="fas fa-user me-1"></i> {{ $delivery->receiver_name }}<br>
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $delivery->receiver_address }}
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <a href="{{ route('admin.paket.detail', $delivery->id) }}" class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Belum ada pengiriman yang ditugaskan
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Selesai -->
    <div class="stat-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6><i class="fas fa-history me-2"></i> Riwayat Selesai</h6>
            <a href="{{ route('admin.riwayat.pengiriman') }}" class="btn btn-sm btn-outline-danger">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>No. Resi</th><th>Penerima</th><th>Alamat</th><th>Selesai</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($completedDeliveries as $delivery)
                    <tr>
                        <td><strong>{{ $delivery->tracking_number }}</strong></td>
                        <td>{{ $delivery->receiver_name }}</td>
                        <td>{{ Str::limit($delivery->receiver_address, 30) }}</td>
                        <td>{{ $delivery->actual_delivery_date ? \Carbon\Carbon::parse($delivery->actual_delivery_date)->format('d/m/Y') : '-' }}</td>
                        <td><a href="{{ route('admin.paket.detail', $delivery->id) }}" class="btn btn-sm btn-outline-danger"><i class="fas fa-eye"></i></a></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>Belum ada riwayat</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- ============================================= -->
    <!-- RECENT SHIPMENTS (Admin, Manager, Cashier) -->
    <!-- ============================================= -->
    @if(in_array($role, ['admin', 'manager', 'cashier']) && isset($recentShipments))
    <div class="stat-card mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0"><i class="fas fa-clock me-2 text-danger"></i> Data Terbaru</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>No. Resi</th><th>Pengirim</th><th>Penerima</th><th>Rute</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($recentShipments as $shipment)
                    <tr>
                        <td><strong>{{ $shipment->tracking_number }}</strong></td>
                        <td>{{ $shipment->sender_name ?? '-' }}</td>
                        <td>{{ $shipment->receiver_name ?? '-' }}</td>
                        <td>{{ $shipment->originBranch->city ?? '-' }} → {{ $shipment->destinationBranch->city ?? '-' }}</td>
                        <td><span class="badge bg-{{ $shipment->status == 'delivered' ? 'success' : 'warning' }} rounded-pill">{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</span></td>
                        <td>{{ $shipment->created_at->format('d/m/Y') }}</td>
                        <td><a href="{{ route('admin.cashier.paket.detail', $shipment->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-eye"></i></a></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">Belum ada pengiriman</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
@if(in_array($role, ['admin', 'manager']))
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let shipmentChart = null;
function loadChart() {
    $.ajax({
        url: '{{ route("admin.chart.data") }}',
        method: 'GET',
        data: { period: 'week' },
        success: function(data) {
            if (shipmentChart) shipmentChart.destroy();
            const ctx = document.getElementById('shipmentChart').getContext('2d');
            shipmentChart = new Chart(ctx, {
                type: 'line',
                data: { 
                    labels: data.labels, 
                    datasets: [{ 
                        label: 'Jumlah Pengiriman', 
                        data: data.values, 
                        borderColor: '#e60012', 
                        backgroundColor: 'rgba(230,0,18,0.05)', 
                        fill: true, 
                        tension: 0.4,
                        pointBackgroundColor: '#e60012',
                        pointBorderColor: '#fff',
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }] 
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' }
                    }
                }
            });
        }
    });
}
$(document).ready(function() {
    loadChart();
    const ctx2 = document.getElementById('statusChart')?.getContext('2d');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: { 
                labels: {!! json_encode($statusCounts->pluck('status')->map(function($s) { return ucfirst(str_replace('_', ' ', $s)); }) ?? []) !!}, 
                datasets: [{ 
                    data: {!! json_encode($statusCounts->pluck('total') ?? []) !!}, 
                    backgroundColor: ['#f59e0b', '#3b82f6', '#e60012', '#10b981', '#9333ea', '#6c757d'], 
                    borderWidth: 0 
                }] 
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { position: 'bottom' } } }
        });
    }
});
</script>
@endif
@endpush