@extends('admin.layouts.app')

@section('title', 'Detail Paket - ' . $paket->tracking_number)

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold"><i class="fas fa-box me-2"></i> Detail Paket</h4>
        <a href="{{ route('admin.monitoring') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Monitoring
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Informasi Paket -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold"><i class="fas fa-info-circle me-2"></i> Informasi Pengiriman</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="35%"><strong>No. Resi</strong></td>
                            <td>: <strong class="text-danger">{{ $paket->tracking_number }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>: 
                                <span class="badge 
                                    @if($paket->status == 'pending') bg-warning text-dark
                                    @elseif($paket->status == 'picked_up') bg-info text-dark
                                    @elseif($paket->status == 'in_transit') bg-primary
                                    @elseif($paket->status == 'arrived_at_branch') bg-purple
                                    @elseif($paket->status == 'out_for_delivery') bg-secondary
                                    @elseif($paket->status == 'delivered') bg-success
                                    @elseif($paket->status == 'cancelled') bg-danger
                                    @endif">
                                    {{ strtoupper(str_replace('_', ' ', $paket->status)) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Tipe Pengiriman</strong></td>
                            <td>: 
                                @if($paket->delivery_type == 'pickup')
                                    🏠 Pickup (Jemput ke Rumah)
                                @else
                                    📦 Dropoff (Antar ke Cabang)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Pengirim</strong></td>
                            <td>: {{ $paket->sender_name }} ({{ $paket->sender_phone }})</td>
                        </tr>
                        <tr>
                            <td><strong>Alamat Pengirim</strong></td>
                            <td>: {{ $paket->sender_address }}</td>
                        </tr>
                        <tr>
                            <td><strong>Penerima</strong></td>
                            <td>: {{ $paket->receiver_name }} ({{ $paket->receiver_phone }})</td>
                        </tr>
                        </td>
                            <td><strong>Alamat Penerima</strong></td>
                            <td>: {{ $paket->receiver_address }}</td>
                        </tr>
                        <tr>
                            <td><strong>Berat</strong></td>
                            <td>: {{ $paket->total_weight }} kg</td>
                        </tr>
                        <tr>
                            <td><strong>Biaya</strong></td>
                            <td>: Rp {{ number_format($paket->total_price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Metode Pembayaran</strong></td>
                            <td>: 
                                @if($paket->payment_method == 'cash')
                                    <span class="badge bg-success">💰 TUNAI</span>
                                @elseif($paket->payment_method == 'transfer')
                                    <span class="badge bg-info">🏦 TRANSFER BANK</span>
                                @elseif($paket->payment_method == 'e-wallet')
                                    <span class="badge bg-primary">📱 E-WALLET</span>
                                @else
                                    <span class="badge bg-secondary">{{ strtoupper($paket->payment_method ?? '-') }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Status Pembayaran</strong></td>
                            <td>: 
                                @if($paket->payment_status == 'paid')
                                    <span class="badge bg-success">✓ LUNAS</span>
                                    <small class="text-muted ms-2">{{ $paket->paid_at ? \Carbon\Carbon::parse($paket->paid_at)->format('d/m/Y H:i') : '' }}</small>
                                @else
                                    <span class="badge bg-warning text-dark">⏱ BELUM DIBAYAR</span>
                                @endif
                            </td>
                        </tr>
                        @if($paket->notes)
                        <tr>
                            <td><strong>Catatan</strong></td>
                            <td>: {{ $paket->notes }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <!-- Informasi Pembayaran & QR Code -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold"><i class="fas fa-credit-card me-2"></i> Informasi Pembayaran & QR Code</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Kolom Kiri: Bukti Pembayaran -->
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-image me-1"></i> Bukti Pembayaran</h6>
                            
                            @if($paket->payment_method == 'cash')
                                <div class="alert alert-info small">
                                    <i class="fas fa-info-circle"></i> Pembayaran TUNAI
                                </div>
                            @else
                                <div class="alert alert-success small">
                                    <i class="fas fa-check-circle"></i> {{ strtoupper($paket->payment_method) }}
                                </div>
                            @endif
                            
                            @if($paket->payment_proof)
                                <div class="mt-2 text-center">
                                    <img src="{{ asset('storage/' . $paket->payment_proof) }}" 
                                         class="payment-proof-img img-fluid rounded border" 
                                         style="max-height: 150px; cursor: pointer;"
                                         onclick="previewImage('{{ asset('storage/' . $paket->payment_proof) }}')">
                                    <small class="text-muted d-block">Klik untuk memperbesar</small>
                                </div>
                            @else
                                <div class="text-center text-muted py-3 border rounded">
                                    <i class="fas fa-image fa-2x mb-1 d-block"></i>
                                    <small>Belum ada bukti pembayaran</small>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Kolom Kanan: QR Code -->
                        <div class="col-md-6 text-center">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-qrcode me-1"></i> QR Code Resi</h6>
                            <div id="qr-code-{{ $paket->id }}" class="d-inline-block p-2 bg-white rounded border"></div>
                            <small class="text-muted d-block mt-2">{{ $paket->tracking_number }}</small>
                            <div class="mt-2">
                                <button onclick="printQRCode({{ $paket->id }})" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-print"></i> Print QR
                                </button>
                                <button onclick="downloadQRCode({{ $paket->id }})" class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Download QR
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Kurir -->
            <div class="card shadow-sm border-0 rounded-4 mt-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold"><i class="fas fa-motorcycle me-2"></i> Informasi Kurir</h6>
                </div>
                <div class="card-body">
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
            </div>
        </div>
    </div>

    <!-- Informasi Barang -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold"><i class="fas fa-box-open me-2"></i> Informasi Barang</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Nama Barang:</strong><br>
                            {{ $paket->item_name ?? '-' }}
                        </div>
                        <div class="col-md-4">
                            <strong>Kategori:</strong><br>
                            {{ $paket->item_category ?? '-' }}
                        </div>
                        <div class="col-md-4">
                            <strong>Jumlah:</strong><br>
                            {{ $paket->quantity ?? 1 }} pcs
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Layanan:</strong><br>
                            {{ ucfirst($paket->service_type ?? 'Reguler') }}
                        </div>
                        <div class="col-md-4">
                            <strong>Cabang Asal:</strong><br>
                            {{ $paket->originBranch->name ?? '-' }} ({{ $paket->originBranch->city ?? '-' }})
                        </div>
                        <div class="col-md-4">
                            <strong>Cabang Tujuan:</strong><br>
                            {{ $paket->destinationBranch->name ?? '-' }} ({{ $paket->destinationBranch->city ?? '-' }})
                        </div>
                    </div>
                    @if($paket->photo)
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <strong>Foto Barang:</strong><br>
                            <img src="{{ asset('storage/' . $paket->photo) }}" 
                                 class="img-fluid rounded border mt-2" 
                                 style="max-height: 150px; cursor: pointer;"
                                 onclick="previewImage('{{ asset('storage/' . $paket->photo) }}')">
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Tracking -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold"><i class="fas fa-history me-2"></i> Riwayat Tracking</h6>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    @if($trackings->count() > 0)
                        @foreach($trackings as $index => $track)
                        <div class="d-flex mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                            <div class="me-3 text-center">
                                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    {{ $index + 1 }}
                                </div>
                            </div>
                            <div class="flex-grow-1">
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
                                        @else
                                            {{ strtoupper(str_replace('_', ' ', $track->status)) }}
                                        @endif
                                    </strong>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($track->tracked_at)->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <small class="text-muted d-block mb-1">
                                    <i class="fas fa-map-marker-alt"></i> {{ $track->location ?? '-' }}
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
                                    <small class="text-muted d-block">Klik foto untuk memperbesar</small>
                                </div>
                                @else
                                <div class="mt-2 text-muted">
                                    <small><i class="fas fa-image"></i> Tidak ada foto</small>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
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
@endsection

@push('styles')
<style>
.bg-purple { background-color: #9333ea; }
.payment-proof-img { transition: transform 0.2s; cursor: pointer; }
.payment-proof-img:hover { transform: scale(1.02); }
.info-row {
    display: flex;
    padding: 8px 0;
}
.info-label {
    width: 120px;
    font-weight: 600;
    color: #4a5568;
}
.info-value {
    flex: 1;
    color: #1a202c;
}

@media print {
    .sidebar, .navbar-top, .btn, .alert, .dropdown, .card-header .btn, form {
        display: none !important;
    }
    .col-md-6 {
        width: 100% !important;
    }
    .main-content {
        margin: 0 !important;
        padding: 0 !important;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        page-break-inside: avoid;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
// Generate QR Code saat halaman dimuat - DENGAN URL TRACKING
document.addEventListener('DOMContentLoaded', function() {
    var trackingNumber = '{{ $paket->tracking_number }}';
    // Hanya nomor resi, bukan URL
    var qrText = trackingNumber;
    
    new QRCode(document.getElementById("qr-code-{{ $paket->id }}"), {
        text: qrText,
        width: 150,
        height: 150,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
});

function downloadQRCode(id) {
    var qrDiv = document.getElementById('qr-code-' + id);
    var canvas = qrDiv.querySelector('canvas');
    
    if (!canvas) {
        Swal.fire('Gagal!', 'QR Code belum siap', 'error');
        return;
    }
    
    var link = document.createElement('a');
    var trackingNumber = '{{ $paket->tracking_number }}';
    link.download = 'QR_' + trackingNumber + '.png';
    link.href = canvas.toDataURL();
    link.click();
    
    Swal.fire('Berhasil!', 'QR Code berhasil di download', 'success');
}

function printQRCode(id) {
    var qrDiv = document.getElementById('qr-code-' + id);
    var canvas = qrDiv.querySelector('canvas');
    var trackingNumber = '{{ $paket->tracking_number }}';
    
    if (!canvas) {
        Swal.fire('Gagal!', 'QR Code belum siap', 'error');
        return;
    }
    
    var printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>QR Code - ${trackingNumber}</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                .qr-container { margin: 0 auto; }
                img { max-width: 300px; }
                .tracking-number { margin-top: 20px; font-family: monospace; font-size: 16px; font-weight: bold; color: #e60012; }
                .title { font-size: 20px; margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <div class="qr-container">
                <h3 class="title">QR Code Resi Pengiriman</h3>
                <img src="${canvas.toDataURL()}">
                <div class="tracking-number">${trackingNumber}</div>
                <p style="margin-top: 30px; color: #666;">Scan QR Code untuk melacak status pengiriman</p>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function previewImage(src) {
    $('#modalImage').attr('src', src);
    $('#imageModal').modal('show');
}
</script>
@endpush