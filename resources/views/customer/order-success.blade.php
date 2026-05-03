{{-- resources/views/customer/order-success.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Berhasil - Ekspedisi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }
        .success-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            margin: 0 auto;
        }
        .success-icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
        }
        .tracking-number {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .btn-primary {
            background: #e60012;
            border: none;
            border-radius: 12px;
            padding: 12px;
        }
        .btn-primary:hover {
            background: #cc0010;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="fw-bold">Order Berhasil!</h3>
            <p class="text-muted">Pengiriman Anda telah kami terima</p>
            
            <div class="tracking-number mt-3">
                <small class="text-muted">Nomor Resi</small><br>
                <strong>{{ $shipment->tracking_number }}</strong>
            </div>
            
            <div class="row mt-4">
                <div class="col-6">
                    <small class="text-muted">Dari</small>
                    <p class="fw-bold mb-0">{{ $shipment->originBranch->name ?? '-' }}</p>
                </div>
                <div class="col-6">
                    <small class="text-muted">Ke</small>
                    <p class="fw-bold mb-0">{{ $shipment->destinationBranch->name ?? '-' }}</p>
                </div>
            </div>
            
            <div class="row mt-2">
                <div class="col-6">
                    <small class="text-muted">Berat</small>
                    <p class="fw-bold mb-0">{{ $shipment->total_weight }} kg</p>
                </div>
                <div class="col-6">
                    <small class="text-muted">Total</small>
                    <p class="fw-bold text-danger mb-0">Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</p>
                </div>
            </div>
            
            <hr>
            
            <div class="d-grid gap-2">
                <a href="{{ route('customer.track') }}?tracking_number={{ $shipment->tracking_number }}" class="btn btn-primary">
                    <i class="fas fa-search"></i> Lacak Pengiriman
                </a>
                <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-danger">
                    <i class="fas fa-home"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</body>
</html>