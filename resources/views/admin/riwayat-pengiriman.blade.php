@extends('admin.layouts.app')

@section('title', 'Riwayat Pengiriman')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold"><i class="fas fa-history text-danger me-2"></i> Riwayat Pengiriman</h4>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
            
            <h6 class="fw-bold text-danger mb-0">
                <i class="fas fa-truck me-2"></i> Riwayat Pengiriman Selesai
            </h6>

            <a href="{{ route('admin.export.pengiriman') }}" 
            class="btn btn-success btn-sm rounded-pill px-3">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>

        </div>
        <div class="card-body">
            @forelse($paketList as $paket)
            <div class="border rounded-3 p-3 mb-3">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <strong class="fs-6">{{ $paket->tracking_number }}</strong>
                        <span class="badge bg-success rounded-pill px-2 py-1 ms-2">SELESAI</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">
                            <i class="fas fa-user me-1"></i> {{ $paket->receiver_name }}
                        </small>
                        <small class="text-muted d-block">
                            <i class="fas fa-map-marker-alt me-1"></i> {{ $paket->receiver_address }}
                        </small>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">
                            <i class="fas fa-calendar me-1"></i> 
                            @php
                                $deliveredTracking = $paket->trackings->where('status', 'delivered')->last();
                            @endphp

                            Selesai: 
                            {{ $deliveredTracking 
                                ? \Carbon\Carbon::parse($deliveredTracking->tracked_at)->format('d/m/Y H:i') 
                                : '-' 
                            }}
                        </small>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="{{ route('admin.paket.detail', $paket->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 py-1" style="min-width: 85px;">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </div>
                </div>
                
                <!-- Tampilkan ringkasan tracking -->
                @if($paket->trackings && $paket->trackings->count() > 0)
                <div class="mt-2 pt-2 border-top">
                    <small class="text-muted">Riwayat singkat:</small>
                    <div class="d-flex flex-wrap gap-2 mt-1">
                        @foreach($paket->trackings as $track)
                        <span class="badge bg-light text-dark">
                            @if($track->status == 'picked_up')
                                📦
                            @elseif($track->status == 'in_transit')
                                🚚
                            @elseif($track->status == 'arrived_at_branch')
                                🏢
                            @elseif($track->status == 'out_for_delivery')
                                🛵
                            @elseif($track->status == 'delivered')
                                ✅
                            @endif
                            {{ ucfirst(str_replace('_', ' ', $track->status)) }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                <p>Belum ada riwayat pengiriman</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection