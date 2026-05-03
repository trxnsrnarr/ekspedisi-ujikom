@extends('admin.layouts.app')

@section('title', 'Daftar Penjemputan Saya')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold"><i class="fas fa-box-open text-danger me-2"></i> Daftar Penjemputan Saya</h4>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-0 pt-4">
            <h6 class="fw-bold text-danger"><i class="fas fa-clock me-2"></i> Paket Penjemputan Saya</h6>
        </div>
        <div class="card-body">
            @forelse($paketList as $paket)
            @php
                $trackings = \App\Models\ShipmentTracking::where('shipment_id', $paket->id)
                    ->orderBy('tracked_at', 'asc')
                    ->get();
                
                $latestPhoto = \App\Models\ShipmentTracking::where('shipment_id', $paket->id)
                    ->whereNotNull('photo')
                    ->orderBy('tracked_at', 'desc')
                    ->first();
                
                $lastTracking = $trackings->last();
                $pickedUpCount = $trackings->where('status', 'picked_up')->count();
                
                $statusText = 'Menunggu';
                $badgeClass = 'bg-warning text-dark';
                
                 if ($lastTracking) {
                    if ($lastTracking->status == 'picked_up') {
                        if ($pickedUpCount == 1) {
                            $statusText = '🚗 Menuju Lokasi';
                            $badgeClass = 'bg-info text-dark';
                        } elseif ($pickedUpCount == 2) {
                            $statusText = '📦 Barang Dijemput';
                            $badgeClass = 'bg-success text-white';
                        } elseif ($pickedUpCount >= 3) {
                            $statusText = '🏢 Menuju Cabang';
                            $badgeClass = 'bg-primary text-white';
                        }
                    } elseif ($lastTracking->status == 'in_transit') {
                        $statusText = '🚚 Dalam Perjalanan';
                        $badgeClass = 'bg-primary text-white';
                    } elseif ($lastTracking->status == 'arrived_at_branch') {
                        $statusText = '🏢 Tiba di Cabang';
                        $badgeClass = 'bg-purple text-white';
                    } elseif ($lastTracking->status == 'delivered') {
                        $statusText = '✅ Selesai';
                        $badgeClass = 'bg-success text-white';
                    }
                }
            @endphp
            <div class="border rounded-3 p-3 mb-3">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <strong class="fs-6 mb-0">{{ $paket->tracking_number }}</strong>
                            <span class="badge {{ $badgeClass }} rounded-pill px-2 py-1">
                                {{ $statusText }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">
                            <i class="fas fa-user me-1"></i> {{ $paket->sender_name }}
                        </small>
                        <small class="text-muted d-block">
                            <i class="fas fa-map-marker-alt me-1"></i> {{ $paket->sender_address }}
                        </small>
                    </div>
                    <div class="col-md-3">
                        @if($latestPhoto && $latestPhoto->photo)
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ asset('storage/' . $latestPhoto->photo) }}" 
                                     class="rounded border" 
                                     style="max-height: 60px; width: auto; cursor: pointer;"
                                     onclick="previewImage('{{ asset('storage/' . $latestPhoto->photo) }}')"
                                     title="Foto terbaru: {{ $latestPhoto->description ?? $latestPhoto->status }}">
                                <small class="text-muted">Foto terbaru</small>
                            </div>
                        @else
                            <small class="text-muted">
                                <i class="fas fa-image me-1"></i> Belum ada foto
                            </small>
                        @endif
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="{{ route('admin.paket.detail', $paket->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 py-1" style="min-width: 85px;">
                            <i class="fas fa-eye me-1"></i> Detail
                        </a>
                    </div>
                </div>
                
                @if($trackings->count() > 0)
                <div class="mt-2 pt-2 border-top">
                    <small class="text-muted">Proses terakhir:</small>
                    <div class="mt-1">
                        <span class="badge bg-light text-dark rounded-pill">
                            @if($lastTracking->status == 'picked_up')
                                @if($pickedUpCount == 1) 🚗 Menuju Lokasi
                                @elseif($pickedUpCount == 2) 📦 Barang Dijemput
                                @elseif($pickedUpCount >= 3) 🏢 Menuju Cabang
                                @endif
                            @else
                                {{ ucfirst(str_replace('_', ' ', $lastTracking->status)) }}
                            @endif
                        </span>
                        <small class="text-muted ms-2">
                            <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($lastTracking->tracked_at)->format('d/m/Y H:i') }}
                        </small>
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                <p>Tidak ada paket penjemputan</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

<style>
.bg-purple { background-color: #9333ea; }
.btn-danger {
    background-color: #e60012 !important;
    border-color: #e60012 !important;
}
.btn-danger:hover {
    background-color: #cc0010 !important;
    border-color: #cc0010 !important;
}
.btn-outline-danger {
    border-color: #e60012 !important;
    color: #e60012 !important;
}
.btn-outline-danger:hover {
    background-color: #e60012 !important;
    color: white !important;
}
.rounded-pill {
    border-radius: 50px !important;
}
.text-danger {
    color: #e60012 !important;
}
</style>