@extends('layouts.app')

@section('title', 'Detail Pengiriman')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ url()->previous() }}" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <!-- ==================== STATUS CANCELLED ==================== -->
    @if(in_array($shipment->status, ['cancelled']))
    <div class="card-detail">
        <div class="card-header-gray">
            <i class="fas fa-ban me-2"></i> Pengiriman Dibatalkan
            <span class="float-end">
                <span class="status-badge-cancelled">
                    <i class="fas fa-times-circle"></i> Dibatalkan
                </span>
            </span>
        </div>
        <div class="card-body">
            <div class="alert alert-danger mb-4">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Pesanan ini telah dibatalkan</strong>
                <br>Pesanan tidak dapat diproses lebih lanjut.
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">No. Resi</div>
                        <div class="info-value"><strong>{{ $shipment->tracking_number }}</strong></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Tanggal Kirim</div>
                        <div class="info-value">{{ date('d/m/Y', strtotime($shipment->shipment_date)) }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Rute</div>
                        <div class="info-value">{{ $shipment->originBranch->city ?? '-' }} → {{ $shipment->destinationBranch->city ?? '-' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Berat</div>
                        <div class="info-value">{{ $shipment->total_weight }} kg</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Total Harga</div>
                        <div class="info-value text-danger fw-bold">Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Status Bayar</div>
                        <div class="info-value">
                            @if($shipment->payment_status == 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning">Belum Dibayar</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Metode Bayar</div>
                        <div class="info-value">{{ $shipment->payment_method == 'cash' ? 'Tunai' : ($shipment->payment_method == 'transfer' ? 'Transfer Bank' : 'E-Wallet') }}</div>
                    </div>
                </div>
            </div>
            
            @if($shipment->cancelRequest)
            <div class="reason-box">
                <i class="fas fa-info-circle text-danger me-2"></i>
                <strong>Alasan Pembatalan:</strong>
                <p class="mb-0 mt-2">{{ $shipment->cancelRequest->reason ?? 'Tidak ada alasan' }}</p>
                @if($shipment->cancelRequest->description)
                    <p class="text-muted small mb-0 mt-1">Catatan: {{ $shipment->cancelRequest->description }}</p>
                @endif
                <hr class="my-3">
                <div class="row small text-muted">
                    <div class="col-6">
                        <i class="fas fa-calendar-alt"></i> Diajukan: {{ date('d/m/Y H:i', strtotime($shipment->cancelRequest->requested_at)) }}
                    </div>
                    <div class="col-6">
                        <i class="fas fa-check-circle"></i> Diproses: {{ date('d/m/Y H:i', strtotime($shipment->cancelRequest->processed_at)) }}
                    </div>
                </div>
            </div>
            @endif
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <h6 class="fw-bold"><i class="fas fa-user me-2"></i> Pengirim</h6>
                    <div class="info-row"><div class="info-label">Nama</div><div class="info-value">{{ $shipment->sender_name }}</div></div>
                    <div class="info-row"><div class="info-label">Telepon</div><div class="info-value">{{ $shipment->sender_phone }}</div></div>
                    <div class="info-row"><div class="info-label">Alamat</div><div class="info-value">{{ $shipment->sender_address }}</div></div>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold"><i class="fas fa-user-check me-2"></i> Penerima</h6>
                    <div class="info-row"><div class="info-label">Nama</div><div class="info-value">{{ $shipment->receiver_name }}</div></div>
                    <div class="info-row"><div class="info-label">Telepon</div><div class="info-value">{{ $shipment->receiver_phone }}</div></div>
                    <div class="info-row"><div class="info-label">Alamat</div><div class="info-value">{{ $shipment->receiver_address }}</div></div>
                </div>
            </div>
            
            <h6 class="fw-bold mt-3"><i class="fas fa-box me-2"></i> Informasi Barang</h6>
            <div class="row">
                <div class="col-md-4">
                    <div class="info-row"><div class="info-label">Nama Barang</div><div class="info-value">{{ $shipment->item_name ?? '-' }}</div></div>
                </div>
                <div class="col-md-4">
                    <div class="info-row"><div class="info-label">Kategori</div><div class="info-value">{{ $shipment->item_category ?? '-' }}</div></div>
                </div>
                <div class="col-md-4">
                    <div class="info-row"><div class="info-label">Jumlah</div><div class="info-value">{{ $shipment->quantity ?? 1 }} pcs</div></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== STATUS CANCEL REQUEST ==================== -->
    @elseif(in_array($shipment->status, ['cancel_request', 'cancellation_requested']))
    <div class="card-detail">
        <div class="card-header-orange">
            <i class="fas fa-clock me-2"></i> Pengajuan Pembatalan
            <span class="float-end">
                <span class="status-badge-request">
                    <i class="fas fa-hourglass-half"></i> Menunggu Konfirmasi Admin
                </span>
            </span>
        </div>
        <div class="card-body">
            <div class="alert alert-warning mb-4">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Pengajuan pembatalan sedang diproses</strong>
                <br>Admin akan mengkonfirmasi dalam waktu 1x24 jam. Status akan berubah menjadi "Dibatalkan" jika disetujui.
            </div>
            
            <!-- Sisa konten sama seperti di atas, disederhanakan untuk panjangnya -->
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row"><div class="info-label">No. Resi</div><div class="info-value"><strong>{{ $shipment->tracking_number }}</strong></div></div>
                    <div class="info-row"><div class="info-label">Tanggal Kirim</div><div class="info-value">{{ date('d/m/Y', strtotime($shipment->shipment_date)) }}</div></div>
                    <div class="info-row"><div class="info-label">Rute</div><div class="info-value">{{ $shipment->originBranch->city ?? '-' }} → {{ $shipment->destinationBranch->city ?? '-' }}</div></div>
                </div>
                <div class="col-md-6">
                    <div class="info-row"><div class="info-label">Total Harga</div><div class="info-value text-danger fw-bold">Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</div></div>
                    <div class="info-row"><div class="info-label">Status Bayar</div><div class="info-value">
                        @if($shipment->payment_status == 'paid') <span class="badge bg-success">Lunas</span>
                        @else <span class="badge bg-warning">Belum Dibayar</span> @endif
                    </div></div>
                </div>
            </div>
            
            @if($shipment->cancelRequest)
            <div class="reason-box reason-box-warning mt-3">
                <i class="fas fa-info-circle text-warning me-2"></i>
                <strong>Alasan Pengajuan Pembatalan:</strong>
                <p class="mb-0 mt-2">{{ $shipment->cancelRequest->reason ?? 'Tidak ada alasan' }}</p>
                <small class="text-muted">Diajukan pada: {{ date('d/m/Y H:i', strtotime($shipment->cancelRequest->requested_at)) }}</small>
            </div>
            @endif
        </div>
    </div>

    <!-- ==================== UNPAID SECTION - TAMPILAN MODERN ==================== -->
    @elseif($shipment->payment_status == 'unpaid')
    <div class="card-detail-modern">
        <!-- Header dengan Countdown Timer -->
        <div class="payment-header" style="background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="payment-status-badge">
                            <i class="fas fa-clock me-2"></i> Menunggu Pembayaran
                        </div>
                        <h2 class="text-white mb-2 fw-bold mt-3">Rp {{ number_format($shipment->total_price ?? 0, 0, ',', '.') }}</h2>
                        <p class="text-white-50 mb-0">Kode Pesanan: {{ $shipment->tracking_number }}</p>
                    </div>
                    <div class="col-4 text-end">
                        <div class="countdown-circle">
                            <div class="countdown-inner">
                                <i class="fas fa-hourglass-half fa-3x text-white opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="payment-body p-4">
            <!-- Countdown Timer -->
            <div class="countdown-card mb-4">
                <div class="alert alert-warning text-center border-0" style="background: linear-gradient(135deg, #fef3c7 0%, #fffbeb 100%); border-radius: 20px;">
                    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                        <div class="text-center">
                            <div class="countdown-box" id="countdownDays">
                                <span class="countdown-number">00</span>
                                <span class="countdown-label">Hari</span>
                            </div>
                        </div>
                        <div class="countdown-separator">:</div>
                        <div class="text-center">
                            <div class="countdown-box" id="countdownHours">
                                <span class="countdown-number">02</span>
                                <span class="countdown-label">Jam</span>
                            </div>
                        </div>
                        <div class="countdown-separator">:</div>
                        <div class="text-center">
                            <div class="countdown-box" id="countdownMinutes">
                                <span class="countdown-number">00</span>
                                <span class="countdown-label">Menit</span>
                            </div>
                        </div>
                        <div class="countdown-separator">:</div>
                        <div class="text-center">
                            <div class="countdown-box" id="countdownSeconds">
                                <span class="countdown-number">00</span>
                                <span class="countdown-label">Detik</span>
                            </div>
                        </div>
                    </div>
                    <p class="mt-3 mb-0 small text-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i> 
                        Segera selesaikan pembayaran sebelum kadaluarsa!
                    </p>
                </div>
            </div>
            
            <!-- Informasi Pesanan -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="info-card">
                        <div class="info-card-header">
                            <i class="fas fa-box text-danger"></i> Detail Pesanan
                        </div>
                        <div class="info-card-body">
                            <div class="info-row">
                                <span class="info-label">No. Resi</span>
                                <span class="info-value fw-bold">{{ $shipment->tracking_number }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Tanggal Order</span>
                                <span class="info-value">{{ date('d/m/Y H:i', strtotime($shipment->created_at)) }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Batas Bayar</span>
                                <span class="info-value text-danger fw-bold" id="expiryDate">
                                    {{ date('d/m/Y H:i', strtotime($shipment->payment_expired_at)) }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Berat</span>
                                <span class="info-value">{{ $shipment->total_weight }} kg</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Layanan</span>
                                <span class="info-value">{{ $shipment->service_type == 'reguler' ? 'Reguler' : 'One Day' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="info-card">
                        <div class="info-card-header">
                            <i class="fas fa-route text-danger"></i> Rute Pengiriman
                        </div>
                        <div class="info-card-body">
                            <div class="route-visual">
                                <div class="route-point">
                                    <div class="route-dot start"></div>
                                    <div class="route-city">
                                        <small class="text-muted">Dari</small>
                                        <p class="mb-0 fw-bold">{{ $shipment->originBranch->city ?? $shipment->origin_city_name ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="route-line-vertical">
                                    <i class="fas fa-arrow-down text-muted"></i>
                                </div>
                                <div class="route-point">
                                    <div class="route-dot end"></div>
                                    <div class="route-city">
                                        <small class="text-muted">Tujuan</small>
                                        <p class="mb-0 fw-bold">{{ $shipment->destinationBranch->city ?? $shipment->destination_city_name ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Metode Pembayaran -->
            <div class="row g-4 mb-4">
                <div class="col-md-12">
                    <div class="payment-methods-modern">
                        <div class="payment-methods-header">
                            <i class="fas fa-credit-card text-danger me-2"></i> Metode Pembayaran
                        </div>
                        <div class="payment-methods-body">
                            <div class="row g-3">
                                <!-- QRIS / GoPay -->
                                <div class="col-md-6">
                                    <div class="payment-card-qris" onclick="selectPaymentMethod('qris')">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="payment-icon">
                                                <i class="fab fa-gopay fa-2x text-success"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0 fw-bold">QRIS / GoPay</h6>
                                                <small class="text-muted">Scan QR code atau transfer</small>
                                            </div>
                                            <div class="payment-radio">
                                                <input type="radio" name="payment_method_select" id="method_qris" value="qris" checked>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- QR Code Section (Default tampil) -->
            <div id="qrisSection" class="qr-section mb-4">
                <div class="qr-card">
                    <div class="qr-card-header">
                        <i class="fas fa-qrcode text-danger me-2"></i> Scan QR Code
                        <span class="float-end badge bg-success">Gratis Biaya Admin</span>
                    </div>
                    <div class="qr-card-body text-center">
                        <div class="qr-wrapper">
                            <img src="{{ $shipment->payment_qr_code ?? 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . ($shipment->payment_code ?? '') }}" 
                                alt="QR Code" class="qr-image">
                        </div>
                        <div class="qr-info mt-3">
                            <p class="mb-1 small">Scan menggunakan GoPay, OVO, Dana, atau Mobile Banking</p>
                            <div class="d-flex align-items-center justify-content-center gap-2 mt-2">
                                <code class="bg-light p-2 rounded">{{ $shipment->payment_code ?? '-' }}</code>
                                <button class="btn btn-sm btn-outline-danger" onclick="copyToClipboard('{{ $shipment->payment_code ?? '' }}')">
                                    <i class="fas fa-copy"></i> Salin
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Transfer Bank Section (Hidden default) -->
            <div id="bankSection" class="bank-section mb-4" style="display: none;">
                <div class="bank-card">
                    <div class="bank-card-header">
                        <i class="fas fa-university text-danger me-2"></i> Transfer ke Rekening Berikut
                    </div>
                    <div class="bank-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="bank-item">
                                    <div class="bank-logo">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="bank-info">
                                        <h6 class="mb-0">Bank BCA</h6>
                                        <p class="mb-0 fw-bold">8813 2188 1305 1880</p>
                                        <small class="text-muted">a.n Nisrina Nasywa Husnia</small>
                                    </div>
                                    <button class="btn-copy-bank" onclick="copyToClipboard('8813218813051880')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bank-item">
                                    <div class="bank-logo">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="bank-info">
                                        <h6 class="mb-0">Bank Mandiri</h6>
                                        <p class="mb-0 fw-bold">140 002 1234567</p>
                                        <small class="text-muted">a.n Nisrina Nasywa Husnia</small>
                                    </div>
                                    <button class="btn-copy-bank" onclick="copyToClipboard('1400021234567')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Upload Bukti Pembayaran -->
            <div class="upload-section">
                <div class="upload-card">
                    <div class="upload-card-header">
                        <i class="fas fa-upload text-success me-2"></i> Konfirmasi Pembayaran
                    </div>
                    <div class="upload-card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-md-7">
                                <div class="upload-area" onclick="document.getElementById('payment_proof').click()">
                                    <input type="file" id="payment_proof" class="d-none" accept="image/*" onchange="previewUploadFile(this)">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                                    <p class="mb-0">Klik untuk upload bukti transfer</p>
                                    <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
                                </div>
                                <div id="uploadPreviewArea" style="display: none;">
                                    <div class="preview-container mt-2">
                                        <div class="preview-image">
                                            <img id="previewImg" src="" alt="Preview" style="max-width: 100px; border-radius: 8px;">
                                            <button class="btn-remove-preview" onclick="removePreviewFile()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <button class="btn-confirm-payment w-100" onclick="confirmPaymentWithSweetAlert()">
                                    <i class="fas fa-check-circle me-2"></i> Konfirmasi Pembayaran
                                </button>
                                <small class="text-muted d-block mt-2 text-center">
                                    Pastikan data transfer sudah benar
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Informasi Penting -->
            <div class="info-important mt-4">
                <div class="alert alert-info border-0" style="background: #e0f2fe; border-radius: 16px;">
                    <div class="d-flex gap-3">
                        <i class="fas fa-info-circle fa-2x text-info"></i>
                        <div>
                            <strong>Informasi Penting:</strong>
                            <ul class="mb-0 mt-1 small">
                                <li>Setelah upload bukti, pesanan akan kami proses dalam 1x24 jam</li>
                                <li>Pastikan nominal transfer sesuai dengan total tagihan</li>
                                <li>Simpan bukti transfer sebagai arsip Anda</li>
                                <li>Status pesanan akan berubah menjadi "Diproses" setelah pembayaran dikonfirmasi</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== PAID SECTION (NORMAL) ==================== -->
    @elseif($shipment->payment_status == 'paid')
    <div id="shipmentDetail">
        <div class="text-center py-5">
            <div class="spinner-border text-danger" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuat data pengiriman...</p>
        </div>
    </div>
    @endif
</div>

<!-- Modal Barcode QR Code -->
<div id="barcodeModal" class="modal-barcode">
    <div class="modal-barcode-content">
        <div class="modal-barcode-header">
            <h5 class="mb-0"><i class="fas fa-qrcode me-2"></i> QR Code Resi</h5>
            <button class="btn-close-modal" onclick="closeBarcodeModal()">&times;</button>
        </div>
        <div class="modal-barcode-body">
            <div id="barcodeContainer" class="d-flex justify-content-center"></div>
            <p class="mt-3 mb-0 fw-bold" id="barcodeTrackingNumber"></p>
            <small class="text-muted">Scan QR code untuk melacak pengiriman</small>
        </div>
        <div class="modal-barcode-footer">
            <button class="btn btn-sm btn-outline-danger" onclick="downloadBarcode()">
                <i class="fas fa-download"></i> Download
            </button>
            <button class="btn btn-sm btn-outline-secondary" onclick="printBarcode()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>
</div>

<!-- Modal Foto -->
<div id="photoModal" class="photo-modal" style="display: none;" onclick="closePhotoModal()">
    <img id="modalPhoto" src="" alt="Bukti Pengiriman">
</div>

<style>

/* Payment Page Modern Styles */
.card-detail-modern {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 20px 35px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.payment-header {
    padding: 30px;
    position: relative;
    overflow: hidden;
}

.payment-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}

.payment-status-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    color: white;
}

.countdown-circle {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-left: auto;
}

.countdown-box {
    background: white;
    border-radius: 12px;
    padding: 10px 15px;
    min-width: 70px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.countdown-number {
    font-size: 28px;
    font-weight: 800;
    color: #e60012;
    display: block;
    line-height: 1;
}

.countdown-label {
    font-size: 10px;
    color: #6b7280;
    display: block;
    margin-top: 4px;
}

.countdown-separator {
    font-size: 28px;
    font-weight: 800;
    color: #e60012;
}

/* Info Card */
.info-card {
    background: #f8f9fa;
    border-radius: 20px;
    overflow: hidden;
    height: 100%;
}

.info-card-header {
    background: white;
    padding: 15px 20px;
    font-weight: 700;
    border-bottom: 1px solid #edf2f7;
}

.info-card-body {
    padding: 20px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #edf2f7;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: #6b7280;
    font-size: 13px;
}

.info-value {
    font-weight: 500;
    color: #1a202c;
}

/* Route Visual */
.route-visual {
    padding: 10px 0;
}

.route-point {
    display: flex;
    align-items: center;
    gap: 15px;
}

.route-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.route-dot.start {
    background: #10b981;
    box-shadow: 0 0 0 3px rgba(16,185,129,0.2);
}

.route-dot.end {
    background: #e60012;
    box-shadow: 0 0 0 3px rgba(230,0,18,0.2);
}

.route-line-vertical {
    padding-left: 5px;
    margin: 10px 0;
    color: #cbd5e1;
}

/* Payment Methods */
.payment-methods-modern {
    background: #f8f9fa;
    border-radius: 20px;
    overflow: hidden;
}

.payment-methods-header {
    background: white;
    padding: 15px 20px;
    font-weight: 700;
    border-bottom: 1px solid #edf2f7;
}

.payment-methods-body {
    padding: 20px;
}

.payment-card-qris, .payment-card-bank {
    background: white;
    border-radius: 16px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.payment-card-qris:hover, .payment-card-bank:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.payment-card-qris.active, .payment-card-bank.active {
    border-color: #e60012;
    background: #fff5f5;
}

.payment-radio input {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: #e60012;
}

/* QR Section */
.qr-card, .bank-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid #edf2f7;
}

.qr-card-header, .bank-card-header {
    background: #f8f9fa;
    padding: 15px 20px;
    font-weight: 700;
    border-bottom: 1px solid #edf2f7;
}

.qr-card-body {
    padding: 30px;
}

.qr-wrapper {
    display: inline-block;
    padding: 20px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.qr-image {
    width: 200px;
    height: 200px;
    object-fit: contain;
}

/* Bank Items */
.bank-item {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 15px;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: all 0.3s ease;
}

.bank-item:hover {
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transform: translateX(5px);
}

.bank-logo {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bank-logo i {
    font-size: 24px;
    color: #e60012;
}

.bank-info {
    flex: 1;
}

.btn-copy-bank {
    background: transparent;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-copy-bank:hover {
    background: #e60012;
    border-color: #e60012;
    color: white;
}

/* Upload Section */
.upload-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid #edf2f7;
}

.upload-card-header {
    background: #f8f9fa;
    padding: 15px 20px;
    font-weight: 700;
    border-bottom: 1px solid #edf2f7;
}

.upload-card-body {
    padding: 25px;
}

.upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    padding: 30px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fafbfc;
}

.upload-area:hover {
    border-color: #e60012;
    background: #fff5f5;
}

.preview-container {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 10px;
    position: relative;
}

.preview-image {
    position: relative;
    display: inline-block;
}

.preview-image img {
    max-width: 100px;
    max-height: 100px;
    border-radius: 8px;
}

.btn-remove-preview {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #ef4444;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: white;
}

.btn-confirm-payment {
    background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
    border: none;
    border-radius: 14px;
    padding: 14px 20px;
    font-weight: 700;
    color: white;
    transition: all 0.3s ease;
}

.btn-confirm-payment:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(230,0,18,0.3);
}

@media (max-width: 768px) {
    .payment-header {
        text-align: center;
    }
    
    .countdown-circle {
        margin: 20px auto 0;
    }
    
    .countdown-box {
        min-width: 55px;
        padding: 8px 10px;
    }
    
    .countdown-number {
        font-size: 20px;
    }
    
    .qr-image {
        width: 150px;
        height: 150px;
    }
    
    .bank-item {
        flex-wrap: wrap;
        text-align: center;
        justify-content: center;
    }
}
/* Additional styles for this page */
.card-detail {
    border: none;
    border-radius: 24px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    overflow: hidden;
    margin-bottom: 24px;
}
.card-header-red {
    background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
    color: white;
    padding: 18px 24px;
    font-weight: 700;
}
.card-header-orange {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    padding: 18px 24px;
    font-weight: 700;
}
.card-header-gray {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
    color: white;
    padding: 18px 24px;
    font-weight: 700;
}
.card-header-dark {
    background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
    color: white;
    padding: 18px 24px;
    font-weight: 700;
}
.card-body {
    padding: 24px;
}
.info-row {
    display: flex;
    padding: 12px 0;
    border-bottom: 1px solid #edf2f7;
}
.info-label {
    font-weight: 600;
    color: #4a5568;
    width: 140px;
}
.info-value {
    color: #1a202c;
    flex: 1;
}
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 20px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.85rem;
}
.status-badge-cancelled {
    background: #dc2626;
    color: white;
    padding: 8px 20px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.status-badge-request {
    background: #f59e0b;
    color: white;
    padding: 8px 20px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.price-large {
    font-size: 28px;
    font-weight: 800;
    color: #e60012;
}
.btn-back {
    background: white;
    border: 1.5px solid #e2e8f0;
    color: #4a5568;
    border-radius: 40px;
    padding: 10px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}
.btn-back:hover {
    border-color: #e60012;
    color: #e60012;
    transform: translateY(-1px);
}
.reason-box {
    background: #f8f9fa;
    padding: 16px;
    border-radius: 12px;
    border-left: 4px solid #dc2626;
    margin-top: 16px;
}
.reason-box-warning {
    border-left-color: #f59e0b;
}
.photo-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.photo-modal img {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}
.modal-barcode {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1050;
    align-items: center;
    justify-content: center;
}
.modal-barcode.show {
    display: flex;
}
.modal-barcode-content {
    background: white;
    border-radius: 24px;
    width: 90%;
    max-width: 400px;
    overflow: hidden;
    animation: modalPopIn 0.3s ease-out;
}
.modal-barcode-header {
    background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.modal-barcode-body {
    padding: 30px;
    text-align: center;
}
.modal-barcode-footer {
    padding: 15px 20px;
    border-top: 1px solid #edf2f7;
    display: flex;
    gap: 10px;
    justify-content: center;
}
.btn-close-modal {
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
}
.btn-toggle {
    background: transparent;
    border: none;
    color: white;
    cursor: pointer;
    float: right;
}
#map {
    height: 300px;
    border-radius: 16px;
    z-index: 1;
}
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline-item {
    position: relative;
    padding-bottom: 25px;
    border-left: 2px solid #e2e8f0;
    margin-left: 20px;
}
.timeline-item:last-child {
    border-left: none;
    padding-bottom: 0;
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
.timeline-photo {
    margin-top: 8px;
    cursor: pointer;
}
.timeline-photo img {
    max-width: 100px;
    border-radius: 8px;
}
.payment-detail {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 16px;
}
@keyframes modalPopIn {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
@media (max-width: 768px) {
    .info-row {
        flex-direction: column;
    }
    .info-label {
        width: 100%;
        margin-bottom: 4px;
    }
}

/* SweetAlert2 Custom Styles */
.swal2-popup {
    border-radius: 20px !important;
    font-family: 'Inter', sans-serif !important;
}

.swal2-title {
    font-weight: 700 !important;
    color: #1a1a2e !important;
}

.swal2-confirm {
    background: #e60012 !important;
    border-radius: 12px !important;
    padding: 10px 30px !important;
    font-weight: 600 !important;
}

.swal2-cancel {
    border-radius: 12px !important;
    padding: 10px 30px !important;
}

.swal2-timer-progress-bar {
    background: #e60012 !important;
}
</style>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let map = null;
let currentTrackingNumber = '';
let movingMarker = null;
let animationInterval = null;
let dashAnimationInterval = null;

// Preview upload file - FUNGSI YANG BENAR
function previewUploadFile(input) {
    const file = input.files[0];
    if (file) {
        // Validasi tipe file
        if (!file.type.match('image.*')) {
            Swal.fire({
                icon: 'warning',
                title: 'Format Tidak Valid',
                text: 'Silakan upload file gambar (JPG, PNG)',
                confirmButtonColor: '#e60012'
            });
            input.value = '';
            return;
        }
        
        // Validasi ukuran file (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'warning',
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 2MB',
                confirmButtonColor: '#e60012'
            });
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('previewImg');
            const uploadPreviewArea = document.getElementById('uploadPreviewArea');
            const uploadArea = document.querySelector('.upload-area');
            
            if (previewImg) {
                previewImg.src = e.target.result;
            }
            if (uploadPreviewArea) {
                uploadPreviewArea.style.display = 'block';
            }
            if (uploadArea) {
                uploadArea.style.display = 'none';
            }
        };
        reader.readAsDataURL(file);
    }
}

function removePreviewFile() {
    const fileInput = document.getElementById('payment_proof');
    const uploadPreviewArea = document.getElementById('uploadPreviewArea');
    const uploadArea = document.querySelector('.upload-area');
    
    if (fileInput) {
        fileInput.value = '';
    }
    if (uploadPreviewArea) {
        uploadPreviewArea.style.display = 'none';
    }
    if (uploadArea) {
        uploadArea.style.display = 'block';
    }
}

// Fungsi konfirmasi pembayaran yang diperbaiki
let selectedPaymentMethod = 'qris';

function selectPaymentMethod(method) {
    selectedPaymentMethod = method;
    const qrisSection = document.getElementById('qrisSection');
    const bankSection = document.getElementById('bankSection');
    const methodQris = document.getElementById('method_qris');
    const methodBank = document.getElementById('method_bank');
    const paymentCardQris = document.querySelector('.payment-card-qris');
    const paymentCardBank = document.querySelector('.payment-card-bank');
    
    if (method === 'qris') {
        if (methodQris) methodQris.checked = true;
        if (methodBank) methodBank.checked = false;
        if (qrisSection) qrisSection.style.display = 'block';
        if (bankSection) bankSection.style.display = 'none';
        if (paymentCardQris) paymentCardQris.classList.add('active');
        if (paymentCardBank) paymentCardBank.classList.remove('active');
    } else {
        if (methodBank) methodBank.checked = true;
        if (methodQris) methodQris.checked = false;
        if (qrisSection) qrisSection.style.display = 'none';
        if (bankSection) bankSection.style.display = 'block';
        if (paymentCardBank) paymentCardBank.classList.add('active');
        if (paymentCardQris) paymentCardQris.classList.remove('active');
    }
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => alert('Tersalin!'));
}

function showPhotoModal(url) {
    document.getElementById('modalPhoto').src = url;
    document.getElementById('photoModal').style.display = 'flex';
}

function closePhotoModal() {
    document.getElementById('photoModal').style.display = 'none';
}

function openBarcodeModal(trackingNumber) {
    currentTrackingNumber = trackingNumber;
    generateBarcode(trackingNumber);
    document.getElementById('barcodeTrackingNumber').innerText = trackingNumber;
    document.getElementById('barcodeModal').classList.add('show');
}

function closeBarcodeModal() {
    document.getElementById('barcodeModal').classList.remove('show');
}

function generateBarcode(trackingNumber) {
    const container = document.getElementById('barcodeContainer');
    if (!container) return;
    container.innerHTML = '';
    const qrDiv = document.createElement('div');
    qrDiv.id = 'qrCodeContainer';
    container.appendChild(qrDiv);
    new QRCode(qrDiv, { text: trackingNumber, width: 200, height: 200 });
}

function downloadBarcode() {
    const qrImage = document.querySelector('#qrCodeContainer img');
    const qrCanvas = document.querySelector('#qrCodeContainer canvas');
    if (qrImage) {
        const link = document.createElement('a');
        link.download = 'qrcode.png';
        link.href = qrImage.src;
        link.click();
    } else if (qrCanvas) {
        const link = document.createElement('a');
        link.download = 'qrcode.png';
        link.href = qrCanvas.toDataURL();
        link.click();
    } else {
        alert('QR Code belum dibuat.');
    }
}

function printBarcode() {
    const qrImage = document.querySelector('#qrCodeContainer img');
    const qrCanvas = document.querySelector('#qrCodeContainer canvas');
    let qrCodeSrc = '';
    if (qrImage) qrCodeSrc = qrImage.src;
    else if (qrCanvas) qrCodeSrc = qrCanvas.toDataURL();
    
    if (qrCodeSrc) {
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
            <head><title>Cetak QR Code Resi</title>
            <style>body{text-align:center;padding:50px;font-family:Arial}.qr-wrapper{margin:30px auto}img{width:200px;height:200px}.tracking-number{font-size:16px;font-weight:bold;margin-top:10px}</style>
            </head>
            <body>
                <div class="qr-wrapper"><img src="${qrCodeSrc}" width="200" height="200" /></div>
                <div class="tracking-number">${currentTrackingNumber}</div>
                <div class="note">Scan QR code untuk melacak pengiriman</div>
                <script>window.print();<\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    } else {
        alert('QR Code belum dibuat.');
    }
}

// Preview upload file - FUNGSI YANG BENAR DAN GLOBAL
window.previewUploadFile = function(input) {
    const file = input.files[0];
    if (file) {
        // Validasi tipe file
        if (!file.type.match('image.*')) {
            Swal.fire({
                icon: 'warning',
                title: 'Format Tidak Valid',
                text: 'Silakan upload file gambar (JPG, PNG)',
                confirmButtonColor: '#e60012'
            });
            input.value = '';
            return;
        }
        
        // Validasi ukuran file (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'warning',
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 2MB',
                confirmButtonColor: '#e60012'
            });
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('previewImg');
            const uploadPreviewArea = document.getElementById('uploadPreviewArea');
            const uploadArea = document.querySelector('.upload-area');
            
            if (previewImg) {
                previewImg.src = e.target.result;
            }
            if (uploadPreviewArea) {
                uploadPreviewArea.style.display = 'block';
            }
            if (uploadArea) {
                uploadArea.style.display = 'none';
            }
        };
        reader.readAsDataURL(file);
    }
};

window.removePreviewFile = function() {
    const fileInput = document.getElementById('payment_proof');
    const uploadPreviewArea = document.getElementById('uploadPreviewArea');
    const uploadArea = document.querySelector('.upload-area');
    
    if (fileInput) {
        fileInput.value = '';
    }
    if (uploadPreviewArea) {
        uploadPreviewArea.style.display = 'none';
    }
    if (uploadArea) {
        uploadArea.style.display = 'block';
    }
};

// Countdown timer
function startCountdown() {
    const expiry = new Date('{{ $shipment->payment_expired_at ?? now()->addHours(2) }}').getTime();
    const timer = document.getElementById('paymentExpiryTimer');
    if (!timer) return;
    
    const update = () => {
        const diff = expiry - new Date().getTime();
        if (diff <= 0) {
            timer.textContent = '00:00:00';
            clearInterval(window.countdownInterval);
            return;
        }
        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        timer.textContent = `${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
    };
    update();
    window.countdownInterval = setInterval(update, 1000);
}

// =====================================================
// LOAD DATA UNTUK PAID SHIPMENT
// =====================================================
@if($shipment->payment_status == 'paid')
const statusMap = {
    'pending': 'Menunggu Konfirmasi', 'picked_up': 'Paket Dijemput', 'in_transit': 'Dalam Perjalanan',
    'arrived_at_branch': 'Tiba di Cabang', 'out_for_delivery': 'Sedang Dikirim',
    'delivered': 'Pesanan Selesai', 'cancelled': 'Dibatalkan'
};
const statusIcon = {
    'pending': 'fa-clock', 'picked_up': 'fa-box-open', 'in_transit': 'fa-truck',
    'arrived_at_branch': 'fa-flag-checkered', 'out_for_delivery': 'fa-motorcycle',
    'delivered': 'fa-check-circle', 'cancelled': 'fa-times-circle'
};

fetch('/customer/tracking-data/{{ $shipment->id }}')
    .then(res => res.json())
    .then(data => {
        if (data.success) renderDetail(data);
        else document.getElementById('shipmentDetail').innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
    })
    .catch(err => {
        document.getElementById('shipmentDetail').innerHTML = `<div class="alert alert-danger">Gagal memuat data: ${err.message}</div>`;
    });

function renderDetail(data) {
    const s = data.shipment;
    const trackings = data.trackings || [];
    
    let html = `
        <div class="card-detail">
            <div class="card-header-red d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="fas fa-file-invoice me-2"></i> Detail Pengiriman</span>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-light" onclick="openBarcodeModal('${s.tracking_number}')">
                        <i class="fas fa-qrcode"></i> Tampilkan Barcode
                    </button>
                    <span class="status-badge status-${s.status}">
                        <i class="fas ${statusIcon[s.status] || 'fa-truck'}"></i> ${s.status_text || statusMap[s.status] || s.status}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row"><div class="info-label">No. Resi</div><div class="info-value"><strong>${s.tracking_number}</strong></div></div>
                        <div class="info-row"><div class="info-label">Tanggal Kirim</div><div class="info-value">${s.shipment_date}</div></div>
                        <div class="info-row"><div class="info-label">Estimasi Sampai</div><div class="info-value">${s.estimated_delivery_date}</div></div>
                        <div class="info-row"><div class="info-label">Berat</div><div class="info-value">${s.total_weight} kg</div></div>
                        <div class="info-row"><div class="info-label">Layanan</div><div class="info-value">${s.service_type || 'Reguler'}</div></div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row"><div class="info-label">Total Harga</div><div class="info-value price-large">Rp ${new Intl.NumberFormat('id-ID').format(s.total_price)}</div></div>
                        <div class="info-row"><div class="info-label">Metode Bayar</div><div class="info-value">${s.payment_method === 'cash' ? 'Tunai' : (s.payment_method === 'transfer' ? 'Transfer Bank' : 'E-Wallet')}</div></div>
                        <div class="info-row"><div class="info-label">Status Bayar</div><div class="info-value"><span class="badge bg-success">Lunas</span></div></div>
                        ${s.paid_at !== '-' ? `<div class="info-row"><div class="info-label">Tgl Bayar</div><div class="info-value">${s.paid_at}</div></div>` : ''}
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-detail">
            <div class="card-header-dark"><i class="fas fa-map-marked-alt me-2"></i> Rute Pengiriman</div>
            <div class="card-body">
                <div id="map"></div>
                <div class="row text-center mt-3">
                    <div class="col-6"><small class="text-muted">📍 Asal</small><p class="fw-bold">${s.origin_city}</p></div>
                    <div class="col-6"><small class="text-muted">🎯 Tujuan</small><p class="fw-bold">${s.destination_city}</p></div>
                </div>
            </div>
        </div>
    `;
    
    // Pengirim & Penerima
    html += `<div class="row">
        <div class="col-md-6 mb-3"><div class="card-detail"><div class="card-header-dark"><i class="fas fa-user me-2"></i> Pengirim</div>
        <div class="card-body"><div class="info-row"><div class="info-label">Nama</div><div class="info-value">${s.sender_name}</div></div>
        <div class="info-row"><div class="info-label">Telepon</div><div class="info-value">${s.sender_phone}</div></div>
        <div class="info-row"><div class="info-label">Alamat</div><div class="info-value">${s.sender_address}</div></div></div></div></div>
        <div class="col-md-6 mb-3"><div class="card-detail"><div class="card-header-dark"><i class="fas fa-user-check me-2"></i> Penerima</div>
        <div class="card-body"><div class="info-row"><div class="info-label">Nama</div><div class="info-value">${s.receiver_name}</div></div>
        <div class="info-row"><div class="info-label">Telepon</div><div class="info-value">${s.receiver_phone}</div></div>
        <div class="info-row"><div class="info-label">Alamat</div><div class="info-value">${s.receiver_address}</div></div></div></div></div>
    </div>`;
    
    // Informasi Barang
    html += `<div class="card-detail"><div class="card-header-dark"><i class="fas fa-box me-2"></i> Informasi Barang</div>
        <div class="card-body"><div class="row"><div class="col-md-3 mb-3">
        ${s.photo ? `<img src="${s.photo}" class="img-fluid rounded-3" style="width: 100px; height: 100px; object-fit: cover; cursor: pointer;" onclick="showPhotoModal('${s.photo}')">` : 
        `<div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;"><i class="fas fa-image fa-3x text-muted"></i></div>`}
        </div><div class="col-md-9"><div class="row"><div class="col-md-4"><small class="text-muted">Nama Barang</small><p class="fw-bold">${s.item_name}</p></div>
        <div class="col-md-4"><small class="text-muted">Kategori</small><p class="fw-bold">${s.item_category || '-'}</p></div>
        <div class="col-md-4"><small class="text-muted">Jumlah</small><p class="fw-bold">${s.quantity} pcs</p></div></div>
        ${s.notes ? `<div><small class="text-muted">Catatan</small><p>${s.notes}</p></div>` : ''}</div></div></div></div>`;
    
    // Detail Pembayaran
    html += `<div class="card-detail"><div class="card-header-dark"><i class="fas fa-receipt me-2"></i> Detail Pembayaran
        <button class="btn-toggle" onclick="togglePayment()"><i class="fas fa-chevron-down" id="paymentIcon"></i></button></div>
        <div class="card-body p-4" id="paymentBody"><div class="payment-detail">
            <div class="info-row"><div class="info-label">Ongkos Kirim</div><div class="info-value">Rp ${new Intl.NumberFormat('id-ID').format(s.shipping_cost || 0)}</div></div>
            <div class="info-row"><div class="info-label">Biaya Kurir</div><div class="info-value">Rp ${new Intl.NumberFormat('id-ID').format(s.courier_fee || 0)}</div></div>
            <div class="info-row"><div class="info-label">Asuransi</div><div class="info-value">Rp ${new Intl.NumberFormat('id-ID').format(s.insurance_amount || 0)}</div></div>
            <hr><div class="info-row"><div class="info-label fw-bold">Total</div><div class="info-value fw-bold text-danger">Rp ${new Intl.NumberFormat('id-ID').format(s.total_price)}</div></div>
        </div></div></div>`;
    
    // Riwayat Pengiriman
    html += `<div class="card-detail"><div class="card-header-dark"><i class="fas fa-map-marker-alt me-2"></i> Riwayat Pengiriman</div>
        <div class="card-body"><div class="timeline">`;
    
    if (trackings.length > 0) {
        [...trackings].reverse().forEach(t => {
            html += `<div class="timeline-item"><div class="timeline-icon"><i class="fas ${statusIcon[t.status] || 'fa-circle'} ${t.status === 'delivered' ? 'text-success' : (t.status === 'cancelled' ? 'text-danger' : 'text-muted')}"></i></div>
                <div class="timeline-content"><div class="d-flex justify-content-between"><strong>${statusMap[t.status] || t.status_text || t.status}</strong>
                <small class="text-muted">${t.tracked_at}</small></div><p class="mb-1">${t.description || 'Tidak ada deskripsi'}</p>
                <small class="text-muted">${t.location || '-'}</small>
                ${t.photo ? `<div class="timeline-photo" onclick="showPhotoModal('${t.photo}')"><img src="${t.photo}" alt="Bukti Pengiriman"><div><small><i class="fas fa-image"></i> Lihat Bukti</small></div></div>` : ''}
            </div></div>`;
        });
    } else {
        html += `<p class="text-muted text-center py-3">Belum ada riwayat tracking</p>`;
    }
    
    html += `</div></div></div>`;
    document.getElementById('shipmentDetail').innerHTML = html;
    
    if (s.origin_lat && s.origin_lng && s.destination_lat && s.destination_lng) {
        initMap(s.origin_lat, s.origin_lng, s.destination_lat, s.destination_lng, s.origin_city, s.destination_city, s.marker_lat, s.marker_lng, s.marker_icon, s.status);
    }
}

function initMap(lat1, lng1, lat2, lng2, city1, city2, markerLat, markerLng, markerIcon, status) {
    if (map) map.remove();
    if (dashAnimationInterval) clearInterval(dashAnimationInterval);
    if (animationInterval) clearInterval(animationInterval);
    
    const center = [(parseFloat(lat1) + parseFloat(lat2)) / 2, (parseFloat(lng1) + parseFloat(lng2)) / 2];
    map = L.map('map').setView(center, 10);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>',
        subdomains: 'abcd'
    }).addTo(map);
    
    const originIcon = L.divIcon({ html: '<div style="background: #28a745; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"></div>', iconSize: [16, 16] });
    L.marker([parseFloat(lat1), parseFloat(lng1)], { icon: originIcon }).bindPopup(`<b>📍 Asal</b><br>${city1}`).addTo(map);
    
    const destIcon = L.divIcon({ html: '<div style="background: #dc3545; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"></div>', iconSize: [16, 16] });
    L.marker([parseFloat(lat2), parseFloat(lng2)], { icon: destIcon }).bindPopup(`<b>🎯 Tujuan</b><br>${city2}`).addTo(map);
    
    const routeLine = L.polyline([[parseFloat(lat1), parseFloat(lng1)], [parseFloat(lat2), parseFloat(lng2)]], {
        color: '#e60012', weight: 4, opacity: 0.6, dashArray: '8, 8'
    }).addTo(map);
    
    if (status !== 'pending' && status !== 'delivered' && status !== 'cancelled') {
        let dashOffset = 0;
        dashAnimationInterval = setInterval(() => {
            dashOffset = (dashOffset + 1) % 16;
            routeLine.setStyle({ dashOffset: dashOffset });
        }, 100);
    }
    
    let vehicleIconHtml = '';
    if (markerIcon === 'fa-motorcycle') {
        vehicleIconHtml = '<div style="background: #ff9800; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.2);"><i class="fas fa-motorcycle" style="color: white; font-size: 18px;"></i></div>';
    } else if (markerIcon === 'fa-check-circle') {
        vehicleIconHtml = '<div style="background: #28a745; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.2);"><i class="fas fa-check-circle" style="color: white; font-size: 18px;"></i></div>';
    } else {
        vehicleIconHtml = '<div style="background: #e60012; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.2);"><i class="fas fa-truck" style="color: white; font-size: 16px;"></i></div>';
    }
    
    const vehicleIcon = L.divIcon({ html: vehicleIconHtml, iconSize: [32, 32] });
    movingMarker = L.marker([parseFloat(markerLat), parseFloat(markerLng)], { icon: vehicleIcon }).addTo(map);
    
    if (status !== 'delivered' && status !== 'pending' && status !== 'cancelled') {
        let step = 0;
        const steps = 50;
        const mLat = parseFloat(markerLat);
        const mLng = parseFloat(markerLng);
        const dLat = parseFloat(lat2);
        const dLng = parseFloat(lng2);
        const latStep = (dLat - mLat) / steps;
        const lngStep = (dLng - mLng) / steps;
        
        animationInterval = setInterval(() => {
            if (step >= steps) {
                clearInterval(animationInterval);
                return;
            }
            step++;
            const newLat = mLat + (latStep * step);
            const newLng = mLng + (lngStep * step);
            if (movingMarker) movingMarker.setLatLng([newLat, newLng]);
        }, 50);
    }
    
    map.fitBounds([[parseFloat(lat1), parseFloat(lng1)], [parseFloat(lat2), parseFloat(lng2)]]);
}

function togglePayment() {
    const body = document.getElementById('paymentBody');
    const icon = document.getElementById('paymentIcon');
    if (body.style.display === 'none') {
        body.style.display = 'block';
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    } else {
        body.style.display = 'none';
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    }
}
@endif

startCountdown();

function startPaymentCountdown() {
    const expiryDate = new Date('{{ $shipment->payment_expired_at }}').getTime();
    
    const updateTimer = () => {
        const now = new Date().getTime();
        const distance = expiryDate - now;
        
        if (distance <= 0) {
            document.getElementById('countdownDays').innerHTML = '<span class="countdown-number">00</span><span class="countdown-label">Hari</span>';
            document.getElementById('countdownHours').innerHTML = '<span class="countdown-number">00</span><span class="countdown-label">Jam</span>';
            document.getElementById('countdownMinutes').innerHTML = '<span class="countdown-number">00</span><span class="countdown-label">Menit</span>';
            document.getElementById('countdownSeconds').innerHTML = '<span class="countdown-number">00</span><span class="countdown-label">Detik</span>';
            clearInterval(window.countdownInterval);
            Swal.fire({
                icon: 'error',
                title: 'Pembayaran Kadaluarsa',
                text: 'Batas waktu pembayaran telah habis. Silakan buat pesanan baru.',
                confirmButtonColor: '#e60012'
            }).then(() => {
                window.location.reload();
            });
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById('countdownDays').innerHTML = `<span class="countdown-number">${days.toString().padStart(2, '0')}</span><span class="countdown-label">Hari</span>`;
        document.getElementById('countdownHours').innerHTML = `<span class="countdown-number">${hours.toString().padStart(2, '0')}</span><span class="countdown-label">Jam</span>`;
        document.getElementById('countdownMinutes').innerHTML = `<span class="countdown-number">${minutes.toString().padStart(2, '0')}</span><span class="countdown-label">Menit</span>`;
        document.getElementById('countdownSeconds').innerHTML = `<span class="countdown-number">${seconds.toString().padStart(2, '0')}</span><span class="countdown-label">Detik</span>`;
    };
    
    updateTimer();
    window.countdownInterval = setInterval(updateTimer, 1000);
}


function confirmPaymentWithSweetAlert() {
    const fileInput = document.getElementById('payment_proof');
    const file = fileInput ? fileInput.files[0] : null;
    
    if (!file) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Silakan upload bukti pembayaran terlebih dahulu',
            confirmButtonColor: '#e60012'
        });
        return;
    }
    
    // Ambil payment_code dari data shipment
    const paymentCode = '{{ $shipment->payment_code ?? '' }}';
    
    if (!paymentCode) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Kode pembayaran tidak ditemukan',
            confirmButtonColor: '#e60012'
        });
        return;
    }
    
    let paymentMethodText = selectedPaymentMethod === 'qris' ? 'QRIS / GoPay' : 'Transfer Bank';
    
    Swal.fire({
        title: 'Konfirmasi Pembayaran',
        html: `
            <div class="text-center">
                <i class="fas fa-money-bill-wave fa-3x text-success mb-3"></i>
                <p>Apakah Anda sudah melakukan pembayaran melalui</p>
                <h4 class="text-danger fw-bold">${paymentMethodText}</h4>
                <p>sebesar</p>
                <h3 class="text-danger fw-bold">Rp {{ number_format($shipment->total_price ?? 0, 0, ',', '.') }}</h3>
                <p class="mb-0">ke rekening yang dituju?</p>
                <small class="text-muted">Pastikan data transfer sudah benar</small>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Saya Sudah Bayar',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('payment_proof', file);
            formData.append('payment_code', paymentCode);  // ← TAMBAHKAN INI
            formData.append('_token', '{{ csrf_token() }}');
            
            Swal.fire({
                title: 'Mengirim Konfirmasi...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('/customer/confirm-payment-proof', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pembayaran Berhasil!',
                        html: `
                            <div class="text-center">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <p class="mb-2">Bukti pembayaran Anda telah kami terima.</p>
                                <p class="text-muted small">Pesanan akan segera diproses oleh tim kami.</p>
                            </div>
                        `,
                        confirmButtonColor: '#e60012',
                        confirmButtonText: 'Ke Dashboard'
                    }).then(() => {
                        window.location.href = '{{ route("customer.dashboard") }}';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message || 'Terjadi kesalahan, silakan coba lagi',
                        confirmButtonColor: '#e60012'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan jaringan. Silakan coba lagi.',
                    confirmButtonColor: '#e60012'
                });
            });
        }
    });
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        Swal.fire({
            icon: 'success',
            title: 'Tersalin!',
            text: 'Nomor berhasil disalin',
            timer: 1500,
            showConfirmButton: false
        });
    });
}

// Jalankan countdown saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    startPaymentCountdown();
});
</script>
@endsection