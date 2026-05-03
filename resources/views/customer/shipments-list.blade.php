@extends('layouts.app')

@section('title', $title ?? 'Kiriman Saya')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">{{ $title ?? 'Kiriman Saya' }}</h4>
                <p class="text-muted mb-0">{{ $subtitle ?? 'Daftar semua pengiriman Anda' }}</p>
                @if(isset($totalExpense))
                    <p class="text-danger fw-bold mt-2">Total Pengeluaran: Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                @endif
            </div>
            <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-danger rounded-pill">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Order List -->
    @if($shipments->count() > 0)
        @foreach($shipments as $s)
@php
    $latestTracking = $s->trackings()->orderBy('tracked_at', 'desc')->first();
    $displayStatus = $latestTracking ? $latestTracking->status : $s->status;
    
    $statusText = [
        'pending' => 'Menunggu Konfirmasi',
        'picked_up' => 'Paket Dijemput',
        'in_transit' => 'Dalam Perjalanan',
        'arrived_at_branch' => 'Tiba di Cabang Tujuan',
        'out_for_delivery' => 'Sedang Dikirim',
        'delivered' => 'Pesanan Selesai',
        'cancelled' => 'Dibatalkan',
        'cancel_request' => 'Pengajuan Pembatalan',
        'cancellation_requested' => 'Pengajuan Pembatalan'
    ];
    
    $statusClass = 'status-' . $displayStatus;
    if ($displayStatus == 'cancel_request' || $displayStatus == 'cancellation_requested') {
        $statusClass = 'status-cancellation_requested';
    }
    
    $canCancel = ($displayStatus == 'pending');
    $cannotViewStatuses = ['cancelled'];
    $canViewDetail = true;
@endphp
            <div class="order-card" data-shipment-id="{{ $s->id }}" data-status="{{ $displayStatus }}">
                <div class="order-header">
                    <div class="order-header-left">
                        <div class="order-store">
                            <i class="fas fa-store"></i> ExpressCargo
                        </div>
                        <div class="order-tracking">
                            <i class="fas fa-barcode"></i> {{ $s->tracking_number }}
                        </div>
                    </div>
                    <div class="order-status {{ $statusClass }}">
                        <i class="fas {{ $displayStatus == 'pending' ? 'fa-clock' : ($displayStatus == 'delivered' ? 'fa-check-circle' : ($displayStatus == 'cancelled' ? 'fa-times-circle' : 'fa-truck')) }} me-1"></i>
                        {{ $statusText[$displayStatus] ?? $displayStatus }}
                    </div>
                </div>
                
                <div class="order-body">
                    <div class="order-item-image">
                        @if($s->photo)
                            <img src="{{ asset('storage/' . $s->photo) }}" alt="Item">
                        @else
                            <i class="fas fa-box-open"></i>
                        @endif
                    </div>
                    <div class="order-item-details">
                        <div class="order-item-name">{{ $s->item_name ?? 'Paket' }}</div>
                        <div class="order-item-meta">
                            <span><i class="fas fa-weight-hanging"></i> {{ $s->total_weight }} kg</span>
                            <span><i class="fas fa-cubes"></i> {{ $s->quantity ?? 1 }} pcs</span>
                            <span><i class="fas fa-map-marker-alt"></i> {{ $s->originBranch->city ?? '-' }} → {{ $s->destinationBranch->city ?? '-' }}</span>
                        </div>
                        @if($s->notes)
                            <div class="small text-muted mt-2">
                                <i class="fas fa-sticky-note"></i> Catatan: {{ $s->notes }}
                            </div>
                        @endif
                    </div>
                    <div class="order-price">
                        <div class="label">Total Pembayaran</div>
                        <div class="value">Rp {{ number_format($s->total_price, 0, ',', '.') }}</div>
                        <div class="label mt-1">Pengiriman: {{ $s->shipment_date ? date('d/m/Y', strtotime($s->shipment_date)) : '-' }}</div>
                    </div>
                </div>
                
                <div class="order-footer">
                    <button class="btn-cancel {{ !$canCancel ? 'disabled' : '' }}" 
                            onclick="openCancelModal({{ $s->id }})" 
                            {{ !$canCancel ? 'disabled' : '' }}>
                        <i class="fas fa-times-circle me-1"></i> Batalkan Pesanan
                    </button>
                    
                    <a href="{{ route('customer.shipment.detail', $s->id) }}" class="btn-detail">
                        <i class="fas fa-eye me-1"></i> Lihat Detail
                    </a>
                </div>
            </div>
        @endforeach
        
        <div class="mt-4">
            {{ $shipments->links() }}
        </div>
    @else
        <div class="empty-state text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">Tidak ada data pengiriman</h5>
            <p class="text-muted">Anda belum memiliki pengiriman apapun</p>
            <a href="{{ route('customer.single-order') }}" class="btn btn-danger rounded-pill mt-3">
                <i class="fas fa-plus me-2"></i> Buat Pengiriman
            </a>
        </div>
    @endif
</div>

<!-- Modal Cancel Order -->
<div class="modal fade" id="cancelModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i> Batalkan Pesanan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Silakan pilih alasan pembatalan:</p>
                
                <div class="cancel-reason-option" onclick="selectReason('Salah alamat penerima')">
                    <input type="radio" name="cancel_reason" value="Salah alamat penerima" id="reason1">
                    <label for="reason1" class="ms-2">Salah alamat penerima</label>
                </div>
                
                <div class="cancel-reason-option" onclick="selectReason('Salah nomor telepon penerima')">
                    <input type="radio" name="cancel_reason" value="Salah nomor telepon penerima" id="reason2">
                    <label for="reason2" class="ms-2">Salah nomor telepon penerima</label>
                </div>
                
                <div class="cancel-reason-option" onclick="selectReason('Penerima menolak/membatalkan')">
                    <input type="radio" name="cancel_reason" value="Penerima menolak/membatalkan" id="reason3">
                    <label for="reason3" class="ms-2">Penerima menolak/membatalkan</label>
                </div>
                
                <div class="cancel-reason-option" onclick="selectReason('Barang sudah tidak jadi dikirim')">
                    <input type="radio" name="cancel_reason" value="Barang sudah tidak jadi dikirim" id="reason4">
                    <label for="reason4" class="ms-2">Barang sudah tidak jadi dikirim</label>
                </div>
                
                <div class="cancel-reason-option" onclick="selectReason('Lainnya')">
                    <input type="radio" name="cancel_reason" value="Lainnya" id="reason5">
                    <label for="reason5" class="ms-2">Lainnya</label>
                </div>
                
                <div id="otherReasonDiv" style="display: none;" class="mt-3">
                    <label class="form-label">Alasan lainnya:</label>
                    <textarea id="otherReason" class="form-control" rows="3" placeholder="Tuliskan alasan pembatalan..."></textarea>
                </div>
                
                <input type="hidden" id="cancelShipmentId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
                <button type="button" class="btn btn-danger" onclick="submitCancelRequest()">
                    <i class="fas fa-paper-plane me-1"></i> Kirim Pengajuan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner bg-white rounded-3 p-4 text-center shadow">
        <div class="spinner-border text-danger" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2 mb-0">Memproses...</p>
    </div>
</div>

<style>
/* Additional styles for shipments list */
.order-card {
    background: white;
    border-radius: 16px;
    margin-bottom: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: all 0.3s ease;
}
.order-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.order-header {
    padding: 16px 20px;
    background: #fafbfc;
    border-bottom: 1px solid #edf2f7;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.order-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.order-store {
    font-weight: 600;
    color: #1a202c;
    font-size: 0.9rem;
}
.order-store i {
    color: #e60012;
    margin-right: 6px;
}
.order-tracking {
    font-size: 0.8rem;
    color: #718096;
    font-family: monospace;
}
.order-status {
    font-size: 0.8rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 20px;
}
.status-pending { background: #fef3c7; color: #d97706; }
.status-picked_up { background: #dbeafe; color: #2563eb; }
.status-in_transit { background: #e0e7ff; color: #4f46e5; }
.status-arrived_at_branch { background: #f3e8ff; color: #9333ea; }
.status-out_for_delivery { background: #fed7aa; color: #ea580c; }
.status-delivered { background: #d1fae5; color: #059669; }
.status-cancelled { background: #fee2e2; color: #dc2626; }
.status-cancellation_requested { background: #fef3c7; color: #d97706; }

.order-body {
    padding: 20px;
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
.order-item-image {
    width: 100px;
    height: 100px;
    background: #f7fafc;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.order-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.order-item-image i {
    font-size: 40px;
    color: #cbd5e1;
}
.order-item-details {
    flex: 1;
    min-width: 200px;
}
.order-item-name {
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
}
.order-item-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    font-size: 0.8rem;
    color: #718096;
    margin-top: 8px;
}
.order-item-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}
.order-price {
    text-align: right;
    min-width: 150px;
}
.order-price .label {
    font-size: 0.7rem;
    color: #a0aec0;
}
.order-price .value {
    font-size: 1.1rem;
    font-weight: 700;
    color: #e60012;
}

.order-footer {
    padding: 14px 20px;
    background: #fafbfc;
    border-top: 1px solid #edf2f7;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    flex-wrap: wrap;
}

.btn-cancel {
    background: white;
    border: 1.5px solid #e2e8f0;
    color: #e60012;
    border-radius: 40px;
    padding: 8px 20px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}
.btn-cancel:hover:not(:disabled) {
    background: #fff5f5;
    border-color: #e60012;
    transform: translateY(-1px);
}
.btn-cancel.disabled, .btn-cancel:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: #f5f5f5;
    border-color: #e2e8f0;
    color: #a0aec0;
    pointer-events: none;
}

.btn-detail {
    background: #e60012;
    border: none;
    color: white;
    border-radius: 40px;
    padding: 8px 24px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}
.btn-detail:hover {
    background: #cc0010;
    transform: translateY(-1px);
    color: white;
}

.cancel-reason-option {
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 10px;
}
.cancel-reason-option:hover {
    border-color: #e60012;
    background: #fff5f5;
}
.cancel-reason-option.selected {
    border-color: #e60012;
    background: #fff5f5;
}
.cancel-reason-option input {
    margin-right: 12px;
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
    display: none;
    justify-content: center;
    align-items: center;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

@media (max-width: 768px) {
    .order-body {
        flex-direction: column;
    }
    .order-price {
        text-align: left;
    }
    .order-footer {
        justify-content: center;
    }
}

/* Toast Notification */
.toast-notification {
    position: fixed;
    bottom: 30px;
    right: 20px;
    z-index: 10000;
    min-width: 300px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    animation: slideUp 0.3s ease-out;
}
.toast-notification.success { border-left: 4px solid #10b981; }
.toast-notification.error { border-left: 4px solid #ef4444; }
.toast-notification.warning { border-left: 4px solid #f59e0b; }

@keyframes slideUp {
    from {
        transform: translateY(100px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let selectedReasonValue = '';

function selectReason(reason) {
    selectedReasonValue = reason;
    $('input[name="cancel_reason"]').prop('checked', false);
    $(`input[name="cancel_reason"][value="${reason}"]`).prop('checked', true);
    
    $('.cancel-reason-option').removeClass('selected');
    $(event.currentTarget).addClass('selected');
    
    if (reason === 'Lainnya') {
        $('#otherReasonDiv').show();
    } else {
        $('#otherReasonDiv').hide();
    }
}

function openCancelModal(shipmentId) {
    $('input[name="cancel_reason"]').prop('checked', false);
    $('.cancel-reason-option').removeClass('selected');
    $('#otherReasonDiv').hide();
    $('#otherReason').val('');
    selectedReasonValue = '';
    $('#cancelShipmentId').val(shipmentId);
    
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}

function showToast(message, type = 'success') {
    const toast = $(`
        <div class="toast-notification ${type}">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle')}"></i>
            <div class="flex-grow-1">${message}</div>
            <i class="fas fa-times" style="cursor: pointer;" onclick="$(this).parent().remove()"></i>
        </div>
    `);
    $('body').append(toast);
    setTimeout(() => toast.remove(), 5000);
}

function submitCancelRequest() {
    const shipmentId = $('#cancelShipmentId').val();
    let reason = selectedReasonValue;
    
    if (!reason) {
        showToast('Silakan pilih alasan pembatalan', 'warning');
        return;
    }
    
    if (reason === 'Lainnya') {
        const otherReason = $('#otherReason').val().trim();
        if (!otherReason) {
            showToast('Silakan isi alasan pembatalan', 'warning');
            return;
        }
        reason = otherReason;
    }
    
    $('#loadingOverlay').show();
    
    $.ajax({
        url: '{{ route("customer.cancel-request") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            shipment_id: shipmentId,
            reason: reason
        },
        success: function(response) {
            $('#loadingOverlay').hide();
            bootstrap.Modal.getInstance(document.getElementById('cancelModal')).hide();
            
            if (response.success) {
                showToast(response.message, 'success');
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr) {
            $('#loadingOverlay').hide();
            const message = xhr.responseJSON?.message || 'Terjadi kesalahan';
            showToast(message, 'error');
        }
    });
}
</script>
@endsection