@extends('admin.layouts.app')

@section('title', 'Update Tracking - ' . $paket->tracking_number)

@section('content')
<style>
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
    .status-cancelled { background: #fee2e2; color: #dc2626; }
    .status-cancellation_requested { background: #fef3c7; color: #d97706; }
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
    .status-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        margin: 4px 0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .status-option:hover {
        background: #f8f9fa;
    }
    .status-option input {
        margin: 0;
    }
    .status-option .badge {
        margin-left: auto;
    }
</style>

<div class="container-fluid">
    <a href="{{ url()->previous() }}" class="btn-back">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>

    <div class="row">
        <!-- Form Update Status -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold">
                        <i class="fas fa-edit me-2 text-danger"></i> Update Status Pengiriman
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Informasi Paket Ringkas -->
                    <div class="bg-light p-3 rounded mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">No. Resi</small>
                                <h6 class="mb-0">{{ $paket->tracking_number }}</h6>
                            </div>
                            <div>
                                <small class="text-muted">Status Saat Ini</small>
                                <div>
                                    <span class="status-badge status-{{ $paket->status }}">
                                        {{ ucfirst(str_replace('_', ' ', $paket->status)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.administrasi.update.tracking.submit', $paket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="shipment_id" value="{{ $paket->id }}">

                        <!-- Pilih Status - SEMUA STATUS -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status Baru</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                
                                @php
                                    $allStatuses = [
                                        'pending' => '⏳ Pending / Menunggu',
                                        'picked_up' => '📦 Picked Up / Dijemput',
                                        'in_transit' => '🚚 In Transit / Dalam Perjalanan',
                                        'arrived_at_branch' => '🏢 Arrived at Branch / Tiba di Cabang',
                                        'out_for_delivery' => '🛵 Out for Delivery / Sedang Diantar',
                                        'delivered' => '✅ Delivered / Selesai',
                                        'cancelled' => '❌ Cancelled / Dibatalkan',
                                        'cancellation_requested' => '📝 Cancellation Requested / Diminta Batal',
                                    ];
                                    
                                    $currentStatus = $paket->status;
                                @endphp

                                @foreach($allStatuses as $statusKey => $statusLabel)
                                    <option value="{{ $statusKey }}" 
                                        {{ $currentStatus == $statusKey ? 'disabled' : '' }}
                                        {{ old('status') == $statusKey ? 'selected' : '' }}>
                                        {{ $statusLabel }}
                                        @if($currentStatus == $statusKey)
                                            (Status Saat Ini)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-1">
                                <i class="fas fa-info-circle text-info"></i> 
                                Pilih status sesuai kondisi terkini paket di lapangan.
                                @if($paket->status == 'pending')
                                    Pastikan kurir sudah diassign sebelum update ke picked_up.
                                @elseif($paket->status == 'cancellation_requested')
                                    Konfirmasi pembatalan atau lanjutkan pengiriman.
                                @endif
                            </small>
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Lokasi</label>
                            <input type="text" name="location" class="form-control" 
                                   placeholder="Contoh: Cabang Makassar, Jl. Sultan Hasanuddin No.10"
                                   value="{{ old('location') }}"
                                   required>
                            <small class="text-muted">Masukkan lokasi dimana paket berada saat ini</small>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan / Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" 
                                placeholder="Contoh: Paket terjebak macet, estimasi telat 2 jam dari jadwal">{{ old('description') }}</textarea>
                            <small class="text-muted">Berikan keterangan detail jika ada kendala di perjalanan</small>
                        </div>

                        <!-- Foto Bukti -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Bukti</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <small class="text-muted">Upload foto sebagai bukti proses (opsional, tapi direkomendasikan)</small>
                        </div>

                        <!-- Preview Foto -->
                        <div id="photoPreview" class="mb-3" style="display: none;">
                            <img id="previewImage" src="#" style="max-width: 150px; border-radius: 8px;">
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-save me-2"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>

            <!-- Catatan Penting -->
            <div class="card shadow-sm border-0 rounded-4 mt-3">
                <div class="card-body">
                    <h6 class="fw-bold text-danger mb-2">
                        <i class="fas fa-exclamation-triangle me-2"></i> Catatan Penting
                    </h6>
                    <ul class="small text-muted mb-0">
                        <li>Update status sesuai kondisi REAL di lapangan</li>
                        <li>Jika paket mengalami kendala (macet, banjir, dll), beri keterangan jelas</li>
                        <li>Foto bukti sangat membantu untuk dokumentasi</li>
                        <li>Status <strong>cancelled</strong> tidak bisa diubah lagi</li>
                        <li>Status <strong>delivered</strong> berarti paket sudah sampai ke penerima</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Riwayat Tracking -->
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold">
                        <i class="fas fa-history me-2 text-danger"></i> Riwayat Tracking
                    </h6>
                </div>
                <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                    @if($trackings->count() > 0)
                        <div class="timeline">
                            @foreach($trackings as $track)
                            <div class="timeline-item">
                                <div class="timeline-icon">
                                    <i class="fas fa-circle text-muted" style="font-size: 12px;"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                                        <strong class="text-danger">
                                            @if($track->status == 'pending')
                                                ⏳ PENDING
                                            @elseif($track->status == 'picked_up')
                                                🚚 PROSES PENJEMPUTAN
                                            @elseif($track->status == 'in_transit')
                                                🚚 DALAM PERJALANAN
                                            @elseif($track->status == 'arrived_at_branch')
                                                🏢 TIBA DI CABANG
                                            @elseif($track->status == 'out_for_delivery')
                                                🛵 SEDANG DIANTAR
                                            @elseif($track->status == 'delivered')
                                                ✅ SELESAI
                                            @elseif($track->status == 'cancelled')
                                                ❌ DIBATALKAN
                                            @elseif($track->status == 'cancellation_requested')
                                                📝 PERMINTAAN PEMBATALAN
                                            @else
                                                {{ strtoupper(str_replace('_', ' ', $track->status)) }}
                                            @endif
                                        </strong>
                                        <small class="text-muted">
                                            <i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($track->tracked_at)->format('d/m/Y H:i') }}
                                        </small>
                                    </div>
                                    <small class="text-muted d-block mb-1">
                                        <i class="fas fa-map-marker-alt"></i> {{ $track->location }}
                                    </small>
                                    @if($track->description)
                                    <p class="mb-1 small bg-light p-2 rounded">{{ $track->description }}</p>
                                    @endif
                                    @if($track->photo)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $track->photo) }}" 
                                             class="img-fluid rounded border" 
                                             style="max-height: 100px; width: auto; cursor: pointer;"
                                             onclick="previewImage('{{ asset('storage/' . $track->photo) }}')">
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-truck fa-2x mb-2 d-block"></i>
                            <p>Belum ada riwayat tracking</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Foto -->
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
// Preview foto sebelum upload
document.querySelector('input[name="photo"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('previewImage');
            const previewDiv = document.getElementById('photoPreview');
            preview.src = event.target.result;
            previewDiv.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

function previewImage(src) {
    const modalImage = document.getElementById('modalImage');
    modalImage.src = src;
    const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
    imageModal.show();
}
</script>
@endsection