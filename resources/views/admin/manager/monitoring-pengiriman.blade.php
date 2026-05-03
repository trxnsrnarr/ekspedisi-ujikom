@extends('admin.layouts.app')

@section('title', 'Monitoring Pengiriman')

@section('content')
<style>
    .status-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }
    .status-pending { background: #fed7aa; color: #f59e0b; }
    .status-picked_up { background: #dbeafe; color: #3b82f6; }
    .status-in_transit { background: #e9d5ff; color: #8b5cf6; }
    .status-arrived_at_branch { background: #cffafe; color: #06b6d4; }
    .status-out_for_delivery { background: #fee2e2; color: #ef4444; }
    .status-delivered { background: #d1fae5; color: #059669; }
    .status-cancelled { background: #f3f4f6; color: #6b7280; }
    
    .filter-card {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border: 1px solid #eef2f6;
    }

    .filter-card .form-label {
        font-size: 11px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-size: 12px;
        padding: 6px 10px;
        transition: all 0.2s ease;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #e60012;
        box-shadow: 0 0 0 3px rgba(230, 0, 18, 0.1);
    }

    .filter-card .btn-sm {
        font-size: 12px;
        font-weight: 500;
        padding: 6px 14px;
    }

    .filter-card .btn-danger {
        background: #e60012;
        border: none;
    }

    .filter-card .btn-danger:hover {
        background: #cc0010;
        transform: translateY(-1px);
    }

    .filter-card .btn-success {
        background: #059669;
        border: none;
    }

    .filter-card .btn-success:hover {
        background: #047857;
        transform: translateY(-1px);
    }

    .filter-card .btn-outline-secondary {
        border: 1px solid #cbd5e1;
        color: #475569;
    }

    .filter-card .btn-outline-secondary:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        transform: translateY(-1px);
    }

    .filter-card .btn-sm {
        transition: all 0.2s ease;
    }

    .filter-card .btn-sm:active {
        transform: translateY(0);
    }
    
    /* Style untuk tabel */
    .table-monitoring {
        font-size: 15px;
    }
    
    .table-monitoring thead th {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 10px 8px;
        background: #f8fafc;
        color: #475569;
    }
    
    .table-monitoring tbody td {
        padding: 10px 8px;
        vertical-align: middle;
    }
    
    .table-monitoring .tracking-number {
        font-weight: 700;
        font-size: 12px;
        color: #e60012;
    }
    
    .table-monitoring .small-text {
        font-size: 10px;
    }
    
    .table-monitoring .btn-sm {
        padding: 4px 8px;
        font-size: 11px;
    }
    
    .table-monitoring .fw-bold {
        font-weight: 600 !important;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-truck me-2 text-danger"></i>Monitoring Pengiriman</h4>
            <p class="text-muted small">Pantau semua pengiriman cabang Anda</p>
        </div>
        <div>
            <a href="{{ route('admin.export.shipments') }}" class="btn btn-success btn-sm rounded-pill">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.monitoring') }}" id="filterForm">
            <div class="row g-3">
                <div class="col-md-12">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small mb-1">
                                <i class="fas fa-search me-1 text-danger"></i> No. Resi
                            </label>
                            <input type="text" name="search" class="form-control form-control-sm" 
                                placeholder="Cari No. Resi..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small mb-1">
                                <i class="fas fa-tag me-1 text-danger"></i> Status
                            </label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Menunggu</option>
                                <option value="picked_up" {{ request('status') == 'picked_up' ? 'selected' : '' }}>📦 Dijemput</option>
                                <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>🚚 Dalam Perjalanan</option>
                                <option value="arrived_at_branch" {{ request('status') == 'arrived_at_branch' ? 'selected' : '' }}>🏢 Tiba di Cabang</option>
                                <option value="out_for_delivery" {{ request('status') == 'out_for_delivery' ? 'selected' : '' }}>🚛 Sedang Dikirim</option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>✅ Selesai</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>❌ Dibatalkan</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small mb-1">
                                <i class="fas fa-calendar-alt me-1 text-danger"></i> Dari Tanggal
                            </label>
                            <input type="date" name="from_date" class="form-control form-control-sm" 
                                value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small mb-1">
                                <i class="fas fa-calendar-check me-1 text-danger"></i> Sampai Tanggal
                            </label>
                            <input type="date" name="to_date" class="form-control form-control-sm" 
                                value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3" title="Filter">
                                    <i class="fas fa-search me-1"></i> Filter
                                </button>
                                <a href="{{ route('admin.monitoring') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                    <i class="fas fa-undo-alt me-1"></i> Reset
                                </a>
                                <a href="{{ route('admin.export.shipments') }}?{{ http_build_query(request()->except('page')) }}" 
                                   class="btn btn-success btn-sm rounded-pill px-3">
                                    <i class="fas fa-file-excel me-1"></i> Export
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-2">
            <h6 class="mb-0 fw-bold small"><i class="fas fa-list me-2 text-danger"></i>Daftar Pengiriman</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 table-monitoring">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 5%">No</th>
                            <th>No. Resi</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Rute</th>
                            <th class="text-center">Berat</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                            <th>Kurir</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $index => $shipment)
                        <tr>
                            <td class="text-center text-muted">{{ $shipments->firstItem() + $index }}</td>
                            <td>
                                <span class="tracking-number">{{ $shipment->tracking_number }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($shipment->sender_name, 20) }}</div>
                                <small class="text-muted small-text">{{ $shipment->sender_phone }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($shipment->receiver_name, 20) }}</div>
                                <small class="text-muted small-text">{{ $shipment->receiver_phone }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark fw-normal">
                                    <i class="fas fa-arrow-right text-danger me-1"></i>
                                    {{ $shipment->originBranch->city ?? '-' }} → {{ $shipment->destinationBranch->city ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">{{ $shipment->total_weight }} kg</td>
                            <td class="text-end text-danger fw-semibold">Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</td>
                            <td>
                                <div class="text-center">
                                    <span class="status-badge status-{{ $shipment->status }}">
                                        @php
                                            $statusText = [
                                                'pending' => 'Menunggu',
                                                'picked_up' => 'Dijemput',
                                                'in_transit' => 'Perjalanan',
                                                'arrived_at_branch' => 'Tiba Cabang',
                                                'out_for_delivery' => 'Dikirim',
                                                'delivered' => 'Selesai',
                                                'cancelled' => 'Dibatalkan',
                                            ];
                                        @endphp
                                        {{ $statusText[$shipment->status] ?? $shipment->status }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                @if($shipment->courier)
                                    <span class="small">{{ $shipment->courier->name }}</span>
                                @else
                                    <span class="text-muted small-text">-</span>
                                @endif
                            </td>
                            <td class="text-center small-text">{{ $shipment->created_at->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.manager.paket.detail', $shipment->id) }}" 
                                   class="btn btn-outline-danger btn-sm rounded-pill" 
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada data pengiriman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3 pe-3 pb-3">
                {{ $shipments->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<script>
// Auto submit ketika filter berubah (opsional)
// $('#filterForm select, #filterForm input[type="date"]').on('change', function() {
//     $('#filterForm').submit();
// });
</script>
@endsection