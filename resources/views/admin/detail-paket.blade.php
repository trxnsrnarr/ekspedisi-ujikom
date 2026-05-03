@extends('admin.layouts.app')

@section('title', 'Detail Paket - ' . $paket->tracking_number)

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold"><i class="fas fa-box me-2"></i> Detail Paket</h4>
        <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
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
                            <td>: {{ $paket->tracking_number }}</td>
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
                                    @endif">
                                    {{ strtoupper(str_replace('_', ' ', $paket->status)) }}
                                </span>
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
                        </tr>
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
                            <td>: <span class="badge bg-success">✓ LUNAS</span></td>
                        </tr>
                    </table>

                    @if($paket->status == 'pending' && is_null($paket->pickup_by_courier_id))
                    <form action="{{ route('admin.update.status.paket', $paket->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 mt-3">
                            <i class="fas fa-hand-holding"></i> Ambil Penjemputan
                        </button>
                    </form>
                    @endif

                    @if($paket->status == 'arrived_at_branch' && is_null($paket->courier_id))
                    <form action="{{ route('admin.update.status.paket', $paket->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 mt-3">
                            <i class="fas fa-hand-holding"></i> Ambil Pengiriman
                        </button>
                    </form>
                    @endif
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
                                <form action="{{ route('admin.upload.bukti.cash', $paket->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label small">Upload Bukti Pembayaran</label>
                                        <input type="file" name="payment_proof" class="form-control form-control-sm" accept="image/*" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                </form>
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
                                    <i class="fas fa-print"></i> Print
                                </button>
                                <button onclick="downloadQRCode({{ $paket->id }})" class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Form Tambah Tracking / Update Status -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold">
                        <i class="fas fa-plus-circle me-2"></i> 
                        @if($paket->pickup_by_courier_id && $paket->status != 'delivered')
                            Update Proses Penjemputan
                        @elseif($paket->courier_id && $paket->status != 'delivered')
                            Update Proses Pengiriman
                        @else
                            Update Status
                        @endif
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $pickedUpCount = $trackings->where('status', 'picked_up')->count();
                        $isPickupAssigned = !is_null($paket->pickup_by_courier_id);
                        $isDeliveryAssigned = !is_null($paket->courier_id);
                    @endphp
                    
                    <!-- FORM UNTUK PENJEMPUTAN -->
                    @if($isPickupAssigned && $paket->status != 'delivered' && $paket->status != 'in_transit' && $paket->status != 'arrived_at_branch')
                        
                        @if($pickedUpCount < 3)
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                @if($pickedUpCount == 0)
                                    Tahap 1 dari 3: Konfirmasi bahwa Anda sedang menuju lokasi penjemputan
                                @elseif($pickedUpCount == 1)
                                    Tahap 2 dari 3: Konfirmasi bahwa barang sudah dijemput
                                @elseif($pickedUpCount == 2)
                                    Tahap 3 dari 3: Konfirmasi bahwa Anda sedang menuju cabang asal
                                @endif
                            </div>
                            
                            <form action="{{ route('admin.tambah.tracking') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="shipment_id" value="{{ $paket->id }}">
                                
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="picked_up">📦 Proses Penjemputan</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Tahap Penjemputan</label>
                                    <select name="description" class="form-select" required>
                                        <option value="">Pilih Tahap</option>
                                        @if($pickedUpCount == 0)
                                            <option value="Menuju lokasi penjemputan">🚗 Menuju lokasi penjemputan</option>
                                        @endif
                                        @if($pickedUpCount == 1)
                                            <option value="Barang sudah dijemput">📦 Barang sudah dijemput</option>
                                        @endif
                                        @if($pickedUpCount == 2)
                                            <option value="Menuju cabang asal">🏢 Menuju cabang asal</option>
                                        @endif
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Lokasi</label>
                                    <input type="text" name="location" class="form-control" 
                                           placeholder="Masukkan lokasi saat ini" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Foto Bukti</label>
                                    <input type="file" name="photo" class="form-control" accept="image/*">
                                    <small class="text-muted">Upload foto sebagai bukti proses penjemputan (opsional)</small>
                                </div>
                                
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-save"></i> Konfirmasi Tahap {{ $pickedUpCount + 1 }}/3
                                </button>
                            </form>
                        @else
                            <div class="alert alert-success text-center">
                                <i class="fas fa-check-circle"></i> 
                                Proses penjemputan selesai! (3 dari 3 tahap sudah dikonfirmasi)
                            </div>
                        @endif
                        
                    <!-- FORM UNTUK PENGIRIMAN -->
                    @elseif($isDeliveryAssigned && $paket->status != 'delivered')
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Update status pengiriman paket
                        </div>
                        
                        <form action="{{ route('admin.tambah.tracking') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="shipment_id" value="{{ $paket->id }}">
                            
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="">Pilih Status</option>
                                    @if($paket->status == 'picked_up')
                                        <option value="in_transit">🚚 Dalam Perjalanan ke Cabang</option>
                                    @elseif($paket->status == 'in_transit')
                                        <option value="arrived_at_branch">🏢 Tiba di Cabang Tujuan</option>
                                    @elseif($paket->status == 'arrived_at_branch')
                                        <option value="out_for_delivery">🛵 Sedang Diantar ke Penerima</option>
                                    @elseif($paket->status == 'out_for_delivery')
                                        <option value="delivered">✅ Sudah Diterima (Delivered)</option>
                                    @endif
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="location" class="form-control" 
                                       value="{{ $paket->status == 'arrived_at_branch' ? $paket->destinationBranch->city ?? '' : '' }}"
                                       placeholder="Masukkan lokasi saat ini" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea name="description" class="form-control" rows="3" 
                                    placeholder="Contoh: Paket telah sampai di cabang tujuan"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Foto Bukti</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                                <small class="text-muted">Upload foto sebagai bukti (opsional)</small>
                            </div>
                            
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                        </form>
                        
                    @elseif(is_null($paket->pickup_by_courier_id) && is_null($paket->courier_id))
                        <div class="alert alert-warning text-center">
                            <i class="fas fa-clock"></i> Tugas belum diambil.<br>
                            Silakan ambil tugas terlebih dahulu.
                        </div>
                    @elseif($paket->status == 'delivered')
                        <div class="alert alert-success text-center">
                            <i class="fas fa-check-circle"></i> Paket sudah selesai (Delivered).
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Riwayat Tracking dengan Foto -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="fw-bold"><i class="fas fa-history me-2"></i> Riwayat Tracking</h6>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    @if($trackings->count() > 0)
                        @foreach($trackings as $index => $track)
                        <div class="d-flex mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                            <div class="me-3 text-center">
                                <div class="rounded-circle bg-danger text-white" style="width: 35px; height: 35px; line-height: 35px; text-align: center;">
                                    {{ $index + 1 }}
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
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
@endsection

@push('styles')
<style>
.bg-purple { background-color: #9333ea; }
.payment-proof-img { transition: transform 0.2s; cursor: pointer; }
.payment-proof-img:hover { transform: scale(1.02); }

@media print {
    .sidebar, .navbar-top, .btn, .alert, .dropdown, .card-header .btn, form, .col-md-6:first-child {
        display: none !important;
    }
    .col-md-6 {
        width: 100% !important;
    }
    .main-content {
        margin: 0 !important;
        padding: 0 !important;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
// Generate QR Code saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    new QRCode(document.getElementById("qr-code-{{ $paket->id }}"), {
        text: "{{ $paket->tracking_number }}",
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
        alert('QR Code belum siap');
        return;
    }
    
    var link = document.createElement('a');
    var trackingNumber = '{{ $paket->tracking_number }}';
    link.download = 'qr_' + trackingNumber + '.png';
    link.href = canvas.toDataURL();
    link.click();
}

function printQRCode(id) {
    var qrDiv = document.getElementById('qr-code-' + id);
    var canvas = qrDiv.querySelector('canvas');
    var trackingNumber = '{{ $paket->tracking_number }}';
    
    if (!canvas) {
        alert('QR Code belum siap');
        return;
    }
    
    var printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Print QR Code - ${trackingNumber}</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                .qr-container { margin: 0 auto; }
                img { max-width: 300px; }
                .tracking-number { margin-top: 20px; font-family: monospace; font-size: 16px; }
            </style>
        </head>
        <body>
            <div class="qr-container">
                <h3>QR Code Resi</h3>
                <img src="${canvas.toDataURL()}">
                <div class="tracking-number">${trackingNumber}</div>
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