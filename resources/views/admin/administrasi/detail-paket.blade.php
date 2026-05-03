@extends('admin.layouts.app')

@section('title', 'Detail Paket')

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
    .status-picked_up { background: #dbeafe; color: #2563eb; }
    .status-in_transit { background: #e0e7ff; color: #4f46e5; }
    .status-arrived_at_branch { background: #f3e8ff; color: #9333ea; }
    .status-out_for_delivery { background: #fed7aa; color: #ea580c; }
    .status-delivered { background: #d1fae5; color: #059669; }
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
        margin-bottom: 20px;
    }
    .btn-back:hover {
        background: #cc0010;
        color: white;
    }
    .branch-badge {
        background: #e60012;
        color: white;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
</style>

<div class="container-fluid">
    <a href="{{ url()->previous() }}" class="btn-back">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>

    <!-- Detail Pesanan -->
    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-box text-danger me-2"></i> Detail Pesanan
                @if($paket->originBranch)
                <span class="branch-badge ms-3">
                    <i class="fas fa-store me-1"></i> {{ $paket->originBranch->name }}
                </span>
                @endif
            </h5>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="info-row">
                    <div class="info-label">No. Resi</div>
                    <div class="info-value"><strong>{{ $paket->tracking_number }}</strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tipe Pengiriman</div>
                    <div class="info-value">
                        @if($paket->delivery_type == 'pickup')
                            🏠 Pickup (Jemput ke Rumah)
                        @else
                            📦 Dropoff (Antar ke Cabang)
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tanggal Order</div>
                    <div class="info-value">{{ $paket->created_at->format('d/m/Y H:i') }}</div>
                </div>
                @if($paket->pickup_date)
                <div class="info-row">
                    <div class="info-label">Jadwal Pickup</div>
                    <div class="info-value">
                        @php
                            $pickupDate = $paket->pickup_date;
                            if ($pickupDate == 'Hari Ini') {
                                $formattedDate = date('d/m/Y');
                            } elseif ($pickupDate == 'Besok') {
                                $formattedDate = date('d/m/Y', strtotime('+1 day'));
                            } elseif ($pickupDate == 'Lusa') {
                                $formattedDate = date('d/m/Y', strtotime('+2 days'));
                            } else {
                                try {
                                    $formattedDate = \Carbon\Carbon::parse($pickupDate)->format('d/m/Y');
                                } catch (\Exception $e) {
                                    $formattedDate = $pickupDate;
                                }
                            }
                        @endphp
                        {{ $formattedDate }}
                        @if($paket->pickup_time) - {{ $paket->pickup_time }} @endif
                    </div>
                </div>
                @endif
            </div>
            <div class="col-md-6">
                <div class="info-row">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge status-{{ $paket->status }}">
                            {{ ucfirst(str_replace('_', ' ', $paket->status)) }}
                        </span>
                    </div>
                </div>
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
                            <span class="badge bg-success">✓ Lunas</span>
                            <small class="text-muted ms-2">{{ $paket->paid_at ? \Carbon\Carbon::parse($paket->paid_at)->format('d/m/Y H:i') : '' }}</small>
                        @else
                            <span class="badge bg-warning text-dark">⏱ Belum Dibayar</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Pengirim -->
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
            <div class="info-label">Kota Asal</div>
            <div class="info-value">{{ $paket->originBranch->city ?? '-' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Alamat</div>
            <div class="info-value">{{ $paket->sender_address }}</div>
        </div>
    </div>

    <!-- Data Penerima -->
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
        <div class="info-row">
            <div class="info-label">Kota Tujuan</div>
            <div class="info-value">{{ $paket->destinationBranch->city ?? '-' }}</div>
        </div>
    </div>

    <!-- Informasi Barang -->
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
        <div class="info-row">
            <div class="info-label">Layanan</div>
            <div class="info-value">{{ ucfirst($paket->service_type ?? 'Reguler') }}</div>
        </div>
        @if($paket->notes)
        <div class="info-row">
            <div class="info-label">Catatan</div>
            <div class="info-value">{{ $paket->notes }}</div>
        </div>
        @endif
        @if($paket->is_insured)
        <div class="info-row">
            <div class="info-label">Asuransi</div>
            <div class="info-value">✓ Ya (Rp {{ number_format($paket->insurance_amount ?? 0, 0, ',', '.') }})</div>
        </div>
        @endif
        @if($paket->photo)
        <div class="mt-3">
            <label class="fw-semibold">Foto Barang</label>
            <div>
                <img src="{{ asset('storage/' . $paket->photo) }}" class="img-fluid rounded" style="max-width: 200px; cursor: pointer;" onclick="previewImage(this.src)">
            </div>
        </div>
        @endif
    </div>

    <!-- Kurir -->
    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-motorcycle me-2 text-danger"></i> Informasi Kurir
            </h5>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="info-row">
                    <div class="info-label">Kurir Pickup</div>
                    <div class="info-value">
                        @if($paket->pickup_by_courier_id)
                            {{ $paket->pickupCourier->name ?? '-' }}
                        @else
                            <span class="text-muted">Belum ditugaskan</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-row">
                    <div class="info-label">Kurir Delivery</div>
                    <div class="info-value">
                        @if($paket->courier_id)
                            {{ $paket->courier->name ?? '-' }}
                        @else
                            <span class="text-muted">Belum ditugaskan</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bukti Pembayaran -->
    @if($paket->payment_proof)
    <div class="detail-card">
        <div class="detail-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-receipt me-2 text-danger"></i> Bukti Pembayaran
            </h5>
        </div>
        <div>
            <img src="{{ asset('storage/' . $paket->payment_proof) }}" class="img-fluid rounded" style="max-width: 300px; cursor: pointer;" onclick="previewImage(this.src)">
        </div>
    </div>
    @endif

    <!-- Riwayat Tracking -->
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
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <strong>{{ ucfirst(str_replace('_', ' ', $track->status)) }}</strong>
                        <small class="text-muted">{{ $track->tracked_at ? \Carbon\Carbon::parse($track->tracked_at)->format('d/m/Y H:i') : '-' }}</small>
                    </div>
                    <p class="mb-1 mt-1">{{ $track->description ?? 'Tidak ada deskripsi' }}</p>
                    <small class="text-muted">
                        <i class="fas fa-map-marker-alt me-1"></i> {{ $track->location ?? '-' }}
                    </small>
                    @if($track->photo)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $track->photo) }}" style="max-width: 100px; border-radius: 8px; cursor: pointer;" onclick="previewImage(this.src)">
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-muted text-center py-4">Belum ada riwayat tracking</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-0">
                <img src="" id="modalImage" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(src) {
    const modalImage = document.getElementById('modalImage');
    if (modalImage) modalImage.src = src;
    const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
    imageModal.show();
}
</script>
@endsection