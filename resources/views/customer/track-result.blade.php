{{-- resources/views/customer/track-result.blade.php --}}
@extends('layouts.customer')

@section('title', 'Hasil Lacak Resi - Ekspedisi Online')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-search text-primary-custom"></i> Hasil Lacak Resi</h5>
            <a href="{{ route('customer.dashboard') }}" class="btn btn-sm btn-primary-custom">Kembali</a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h6><i class="fas fa-truck"></i> Informasi Pengiriman</h6>
                            <hr>
                            <p><strong>No. Resi:</strong> {{ $shipment->tracking_number }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-{{ $shipment->status == 'delivered' ? 'success' : ($shipment->status == 'pending' ? 'warning' : 'info') }}">
                                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                                </span>
                            </p>
                            <p><strong>Tanggal Kirim:</strong> {{ date('d/m/Y', strtotime($shipment->shipment_date)) }}</p>
                            <p><strong>Estimasi Sampai:</strong> {{ $shipment->estimated_delivery_date ? date('d/m/Y', strtotime($shipment->estimated_delivery_date)) : '-' }}</p>
                            <p><strong>Berat:</strong> {{ $shipment->total_weight }} kg</p>
                            <p><strong>Total Harga:</strong> Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h6><i class="fas fa-map-marker-alt"></i> Rute Pengiriman</h6>
                            <hr>
                            <p><strong>Dari (Cabang Asal):</strong> {{ $shipment->originBranch->name ?? '-' }}<br>
                            <small>{{ $shipment->originBranch->city ?? '-' }}</small></p>
                            <p><strong>Tujuan (Cabang Tujuan):</strong> {{ $shipment->destinationBranch->name ?? '-' }}<br>
                            <small>{{ $shipment->destinationBranch->city ?? '-' }}</small></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h6><i class="fas fa-clock"></i> Riwayat Pelacakan</h6>
                    <hr>
                    <div class="timeline">
                        @forelse($shipment->trackings as $tracking)
                        <div class="timeline-item">
                            <div class="timeline-icon">
                                @if($tracking->status == 'delivered')
                                    <i class="fas fa-check-circle text-success"></i>
                                @elseif($tracking->status == 'picked_up')
                                    <i class="fas fa-box-open text-primary"></i>
                                @elseif($tracking->status == 'in_transit')
                                    <i class="fas fa-truck text-warning"></i>
                                @else
                                    <i class="fas fa-circle text-muted"></i>
                                @endif
                            </div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ ucfirst(str_replace('_', ' ', $tracking->status)) }}</strong>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($tracking->tracked_at)->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">{{ $tracking->description }}</p>
                                <small class="text-muted">{{ $tracking->location }}</small>
                            </div>
                        </div>
                        @empty
                        <p class="text-muted">Belum ada riwayat tracking</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline-item {
    position: relative;
    padding-bottom: 25px;
    border-left: 2px solid #dee2e6;
    margin-left: 20px;
}
.timeline-icon {
    position: absolute;
    left: -32px;
    background: white;
    padding: 5px;
    border-radius: 50%;
}
.timeline-content {
    padding-left: 20px;
}
</style>
@endsection