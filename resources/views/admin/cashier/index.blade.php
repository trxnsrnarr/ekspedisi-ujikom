@extends('admin.layouts.app')

@section('title', 'Kasir - Ekspedisi Online')

@section('content')
<style>
    .cashier-stats {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border-radius: 20px;
        padding: 20px;
        color: white;
    }
    .cashier-stats h3 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 0;
    }
    .cashier-stats p {
        margin-bottom: 0;
        opacity: 0.9;
    }
    .order-card-cashier {
        background: white;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 12px;
        border-left: 4px solid #e60012;
        transition: all 0.3s;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .order-card-cashier:hover {
        transform: translateX(3px);
        box-shadow: 0 4px 15px rgba(230,0,18,0.15);
    }
    .btn-confirm {
        background: #10b981;
        color: white;
        border: none;
        border-radius: 40px;
        padding: 8px 20px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-confirm:hover {
        background: #059669;
        transform: scale(1.02);
        color: white;
    }
    .btn-create-order {
        background: #e60012;
        color: white;
        border-radius: 40px;
        padding: 12px 24px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
        border: none;
    }
    .btn-create-order:hover {
        background: #cc0010;
        transform: translateY(-2px);
        color: white;
    }
    .modal-content-cashier {
        border-radius: 20px;
        border: none;
    }
    .modal-header-cashier {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        color: white;
        border-radius: 20px 20px 0 0;
        padding: 15px 20px;
    }
    .nav-pills-cashier .nav-link {
        border-radius: 40px;
        padding: 10px 24px;
        font-weight: 600;
    }
    .nav-pills-cashier .nav-link.active {
        background: #e60012;
    }
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-delivered { background: #d1fae5; color: #059669; }
    .status-pending { background: #fef3c7; color: #d97706; }
    .status-picked_up { background: #dbeafe; color: #2563eb; }
    .status-in_transit { background: #e0e7ff; color: #4f46e5; }
    .badge-outgoing { background: #fee2e2; color: #dc2626; }
    .badge-incoming { background: #d1fae5; color: #059669; }
    .branch-badge {
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 12px;
        background: #f3f4f6;
        display: inline-block;
    }

    .btn-confirm:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    .required-field {
        color: #dc2626;
        margin-left: 4px;
    }

    /* Tambahkan di bagian style */
.btn-action {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.2s;
    margin: 0 2px;
}
.btn-edit {
    background: #f59e0b;
    color: white;
    border: none;
}
.btn-edit:hover {
    background: #d97706;
    transform: translateY(-1px);
    color: white;
}
.btn-delete {
    background: #ef4444;
    color: white;
    border: none;
}
.btn-delete:hover {
    background: #dc2626;
    transform: translateY(-1px);
    color: white;
}
.btn-view {
    background: #e60012;
    color: white;
    border: none;
}
.btn-view:hover {
    background: #cc0010;
    transform: translateY(-1px);
    color: white;
}
.action-buttons-group {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
    justify-content: flex-end;
}

/* Action buttons */
.action-buttons-group .btn-sm {
    padding: 4px 8px;
    margin: 0 2px;
    font-size: 12px;
}
.action-buttons-group .btn-sm i {
    margin-right: 0;
}
.btn-warning {
    background-color: #f59e0b;
    border-color: #f59e0b;
    color: white;
}
.btn-warning:hover {
    background-color: #d97706;
    border-color: #d97706;
}
</style>

<div class="container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="fas fa-cash-register me-2 text-danger"></i> Kasir</h4>
            <p class="text-muted">Kelola pembayaran dan buat pesanan offline</p>
        </div>
        <a href="{{ route('admin.cashier.create') }}" class="btn-create-order">
            <i class="fas fa-plus-circle me-2"></i> Pesanan Baru
        </a>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="cashier-stats">
                <p><i class="fas fa-clock me-2"></i> Menunggu Pembayaran</p>
                <h3>{{ $stats['pending_payments'] ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cashier-stats" style="background: linear-gradient(135deg, #2563eb, #1e40af);">
                <p><i class="fas fa-check-circle me-2"></i> Pembayaran Hari Ini</p>
                <h3>{{ $stats['today_payments'] ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cashier-stats" style="background: linear-gradient(135deg, #10b981, #059669);">
                <p><i class="fas fa-money-bill-wave me-2"></i> Revenue Hari Ini</p>
                <h3>Rp {{ number_format($stats['today_revenue'] ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-pills mb-4 nav-pills-cashier" id="cashierTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pending-tab" data-bs-toggle="pill" data-bs-target="#pending" type="button" role="tab">
                <i class="fas fa-hourglass-half me-2"></i> Menunggu Bayar
                <span class="badge bg-danger ms-2">{{ $stats['pending_payments'] ?? 0 }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="history-out-tab" data-bs-toggle="pill" data-bs-target="#history-out" type="button" role="tab">
                <i class="fas fa-truck me-2"></i> Riwayat Pengiriman (Dari Cabang Ini)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="history-in-tab" data-bs-toggle="pill" data-bs-target="#history-in" type="button" role="tab">
                <i class="fas fa-flag-checkered me-2"></i> Riwayat Penerimaan (Ke Cabang Ini)
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Tab Menunggu Bayar -->
        <div class="tab-pane fade show active" id="pending" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    @forelse($pendingOrders as $order)
                    <div class="order-card-cashier" data-order-id="{{ $order->id }}">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div class="fw-bold text-danger">{{ $order->tracking_number }}</div>
                                <div class="small text-muted">
                                    <i class="fas fa-calendar me-1"></i> {{ $order->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="small text-muted">Pengirim</div>
                                <div class="fw-semibold">{{ $order->sender_name }}</div>
                                <div class="small text-muted">Penerima: {{ $order->receiver_name }}</div>
                            </div>
                            <div class="col-md-2">
                                <div class="small text-muted">Total</div>
                                <div class="fw-bold text-danger">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                                <div class="small text-muted">{{ ucfirst($order->payment_method) }}</div>
                            </div>
                            <div class="col-md-3 text-end">
                                <button class="btn-confirm" onclick="openConfirmModal('{{ $order->id }}', '{{ $order->tracking_number }}', '{{ $order->total_price }}', '{{ $order->payment_method }}')">
                                    <i class="fas fa-check-circle me-1"></i> Konfirmasi Bayar
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada pesanan yang menunggu pembayaran</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Tab Riwayat Pengiriman (Dari Cabang Ini) -->
        <div class="tab-pane fade" id="history-out" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-truck text-danger me-2"></i> Riwayat Pengiriman dari Cabang Ini</span>
                    <a href="{{ route('admin.cashier.export-pengiriman') }}" class="btn btn-success btn-sm rounded-pill px-3">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal Bayar</th>
                                    <th>No. Resi</th>
                                    <th>Pengirim</th>
                                    <th>Penerima</th>
                                    <th>Kota Tujuan</th>
                                    <th>Total</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($outgoingHistory as $order)
                                <tr>
                                    <td>{{ $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y H:i') : '-' }}</td>
                                    <td><strong>{{ $order->tracking_number }}</strong></td>
                                    <td>{{ $order->sender_name }}</td>
                                    <td>{{ $order->receiver_name }}</td>
                                    <td>{{ $order->destinationBranch->city ?? '-' }}</td>
                                    <td class="text-danger fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>{{ ucfirst($order->payment_method) }}</td>
                                    <td>
                                        @if($order->status == 'delivered')
                                            <span class="badge bg-success rounded-pill">Selesai</span>
                                        @elseif($order->status == 'pending')
                                            <span class="badge bg-warning text-dark rounded-pill">Diproses</span>
                                        @else
                                            <span class="badge bg-info rounded-pill">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                                        @endif
                                    </td>
                                    <td class="action-buttons-group">
                                        <a href="{{ route('admin.cashier.paket.detail', $order->id) }}" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.cashier.edit', $order->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteOrder({{ $order->id }}, '{{ $order->tracking_number }}')" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="9" class="text-center py-4">Belum ada riwayat pengiriman dari cabang ini</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Riwayat Penerimaan (Ke Cabang Ini) -->
        <div class="tab-pane fade" id="history-in" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-flag-checkered text-danger me-2"></i> Riwayat Penerimaan ke Cabang Ini</span>
                    <a href="{{ route('admin.cashier.export-penerimaan') }}" class="btn btn-success btn-sm rounded-pill px-3">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal Bayar</th>
                                    <th>No. Resi</th>
                                    <th>Pengirim</th>
                                    <th>Penerima</th>
                                    <th>Kota Asal</th>
                                    <th>Total</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($incomingHistory as $order)
                                <tr>
                                    <td>{{ $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y H:i') : '-' }}</td>
                                    <td><strong>{{ $order->tracking_number }}</strong></td>
                                    <td>{{ $order->sender_name }}</td>
                                    <td>{{ $order->receiver_name }}</td>
                                    <td>{{ $order->originBranch->city ?? '-' }}</td>
                                    <td class="text-danger fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>{{ ucfirst($order->payment_method) }}</td>
                                    <td>
                                        @if($order->status == 'delivered')
                                            <span class="badge bg-success rounded-pill">Selesai</span>
                                        @elseif($order->status == 'pending')
                                            <span class="badge bg-warning text-dark rounded-pill">Diproses</span>
                                        @else
                                            <span class="badge bg-info rounded-pill">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                                        @endif
                                    </td>
                                    <td class="action-buttons-group">
                                        <a href="{{ route('admin.cashier.paket.detail', $order->id) }}" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="9" class="text-center py-4">Belum ada riwayat penerimaan ke cabang ini</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Semua Pengiriman (Dari Cabang Ini) -->
        <div class="tab-pane fade" id="all-out" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal Order</th>
                                    <th>No. Resi</th>
                                    <th>Pengirim</th>
                                    <th>Penerima</th>
                                    <th>Kota Tujuan</th>
                                    <th>Total</th>
                                    <th>Status Bayar</th>
                                    <th>Status Kirim</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($outgoingAll as $order)
                                <tr>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td><strong>{{ $order->tracking_number }}</strong></td>
                                    <td>{{ $order->sender_name }}</td>
                                    <td>{{ $order->receiver_name }}</td>
                                    <td>{{ $order->destinationBranch->city ?? '-' }}</td>
                                    <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($order->payment_status == 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $order->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                    <td class="action-buttons-group">
                                        <a href="{{ route('admin.cashier.paket.detail', $order->id) }}" class="btn btn-view btn-action">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($order->payment_status != 'paid')
                                        <button onclick="openEditModal({{ $order->id }})" class="btn btn-edit btn-action">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @endif
                                        <button onclick="deleteOrder({{ $order->id }}, '{{ $order->tracking_number }}')" class="btn btn-delete btn-action">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="9" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2 d-block"></i>
                                    Belum ada pengiriman dari cabang ini
                                </td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Semua Penerimaan (Ke Cabang Ini) -->
        <div class="tab-pane fade" id="all-in" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal Order</th>
                                    <th>No. Resi</th>
                                    <th>Pengirim</th>
                                    <th>Penerima</th>
                                    <th>Kota Asal</th>
                                    <th>Total</th>
                                    <th>Status Bayar</th>
                                    <th>Status Kirim</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($incomingAll as $order)
                                <tr>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td><strong>{{ $order->tracking_number }}</strong></td>
                                    <td>{{ $order->sender_name }}</td>
                                    <td>{{ $order->receiver_name }}</td>
                                    <td>{{ $order->originBranch->city ?? '-' }}</td>
                                    <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($order->payment_status == 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $order->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                    <td class="action-buttons-group">
                                        <a href="{{ route('admin.cashier.paket.detail', $order->id) }}" class="btn btn-view btn-action">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($order->payment_status != 'paid')
                                        <button onclick="openEditModal({{ $order->id }})" class="btn btn-edit btn-action">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @endif
                                        <button onclick="deleteOrder({{ $order->id }}, '{{ $order->tracking_number }}')" class="btn btn-delete btn-action">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="9" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2 d-block"></i>
                                    Belum ada penerimaan ke cabang ini
                                </td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Pembayaran (UPDATE) -->
<div class="modal fade" id="confirmPaymentModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-cashier">
            <div class="modal-header-cashier">
                <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i> Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="confirmPaymentForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="shipment_id" id="confirm_shipment_id">
                    <input type="hidden" name="payment_method" id="confirm_payment_method">
                    
                    <div class="text-center mb-3">
                        <div class="bg-light p-3 rounded-3">
                            <small class="text-muted">Nomor Resi</small>
                            <h5 class="fw-bold" id="confirm_tracking_number">-</h5>
                        </div>
                    </div>
                    
                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="row">
                            <div class="col-6 text-center border-end">
                                <small class="text-muted">Total Pembayaran</small>
                                <h4 class="text-danger fw-bold" id="confirm_amount">Rp 0</h4>
                            </div>
                            <div class="col-6 text-center">
                                <small class="text-muted">Metode Pembayaran</small>
                                <div class="fw-bold" id="confirm_method_display">-</div>
                            </div>
                        </div>
                    </div>
                    
                    <div id="cashMethodSection" style="display: none;">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Pembayaran tunai akan langsung dikonfirmasi oleh kasir.
                        </div>
                    </div>
                    
                    <div id="nonCashMethodSection" style="display: none;">
                        <div class="text-center mb-3">
                            <h6 class="fw-bold">Scan QR Code untuk Membayar</h6>
                            <div class="bg-white p-3 rounded d-inline-block shadow-sm">
                                <img id="qrCodeImage" src="" alt="QR Code" style="max-width: 200px;">
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">Kode Pembayaran: <strong id="paymentCodeDisplay">-</strong></small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Upload Bukti Pembayaran <span class="required-field">*</span></label>
                            <input type="file" name="payment_proof" id="payment_proof_input" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG (max 2MB)</small>
                            <div id="proofPreview" class="mt-2" style="display: none;">
                                <img id="proofPreviewImg" class="img-thumbnail" style="max-width: 100px;">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="notesSection">
                        <label class="form-label fw-semibold">Catatan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Pembayaran tunai di kasir"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-3 pb-4">
                <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-danger px-4 rounded-pill" id="confirmSubmitBtn" onclick="submitPaymentConfirmation()">
                    <i class="fas fa-check-circle me-1"></i> Konfirmasi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ===================================================== -->
<!-- MODAL EDIT PESANAN (TAMBAHKAN DI SINI) -->
<!-- ===================================================== -->
<div class="modal fade" id="editOrderModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Pesanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editOrderForm">
                @csrf
                @method('PUT')
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <input type="hidden" name="shipment_id" id="edit_shipment_id">
                    
                    <!-- Data Pengirim -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-light fw-semibold">Data Pengirim</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Nama</label>
                                    <input type="text" name="sender_name" id="edit_sender_name" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Telepon</label>
                                    <input type="text" name="sender_phone" id="edit_sender_phone" class="form-control form-control-sm">
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="form-label small fw-bold">Alamat</label>
                                    <textarea name="sender_address" id="edit_sender_address" class="form-control form-control-sm" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Data Penerima -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-light fw-semibold">Data Penerima</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Nama</label>
                                    <input type="text" name="receiver_name" id="edit_receiver_name" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Telepon</label>
                                    <input type="text" name="receiver_phone" id="edit_receiver_phone" class="form-control form-control-sm">
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="form-label small fw-bold">Alamat</label>
                                    <textarea name="receiver_address" id="edit_receiver_address" class="form-control form-control-sm" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Barang -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-light fw-semibold">Informasi Barang</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Nama Barang</label>
                                    <input type="text" name="item_name" id="edit_item_name" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Berat (kg)</label>
                                    <input type="number" step="0.1" name="total_weight" id="edit_weight" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Jumlah</label>
                                    <input type="number" name="quantity" id="edit_quantity" class="form-control form-control-sm">
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="form-label small fw-bold">Catatan</label>
                                    <textarea name="notes" id="edit_notes" class="form-control form-control-sm" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Harga -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-light fw-semibold">Harga</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Ongkos Kirim</label>
                                    <input type="number" name="shipping_cost" id="edit_shipping_cost" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small fw-bold">Total Harga</label>
                                    <input type="number" name="total_price" id="edit_total_price" class="form-control form-control-sm fw-bold text-danger">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let currentOrderId = null;
let currentPaymentMethod = null;

function openConfirmModal(id, trackingNumber, amount, paymentMethod) {
    currentOrderId = id;
    currentPaymentMethod = paymentMethod;
    
    document.getElementById('confirm_shipment_id').value = id;
    document.getElementById('confirm_tracking_number').innerText = trackingNumber;
    document.getElementById('confirm_amount').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    document.getElementById('confirm_method_display').innerHTML = paymentMethod === 'cash' ? 'Tunai' : (paymentMethod === 'transfer' ? 'Transfer Bank' : 'E-Wallet');
    document.getElementById('confirm_payment_method').value = paymentMethod;
    
    // Reset form
    document.getElementById('confirmPaymentForm').reset();
    document.getElementById('proofPreview').style.display = 'none';
    
    const cashSection = document.getElementById('cashMethodSection');
    const nonCashSection = document.getElementById('nonCashMethodSection');
    const notesSection = document.getElementById('notesSection');
    const submitBtn = document.getElementById('confirmSubmitBtn');
    
    if (paymentMethod === 'cash') {
        cashSection.style.display = 'block';
        nonCashSection.style.display = 'none';
        notesSection.style.display = 'block';
        // Tombol langsung aktif untuk cash
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
    } else {
        cashSection.style.display = 'none';
        nonCashSection.style.display = 'block';
        notesSection.style.display = 'block';
        // Tombol nonaktif dulu untuk non-cash
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.6';
        
        // Load QR Code
        const qrImage = document.getElementById('qrCodeImage');
        qrImage.src = '/img/qris-nisrina.jpg';
        
        const paymentCode = 'GP' + Date.now() + Math.floor(Math.random() * 1000);
        document.getElementById('paymentCodeDisplay').innerText = paymentCode;
        document.getElementById('confirmPaymentForm').setAttribute('data-payment-code', paymentCode);
        
        // Event listener untuk file input
        const paymentProof = document.getElementById('payment_proof_input');
        paymentProof.onchange = function(e) {
            const file = e.target.files[0];
            const submitBtn = document.getElementById('confirmSubmitBtn');
            
            if (file) {
                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!allowedTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Format File Salah',
                        text: 'Hanya file JPG, JPEG, PNG yang diperbolehkan!',
                        confirmButtonColor: '#e60012'
                    });
                    this.value = '';
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.6';
                    document.getElementById('proofPreview').style.display = 'none';
                    return;
                }
                
                // Validasi ukuran (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran File Terlalu Besar',
                        text: 'Maksimal ukuran file adalah 2MB!',
                        confirmButtonColor: '#e60012'
                    });
                    this.value = '';
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.6';
                    document.getElementById('proofPreview').style.display = 'none';
                    return;
                }
                
                // Preview gambar
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('proofPreviewImg').src = e.target.result;
                    document.getElementById('proofPreview').style.display = 'block';
                };
                reader.readAsDataURL(file);
                
                // Aktifkan tombol
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
            } else {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.6';
                document.getElementById('proofPreview').style.display = 'none';
            }
        };
    }
    
    $('#confirmPaymentModal').modal('show');
}

function submitPaymentConfirmation() {
    const paymentMethod = currentPaymentMethod;
    const formData = new FormData(document.getElementById('confirmPaymentForm'));
    
    // Untuk non-cash, pastikan file sudah dipilih
    if (paymentMethod !== 'cash') {
        const paymentProof = document.querySelector('input[name="payment_proof"]').files[0];
        if (!paymentProof) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: 'Silakan upload bukti pembayaran terlebih dahulu',
                confirmButtonColor: '#e60012'
            });
            return;
        }
    }
    
    const btn = document.getElementById('confirmSubmitBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
    btn.disabled = true;
    
    $.ajax({
        url: '{{ route("admin.cashier.confirm-payment") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(response) {
            btn.innerHTML = originalText;
            btn.disabled = false;
            
            if (response.success) {
                // SweetAlert sukses
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    confirmButtonColor: '#e60012',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: true
                }).then((result) => {
                    $('#confirmPaymentModal').modal('hide');
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: response.message,
                    confirmButtonColor: '#e60012'
                });
            }
        },
        error: function(xhr) {
            btn.innerHTML = originalText;
            btn.disabled = false;
            
            let msg = 'Terjadi kesalahan pada server';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: msg,
                confirmButtonColor: '#e60012'
            });
        }
    });
}

// Reset modal saat ditutup
$('#confirmPaymentModal').on('hidden.bs.modal', function() {
    document.getElementById('confirmPaymentForm').reset();
    document.getElementById('proofPreview').style.display = 'none';
    const submitBtn = document.getElementById('confirmSubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
    }
});

// =====================================================
// EDIT ORDER FUNCTIONS
// =====================================================
function openEditModal(id) {
    $.ajax({
        url: '/admin/cashier/get-order/' + id,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                const data = response.data;
                $('#edit_shipment_id').val(data.id);
                $('#edit_sender_name').val(data.sender_name);
                $('#edit_sender_phone').val(data.sender_phone);
                $('#edit_sender_address').val(data.sender_address);
                $('#edit_receiver_name').val(data.receiver_name);
                $('#edit_receiver_phone').val(data.receiver_phone);
                $('#edit_receiver_address').val(data.receiver_address);
                $('#edit_item_name').val(data.item_name);
                $('#edit_weight').val(data.total_weight);
                $('#edit_quantity').val(data.quantity);
                $('#edit_notes').val(data.notes);
                $('#edit_shipping_cost').val(data.shipping_cost);
                $('#edit_total_price').val(data.total_price);
                $('#editOrderModal').modal('show');
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
            }
        },
        error: function() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal mengambil data pesanan' });
        }
    });
}

$('#editOrderForm').on('submit', function(e) {
    e.preventDefault();
    const id = $('#edit_shipment_id').val();
    const formData = $(this).serialize();
    
    $.ajax({
        url: '/admin/cashier/update-order/' + id,
        method: 'POST',
        data: formData,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Pesanan berhasil diupdate',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    $('#editOrderModal').modal('hide');
                    window.location.reload();
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
            }
        },
        error: function(xhr) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan' });
        }
    });
});

// =====================================================
// DELETE ORDER FUNCTIONS
// =====================================================
function deleteOrder(id, trackingNumber) {
    Swal.fire({
        title: 'Hapus Pesanan?',
        text: `Apakah Anda yakin ingin menghapus pesanan dengan resi ${trackingNumber}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/cashier/delete-order/' + id,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
                    }
                },
                error: function() {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal menghapus pesanan' });
                }
            });
        }
    });
}
</script>
@endsection