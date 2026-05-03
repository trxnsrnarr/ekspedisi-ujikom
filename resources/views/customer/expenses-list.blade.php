@extends('layouts.app')

@section('title', $title ?? 'Pengeluaran Saya')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">{{ $title ?? 'Riwayat Pengeluaran' }}</h4>
            <p class="text-muted mb-0">{{ $subtitle ?? 'Daftar pengiriman yang sudah diproses' }}</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-danger rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- CARD TOTAL BELANJA -->
    @php
        $totalExpense = 0;
        $processedCount = 0;
        $pendingCount = 0;
        $cancelledCount = 0;
        $cancelRequestCount = 0;
        
        // Status yang TIDAK dihitung (pending, cancelled, cancel_request)
        $excludedStatuses = ['pending', 'cancelled', 'cancel_request', 'cancellation_requested'];
        
        foreach($shipments as $s) {
            $latestTracking = $s->trackings()->orderBy('tracked_at', 'desc')->first();
            $displayStatus = $latestTracking ? $latestTracking->status : $s->status;
            
            if (!in_array($displayStatus, $excludedStatuses)) {
                $totalExpense += $s->total_price;
                $processedCount++;
            }
            
            // Hitung statistik masing-masing status
            if ($displayStatus == 'pending') {
                $pendingCount++;
            } elseif ($displayStatus == 'cancelled') {
                $cancelledCount++;
            } elseif (in_array($displayStatus, ['cancel_request', 'cancellation_requested'])) {
                $cancelRequestCount++;
            }
        }
    @endphp
    
    <div class="total-card">
        <div class="row align-items-center">
            <div class="col-8">
                <div class="total-label">TOTAL BELANJA (SUDAH DIPROSES)</div>
                <div class="total-amount">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
                <div class="small opacity-75 mt-2">
                    <i class="fas fa-box me-1"></i> {{ $shipments->total() }} total pengiriman
                    <span class="badge-proses">
                        <i class="fas fa-check-circle"></i> {{ $processedCount }} transaksi diproses
                    </span>
                </div>
            </div>
            <div class="col-4 text-end">
                <i class="fas fa-money-bill-wave fa-4x opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- DAFTAR PENGIRIMAN -->
    @if($shipments->count() > 0)
        <div class="card">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-list me-2 text-primary-custom"></i> Daftar Pengiriman
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Resi</th>
                                <th>Asal</th>
                                <th>Tujuan</th>
                                <th>Berat</th>
                                <th>Tanggal Kirim</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalDisplay = 0;
                            @endphp
                            @foreach($shipments as $s)
                            @php
                                $latestTracking = $s->trackings()->orderBy('tracked_at', 'desc')->first();
                                $displayStatus = $latestTracking ? $latestTracking->status : $s->status;
                                
                                $statusText = [
                                    'pending' => 'Menunggu',
                                    'picked_up' => 'Diambil',
                                    'in_transit' => 'Dalam Perjalanan',
                                    'arrived_at_branch' => 'Tiba di Cabang',
                                    'out_for_delivery' => 'Sedang Dikirim',
                                    'delivered' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                    'cancel_request' => 'Pengajuan Batal',
                                    'cancellation_requested' => 'Pengajuan Batal'
                                ];
                                
                                $excludedStatuses = ['pending', 'cancelled', 'cancel_request', 'cancellation_requested'];
                                $isProcessed = !in_array($displayStatus, $excludedStatuses);
                                
                                if ($isProcessed) {
                                    $totalDisplay += $s->total_price;
                                }
                                
                                $canViewDetail = !in_array($displayStatus, ['cancelled', 'cancel_request', 'cancellation_requested']);
                            @endphp
                            <tr>
                                <td><strong>{{ $s->tracking_number }}</strong></td>
                                <td>{{ $s->originBranch->city ?? '-' }}</td>
                                <td>{{ $s->destinationBranch->city ?? '-' }}</td>
                                <td>{{ $s->total_weight }} kg</td>
                                <td>{{ date('d/m/Y', strtotime($s->shipment_date)) }}</td>
                                <td>
                                    <span class="fw-bold {{ $isProcessed ? 'text-danger' : 'text-muted' }}">
                                        Rp {{ number_format($s->total_price, 0, ',', '.') }}
                                    </span>
                                    @if(!$isProcessed)
                                        <br><small class="text-muted">(belum diproses / dibatalkan)</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $displayStatus == 'cancel_request' ? 'cancelled' : $displayStatus }}">
                                        {{ $statusText[$displayStatus] ?? $displayStatus }}
                                    </span>
                                    @if($latestTracking && $displayStatus != 'pending')
                                        <br><small class="text-muted">{{ \Carbon\Carbon::parse($latestTracking->tracked_at)->format('d/m/Y H:i') }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($canViewDetail)
                                        <a href="{{ route('customer.shipment.detail', $s->id) }}" class="btn btn-sm btn-danger">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled style="opacity: 0.5; cursor: not-allowed;">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="5" class="text-end">TOTAL YANG SUDAH DIPROSES:</th>
                                <th class="text-danger fw-bold">Rp {{ number_format($totalDisplay, 0, ',', '.') }}</th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            {{ $shipments->links() }}
        </div>
        
        <!-- Catatan tambahan -->
        <div class="alert alert-light mt-3 border">
            <i class="fas fa-chart-line text-primary-custom me-2"></i>
            <strong>Ringkasan:</strong>
            <ul class="mb-0 mt-2">
                <li>✅ Total pengeluaran yang sudah diproses: <strong class="text-danger">Rp {{ number_format($totalDisplay, 0, ',', '.') }}</strong></li>
                <li>⏳ Pengiriman menunggu (pending): <strong>{{ $pendingCount }}</strong> transaksi</li>
                <li>📝 Pengajuan pembatalan: <strong>{{ $cancelRequestCount }}</strong> transaksi</li>
                <li>❌ Pengiriman dibatalkan (cancelled): <strong>{{ $cancelledCount }}</strong> transaksi</li>
            </ul>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p>Belum ada data pengeluaran.</p>
                <p class="small text-muted">Pengeluaran akan muncul setelah pengiriman diproses</p>
                <a href="{{ route('customer.single-order') }}" class="btn btn-primary-custom mt-3">
                    <i class="fas fa-paper-plane"></i> Kirim Barang Sekarang
                </a>
            </div>
        </div>
    @endif
</div>

<style>
/* Additional styles for expenses page */
.total-card {
    background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    color: white;
}
.total-amount {
    font-size: 3rem;
    font-weight: 800;
    margin: 10px 0;
}
.total-label {
    font-size: 14px;
    opacity: 0.8;
    letter-spacing: 1px;
}
.badge-proses {
    background: #ffc107;
    color: #000;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 20px;
    margin-left: 8px;
}
.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}
.status-pending { background: #ffc107; color: #000; }
.status-picked_up { background: #17a2b8; color: #fff; }
.status-in_transit { background: #007bff; color: #fff; }
.status-arrived_at_branch { background: #6c757d; color: #fff; }
.status-out_for_delivery { background: #fd7e14; color: #fff; }
.status-delivered { background: #28a745; color: #fff; }
.status-cancelled { background: #dc3545; color: #fff; }
.card {
    border-radius: 12px;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.btn-primary-custom {
    background-color: #e60012;
    border: none;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
}
.btn-primary-custom:hover {
    background-color: #cc0010;
    color: white;
}
@media (max-width: 768px) {
    .total-amount {
        font-size: 2rem;
    }
    .table-responsive {
        font-size: 12px;
    }
}
</style>
@endsection