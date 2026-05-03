<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Pengiriman - Ekspedisi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .tracking-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .tracking-header {
            background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
            padding: 30px;
            color: white;
            text-align: center;
        }
        .tracking-header h2 {
            font-weight: 700;
            margin-bottom: 10px;
        }
        .search-box {
            background: white;
            border-radius: 50px;
            padding: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .search-box input {
            border: none;
            padding: 12px 20px;
            border-radius: 50px;
            font-size: 16px;
        }
        .search-box input:focus {
            outline: none;
            box-shadow: none;
        }
        .search-box button {
            border-radius: 50px;
            padding: 10px 30px;
            background: #e60012;
            border: none;
        }
        .search-box button:hover {
            background: #cc0010;
        }
        .status-badge {
            padding: 6px 15px;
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
            padding: 20px 0;
        }
        .timeline-item {
            position: relative;
            padding-bottom: 30px;
            padding-left: 40px;
            border-left: 3px solid #e2e8f0;
            margin-left: 15px;
        }
        .timeline-item:last-child {
            border-left: none;
            padding-bottom: 0;
        }
        .timeline-icon {
            position: absolute;
            left: -22px;
            top: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e60012;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .timeline-icon i {
            font-size: 18px;
            color: #e60012;
        }
        .timeline-content {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
        }
        .info-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .info-label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }
        footer {
            text-align: center;
            padding: 20px;
            color: white;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tracking-card">
                    <div class="tracking-header">
                        <i class="fas fa-truck-fast fa-3x mb-3"></i>
                        <h2>Tracking Pengiriman</h2>
                        <p>Masukkan nomor resi Anda untuk melacak paket</p>
                    </div>
                    
                    <div class="p-4">
                        <form method="GET" action="{{ route('public.tracking') }}">
                            <div class="search-box">
                                <div class="row g-0">
                                    <div class="col-8">
                                        <input type="text" name="resi" class="form-control" 
                                               placeholder="Masukkan No. Resi..." 
                                               value="{{ $resi ?? '' }}">
                                    </div>
                                    <div class="col-4">
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="fas fa-search me-2"></i> Lacak
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    @if($shipment)
                    <div class="p-4 pt-0">
                        <!-- Info Ringkas -->
                        <div class="info-card">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">No. Resi</div>
                                    <div class="info-value">{{ $shipment->tracking_number }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Status</div>
                                    <div class="info-value">
                                        <span class="status-badge status-{{ $shipment->status }}">
                                            @php
                                                $statusText = [
                                                    'pending' => 'Menunggu',
                                                    'picked_up' => 'Dijemput',
                                                    'in_transit' => 'Dalam Perjalanan',
                                                    'arrived_at_branch' => 'Tiba di Cabang',
                                                    'out_for_delivery' => 'Sedang Dikirim',
                                                    'delivered' => 'Selesai',
                                                    'cancelled' => 'Dibatalkan',
                                                ];
                                            @endphp
                                            {{ $statusText[$shipment->status] ?? $shipment->status }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Pengirim & Penerima -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">Pengirim</div>
                                    <div class="info-value">{{ $shipment->sender_name }}</div>
                                    <small class="text-muted">{{ $shipment->sender_phone }}</small>
                                    <div class="info-label mt-2">Alamat</div>
                                    <div class="info-value small">{{ $shipment->sender_address }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">Penerima</div>
                                    <div class="info-value">{{ $shipment->receiver_name }}</div>
                                    <small class="text-muted">{{ $shipment->receiver_phone }}</small>
                                    <div class="info-label mt-2">Alamat</div>
                                    <div class="info-value small">{{ $shipment->receiver_address }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline Tracking -->
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-history text-danger me-2"></i> Riwayat Tracking
                        </h6>
                        <div class="timeline">
                            @forelse($trackings as $track)
                            <div class="timeline-item">
                                <div class="timeline-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong>{{ ucfirst(str_replace('_', ' ', $track->status)) }}</strong>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($track->tracked_at)->format('d/m/Y H:i') }}</small>
                                    </div>
                                    <p class="mb-1 mt-1 small">{{ $track->description ?? 'Tidak ada deskripsi' }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt"></i> {{ $track->location ?? '-' }}
                                    </small>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-clock fa-2x mb-2"></i>
                                <p>Belum ada riwayat tracking</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                    @elseif($resi)
                    <div class="p-4 text-center">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5>Resi Tidak Ditemukan</h5>
                        <p class="text-muted">Nomor resi <strong>{{ $resi }}</strong> tidak ditemukan. Silakan cek kembali nomor resi Anda.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Ekspedisi Online. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>