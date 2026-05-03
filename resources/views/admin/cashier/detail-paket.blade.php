@extends('admin.layouts.app')

@section('title', 'Detail Pesanan - Kasir')

@section('content')
<style>
    .detail-card {
        background: white;
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .detail-header {
        border-bottom: 2px solid #e60012;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }
    .info-row {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #edf2f7;
    }
    .info-label {
        width: 140px;
        font-weight: 600;
        color: #4a5568;
    }
    .info-value {
        flex: 1;
        color: #1a202c;
    }
    .status-badge {
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .status-pending { background: #fef3c7; color: #d97706; }
    .status-paid { background: #d1fae5; color: #059669; }
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 20px;
        border-left: 2px solid #e2e8f0;
        margin-left: 15px;
    }
    .timeline-item:last-child {
        border-left: none;
        padding-bottom: 0;
    }
    .timeline-icon {
        position: absolute;
        left: -26px;
        background: white;
        padding: 3px;
        border-radius: 50%;
    }
    .timeline-content {
        padding-left: 20px;
    }
    .btn-back {
        background: #e60012;
        color: white;
        border: none;
        border-radius: 40px;
        padding: 8px 24px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }
    .btn-back:hover {
        background: #cc0010;
        color: white;
    }
</style>

<div class="container">
    <div class="mb-3">
        <a href="{{ route('admin.cashier.index') }}" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Kasir
        </a>
    </div>

    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-box text-danger me-2"></i> Detail Pesanan
            </h5>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="info-row">
                    <div class="info-label">No. Resi</div>
                    <div class="info-value"><strong>{{ $paket->tracking_number }}</strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tanggal Order</div>
                    <div class="info-value">{{ $paket->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge status-{{ $paket->status }}">
                            {{ ucfirst(str_replace('_', ' ', $paket->status)) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-row">
                    <div class="info-label">Total Berat</div>
                    <div class="info-value">{{ $paket->total_weight }} kg</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Total Harga</div>
                    <div class="info-value text-danger fw-bold">Rp {{ number_format($paket->total_price, 0, ',', '.') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Metode Bayar</div>
                    <div class="info-value">{{ ucfirst($paket->payment_method) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status Bayar</div>
                    <div class="info-value">
                        @if($paket->payment_status == 'paid')
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Dibayar</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-user me-2 text-danger"></i> Data Pengirim
            </h5>
        </div>
        <div class="info-row">
            <div class="info-label">Nama</div>
            <div class="info-value">{{ $paket->sender_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Telepon</div>
            <div class="info-value">{{ $paket->sender_phone }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Alamat</div>
            <div class="info-value">{{ $paket->sender_address }}</div>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-user-check me-2 text-danger"></i> Data Penerima
            </h5>
        </div>
        <div class="info-row">
            <div class="info-label">Nama</div>
            <div class="info-value">{{ $paket->receiver_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Telepon</div>
            <div class="info-value">{{ $paket->receiver_phone }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Alamat</div>
            <div class="info-value">{{ $paket->receiver_address }}</div>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-box me-2 text-danger"></i> Informasi Barang
            </h5>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="info-row">
                    <div class="info-label">Nama Barang</div>
                    <div class="info-value">{{ $paket->item_name ?? '-' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-row">
                    <div class="info-label">Kategori</div>
                    <div class="info-value">{{ $paket->item_category ?? '-' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-row">
                    <div class="info-label">Jumlah</div>
                    <div class="info-value">{{ $paket->quantity ?? 1 }} pcs</div>
                </div>
            </div>
        </div>
        @if($paket->notes)
        <div class="info-row">
            <div class="info-label">Catatan</div>
            <div class="info-value">{{ $paket->notes }}</div>
        </div>
        @endif
        @if($paket->photo)
        <div class="mt-3">
            <label class="fw-semibold">Foto Barang</label>
            <div>
                <img src="{{ asset('storage/' . $paket->photo) }}" class="img-fluid rounded" style="max-width: 200px;">
            </div>
        </div>
        @endif
    </div>

    @if($paket->payment_proof)
    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-receipt me-2 text-danger"></i> Bukti Pembayaran
            </h5>
        </div>
        <div>
            <img src="{{ asset('storage/' . $paket->payment_proof) }}" class="img-fluid rounded" style="max-width: 300px;">
        </div>
    </div>
    @endif

    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-history me-2 text-danger"></i> Riwayat Tracking
            </h5>
        </div>
        <div class="timeline">
            @forelse($trackings as $track)
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="fas fa-circle text-muted" style="font-size: 12px;"></i>
                </div>
                <div class="timeline-content">
                    <div class="d-flex justify-content-between">
                        <strong>{{ ucfirst(str_replace('_', ' ', $track->status)) }}</strong>
                        <small class="text-muted">{{ $track->tracked_at ? \Carbon\Carbon::parse($track->tracked_at)->format('d/m/Y H:i') : '-' }}</small>
                    </div>
                    <p class="mb-1">{{ $track->description ?? 'Tidak ada deskripsi' }}</p>
                    <small class="text-muted">{{ $track->location ?? '-' }}</small>
                    @if($track->photo)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $track->photo) }}" style="max-width: 100px; border-radius: 8px;">
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-muted">Belum ada riwayat tracking</p>
            @endforelse
        </div>
    </div>
</div>
@endsection