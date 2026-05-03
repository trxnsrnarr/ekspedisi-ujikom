@extends('admin.layouts.app')

@section('title', 'Edit Pesanan - Kasir')

@section('content')
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body { 
        font-family: 'Inter', sans-serif; 
        background: linear-gradient(135deg, #f8f9fa 0%, #eef2f7 100%);
        min-height: 100vh;
    }
    
    .card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        margin-bottom: 24px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px rgba(230,0,18,0.08);
    }
    .card-header {
        background: white;
        border-bottom: 1px solid #f0f0f0;
        padding: 20px 24px;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: -0.2px;
    }
    .card-header i {
        color: #e60012;
        margin-right: 10px;
    }
    .card-body {
        padding: 24px;
    }
    
    .form-label {
        font-weight: 600;
        font-size: 0.8rem;
        margin-bottom: 8px;
        color: #2d3748;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .form-control, .form-select {
        border-radius: 14px;
        padding: 12px 16px;
        border: 1.5px solid #e2e8f0;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        background: #fafbfc;
    }
    .form-control:focus, .form-select:focus {
        border-color: #e60012;
        box-shadow: 0 0 0 4px rgba(230,0,18,0.1);
        background: white;
        outline: none;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border: none;
        border-radius: 16px;
        padding: 14px 28px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(230,0,18,0.2);
        color: white;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(230,0,18,0.3);
        background: linear-gradient(135deg, #cc0010 0%, #b8000e 100%);
        color: white;
    }
    .btn-secondary {
        background: white;
        border: 1.5px solid #e2e8f0;
        color: #4a5568;
        border-radius: 16px;
        padding: 14px 28px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-secondary:hover {
        border-color: #e60012;
        color: #e60012;
        background: #fff5f5;
        transform: translateY(-2px);
    }
    
    .service-option {
        border: 2px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 12px;
        background: white;
    }
    .service-option:hover {
        border-color: #e60012;
        background: linear-gradient(135deg, #fff5f5 0%, #fff 100%);
        transform: translateX(6px);
    }
    .service-option.active {
        border-color: #e60012;
        background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
        box-shadow: 0 4px 15px rgba(230,0,18,0.1);
    }
    
    .badge-category {
        background: #f1f3f5;
        padding: 8px 20px;
        border-radius: 40px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        margin: 4px;
        display: inline-block;
        color: #2d3748;
    }
    .badge-category:hover {
        background: #e60012;
        color: white;
        transform: translateY(-2px);
    }
    .badge-category.active {
        background: #e60012;
        color: white;
        box-shadow: 0 4px 10px rgba(230,0,18,0.2);
    }
    
    .price-display {
        font-size: 28px;
        font-weight: 800;
        color: #e60012;
    }
    
    .info-sidebar {
        background: white;
        border-radius: 24px;
        padding: 24px;
        position: sticky;
        top: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        border: 1px solid rgba(0,0,0,0.05);
    }
    .info-sidebar h6 {
        color: #e60012;
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    .info-sidebar ul {
        padding-left: 20px;
    }
    .info-sidebar li {
        margin-bottom: 10px;
        font-size: 0.8rem;
        color: #4a5568;
    }
    
    .payment-method-card {
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        background: white;
    }
    .payment-method-card:hover {
        border-color: #e60012;
        background: #fff5f5;
    }
    .payment-method-card.active {
        border-color: #e60012;
        background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
    }
    .payment-method-card i {
        font-size: 28px;
        margin-bottom: 8px;
    }
    
    /* Step Indicator Horizontal - Hanya sebagai progress bar */
    .step-progress {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        background: white;
        padding: 15px 25px;
        border-radius: 50px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .step-item {
        text-align: center;
        flex: 1;
        position: relative;
    }
    .step-item .step-circle {
        width: 40px;
        height: 40px;
        background: #e5e7eb;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        font-weight: 700;
        color: #6b7280;
        transition: all 0.3s;
    }
    .step-item .step-label {
        font-size: 12px;
        font-weight: 500;
        color: #9ca3af;
    }
    .step-item.completed .step-circle {
        background: #10b981;
        color: white;
    }
    .step-item.completed .step-label {
        color: #10b981;
    }
    .step-item.active .step-circle {
        background: #e60012;
        color: white;
        box-shadow: 0 0 0 3px rgba(230,0,18,0.2);
    }
    .step-item.active .step-label {
        color: #e60012;
        font-weight: 600;
    }
    .step-line-progress {
        position: absolute;
        top: 20px;
        left: 50%;
        width: 100%;
        height: 2px;
        background: #e5e7eb;
        z-index: 0;
    }
    .step-item:last-child .step-line-progress {
        display: none;
    }
    
    .photo-preview {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #e60012;
    }
    .category-section {
        transition: all 0.3s ease;
    }
    
    /* Styling untuk card yang sudah diisi */
    .card.completed-card {
        border-left: 4px solid #10b981;
    }
</style>

<div class="container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-edit me-2 text-danger"></i> Edit Pesanan
            </h2>
            <p class="text-muted mb-0">Edit data pesanan yang sudah ada</p>
        </div>
        <div class="action-buttons">
            <a href="{{ route('admin.cashier.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Kasir
            </a>
        </div>
    </div>

    <!-- Step Progress Indicator -->
    <div class="step-progress">
        <div class="step-item" id="step1Progress">
            <div class="step-circle">1</div>
            <div class="step-label">Data Pengirim</div>
            <div class="step-line-progress"></div>
        </div>
        <div class="step-item" id="step2Progress">
            <div class="step-circle">2</div>
            <div class="step-label">Data Penerima</div>
            <div class="step-line-progress"></div>
        </div>
        <div class="step-item" id="step3Progress">
            <div class="step-circle">3</div>
            <div class="step-label">Informasi Barang</div>
            <div class="step-line-progress"></div>
        </div>
        <div class="step-item" id="step4Progress">
            <div class="step-circle">4</div>
            <div class="step-label">Pilih Layanan</div>
            <div class="step-line-progress"></div>
        </div>
        <div class="step-item" id="step5Progress">
            <div class="step-circle">5</div>
            <div class="step-label">Pembayaran</div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <form id="orderForm" enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">
                <input type="hidden" name="delivery_type" value="dropoff">
                <input type="hidden" name="receiver_delivery_option" id="receiver_delivery_option" value="delivery">
                <input type="hidden" name="origin_branch_id" value="{{ $branch->id ?? 18 }}">
                <input type="hidden" name="shipping_cost" id="shipping_cost">
                <input type="hidden" name="service_type" id="selectedService">
                <input type="hidden" name="total_price" id="total_price_hidden">
                
                <!-- Data Pengirim -->
                <div class="card" id="cardSender">
                    <div class="card-header">
                        <i class="fas fa-user text-danger me-2"></i> Data Pengirim
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="sender_name" id="sender_name" class="form-control" value="{{ $shipment->sender_name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="sender_phone" id="sender_phone" class="form-control" value="{{ $shipment->sender_phone }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="sender_address" id="sender_address" class="form-control" rows="2" required>{{ $shipment->sender_address }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Provinsi</label>
                                <select name="sender_province_id" id="sender_province_id" class="form-select">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $province)
                                    <option value="{{ $province->id }}" {{ ($shipment->sender_province_id ?? 0) == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kota/Kabupaten</label>
                                <select name="sender_city_id" id="sender_city_id" class="form-select">
                                    <option value="">Pilih Kota</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kecamatan</label>
                                <select name="sender_district_id" id="sender_district_id" class="form-select">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Penerima -->
                <div class="card" id="cardReceiver">
                    <div class="card-header">
                        <i class="fas fa-user-check text-danger me-2"></i> Data Penerima
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_name" id="receiver_name" class="form-control" value="{{ $shipment->receiver_name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_phone" id="receiver_phone" class="form-control" value="{{ $shipment->receiver_phone }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="receiver_address" id="receiver_address" class="form-control" rows="2" required>{{ $shipment->receiver_address }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                                <select name="receiver_province_id" id="receiver_province_id" class="form-select" required>
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $province)
                                    <option value="{{ $province->id }}" {{ ($shipment->receiver_province_id ?? 0) == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kota/Kabupaten <span class="text-danger">*</span></label>
                                <select name="receiver_city_id" id="receiver_city_id" class="form-select" required>
                                    <option value="">Pilih Kota</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kecamatan</label>
                                <select name="receiver_district_id" id="receiver_district_id" class="form-select">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Barang -->
                <div class="card" id="cardItem">
                    <div class="card-header">
                        <i class="fas fa-box text-danger me-2"></i> Informasi Barang
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Jenis Paket</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge-category {{ $shipment->package_type == 'Barang' ? 'active' : '' }}" data-category="Barang">📦 Barang</span>
                                    <span class="badge-category {{ $shipment->package_type == 'Dokumen' ? 'active' : '' }}" data-category="Dokumen">📄 Dokumen</span>
                                </div>
                                <input type="hidden" name="package_type" id="package_type" value="{{ $shipment->package_type ?? 'Barang' }}">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" name="item_name" id="item_name" class="form-control" value="{{ $shipment->item_name }}" required>
                            </div>
                            
                            <div class="col-md-6 category-section" id="categorySection" {{ $shipment->package_type == 'Dokumen' ? 'style=display:none' : '' }}>
                                <label class="form-label">Kategori</label>
                                <select name="item_category" id="item_category" class="form-select">
                                    <option value="">Pilih Kategori</option>
                                    <option {{ $shipment->item_category == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                                    <option {{ $shipment->item_category == 'Fashion' ? 'selected' : '' }}>Fashion</option>
                                    <option {{ $shipment->item_category == 'Makanan & Minuman' ? 'selected' : '' }}>Makanan & Minuman</option>
                                    <option {{ $shipment->item_category == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                    <option {{ $shipment->item_category == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">Berat (kg) <span class="text-danger">*</span></label>
                                <input type="number" name="total_weight" id="weight" class="form-control" step="0.1" min="0.1" value="{{ $shipment->total_weight }}" required>
                                <small class="text-muted">Berat ditagih: <strong id="billedWeight">{{ $shipment->total_weight }} kg</strong></small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" value="{{ $shipment->quantity ?? 1 }}" min="1">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Foto Barang (Opsional)</label>
                                <input type="file" name="photo" id="photo" class="form-control" accept="image/*" onchange="previewPhoto(this)">
                                <small class="text-muted">Upload foto barang untuk dokumentasi</small>
                                @if($shipment->photo)
                                <div id="photoPreview" class="mt-2">
                                    <img id="previewImg" class="photo-preview" src="{{ asset('storage/' . $shipment->photo) }}">
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removePhoto()">Hapus Foto</button>
                                </div>
                                @else
                                <div id="photoPreview" class="mt-2" style="display: none;">
                                    <img id="previewImg" class="photo-preview" src="">
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removePhoto()">Hapus</button>
                                </div>
                                @endif
                            </div>
                            <div class="col-12">
                                <label class="form-label">Catatan untuk Kurir</label>
                                <textarea name="notes" id="notes" class="form-control" rows="2">{{ $shipment->notes }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- METODE PENGIRIMAN KE PENERIMA -->
                <div class="card" id="cardDeliveryMethod">
                    <div class="card-header bg-white">
                        <i class="fas fa-truck-ramp-box text-danger me-2"></i> Metode Pengiriman ke Penerima
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-4 mb-3">
                            <div class="form-check">
                                <input type="radio" name="receiver_delivery_option_radio" id="delivery_to_home" value="delivery" class="form-check-input" {{ $shipment->receiver_delivery_option == 'delivery' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="delivery_to_home">
                                    <i class="fas fa-truck"></i> Diantar ke Rumah
                                </label>
                                <div class="small text-muted">Kurir antar ke alamat penerima</div>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="receiver_delivery_option_radio" id="pickup_at_branch" value="pickup_branch" class="form-check-input" {{ $shipment->receiver_delivery_option == 'pickup_branch' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="pickup_at_branch">
                                    <i class="fas fa-store"></i> Ambil di Cabang
                                </label>
                                <div class="small text-muted">Penerima ambil sendiri di cabang</div>
                            </div>
                        </div>
                        
                        <div id="pickupBranchSection" style="{{ $shipment->receiver_delivery_option == 'pickup_branch' ? 'display:block' : 'display:none' }}">
                            <label class="form-label fw-bold">Pilih Cabang</label>
                            <select name="pickup_branch_id" id="pickup_branch_id" class="form-select">
                                <option value="">Pilih Cabang</option>
                            </select>
                            <small class="text-muted">Penerima harus menunjukkan ID dan nomor resi</small>
                        </div>
                    </div>
                </div>

                <!-- Pilih Layanan -->
                <div class="card" id="cardService">
                    <div class="card-header">
                        <i class="fas fa-clock text-danger me-2"></i> Pilih Layanan
                    </div>
                    <div class="card-body">
                        <div id="serviceList" class="mb-3">
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-map-marker-alt fa-2x mb-2 opacity-50"></i>
                                <p>Pilih kota tujuan terlebih dahulu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ASURANSI -->
                <div class="card" id="cardInsurance">
                    <div class="card-header">
                        <i class="fas fa-shield-alt text-danger me-2"></i> Asuransi
                    </div>
                    <div class="card-body">
                        <div class="form-check">
                            <input type="checkbox" name="is_insured" id="is_insured" class="form-check-input" value="1" {{ $shipment->is_insured ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_insured">
                                Asuransi Pengiriman (+5% dari ongkos kirim)
                            </label>
                            <div class="small text-muted">Perlindungan barang hingga Rp 1.000.000</div>
                        </div>
                    </div>
                </div>

                <!-- RINGKASAN PEMBAYARAN -->
                <div class="card" id="cardPayment">
                    <div class="card-header bg-white">
                        <i class="fas fa-receipt text-danger me-2"></i> Ringkasan Pembayaran
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkos Kirim</span>
                            <span id="shippingCostDisplay" class="fw-bold">Rp {{ number_format($shipment->shipping_cost ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" id="courierFeeRow" style="{{ $shipment->receiver_delivery_option == 'delivery' ? 'display:flex' : 'display:none' }}">
                            <span>Biaya Kurir (Pengantaran ke Rumah)</span>
                            <span id="courierFeeDisplay">Rp 15.000</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" id="insuranceRow" style="{{ $shipment->insurance_amount > 0 ? 'display:flex' : 'display:none' }}">
                            <span>Biaya Asuransi</span>
                            <span id="insuranceDisplay">Rp {{ number_format($shipment->insurance_amount ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong class="fs-5">Total</strong>
                            <strong class="price-display" id="totalPriceDisplay">Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>

                <!-- METODE PEMBAYARAN -->
                <div class="card" id="cardPaymentMethod">
                    <div class="card-header">
                        <i class="fas fa-credit-card text-danger me-2"></i> Metode Pembayaran
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-4">
                                <div class="payment-method-card {{ $shipment->payment_method == 'cash' ? 'active' : '' }}" data-method="cash">
                                    <i class="fas fa-money-bill-wave text-success"></i>
                                    <div class="fw-bold mt-1">Tunai</div>
                                    <small class="text-muted">Bayar di kasir</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="payment-method-card {{ $shipment->payment_method == 'transfer' ? 'active' : '' }}" data-method="transfer">
                                    <i class="fas fa-university text-primary"></i>
                                    <div class="fw-bold mt-1">Transfer</div>
                                    <small class="text-muted">Transfer Bank</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="payment-method-card {{ $shipment->payment_method == 'e-wallet' ? 'active' : '' }}" data-method="e-wallet">
                                    <i class="fab fa-gopay text-success"></i>
                                    <div class="fw-bold mt-1">E-Wallet</div>
                                    <small class="text-muted">GoPay/OVO/Dana</small>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="payment_method" id="payment_method" value="{{ $shipment->payment_method ?? 'cash' }}">
                        
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                            <label class="form-check-label small" for="agreeTerms">
                                Saya menyetujui <a href="#" class="text-danger">syarat dan ketentuan</a> yang berlaku
                            </label>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Right Column - Info Sidebar -->
        <div class="col-lg-5">
            <div class="info-sidebar">
                <div class="text-center mb-4">
                    <div class="bg-light rounded-circle p-3 d-inline-block mb-2">
                        <i class="fas fa-truck-fast fa-3x text-danger"></i>
                    </div>
                    <h5 class="fw-bold mt-2">ExpressCargo</h5>
                    <p class="small text-muted">Pengiriman cepat & aman ke seluruh Indonesia</p>
                </div>
                <hr>
                <h6><i class="fas fa-tag text-danger me-2"></i> Layanan</h6>
                <ul class="small">
                    <li><strong>REG</strong> - Reguler, estimasi 2-5 hari</li>
                    <li><strong>OND</strong> - One Day, estimasi 1 hari</li>
                </ul>
                <hr>
                <h6><i class="fas fa-headset text-danger me-2"></i> Bantuan</h6>
                <p class="small mb-0">Telp: (021) 1234 5678</p>
                <p class="small">WA: 0812 3456 7890</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let citiesData = @json($cities);
let districtsData = @json($districts);
let provincesData = @json($provinces);
let shippingCost = {{ $shipment->shipping_cost ?? 0 }};
let courierFee = {{ $shipment->receiver_delivery_option == 'delivery' ? 15000 : 0 }};
let insuranceFee = {{ $shipment->insurance_amount ?? 0 }};
let selectedService = '{{ $shipment->service_type }}';

// =====================================================
// UPDATE STEP PROGRESS
// =====================================================
function updateStepProgress() {
    // Cek Data Pengirim
    let senderComplete = $('#sender_name').val() && $('#sender_phone').val() && $('#sender_address').val();
    if (senderComplete) {
        $('#step1Progress').addClass('completed').removeClass('active');
    } else {
        $('#step1Progress').removeClass('completed active');
    }
    
    // Cek Data Penerima
    let receiverComplete = $('#receiver_name').val() && $('#receiver_phone').val() && $('#receiver_address').val() && $('#receiver_city_id').val();
    if (receiverComplete) {
        $('#step2Progress').addClass('completed').removeClass('active');
    } else {
        $('#step2Progress').removeClass('completed active');
    }
    
    // Cek Informasi Barang
    let itemComplete = $('#item_name').val() && $('#weight').val() && parseFloat($('#weight').val()) > 0;
    if (itemComplete) {
        $('#step3Progress').addClass('completed').removeClass('active');
    } else {
        $('#step3Progress').removeClass('completed active');
    }
    
    // Cek Layanan
    let serviceComplete = selectedService !== null && selectedService !== '';
    if (serviceComplete) {
        $('#step4Progress').addClass('completed').removeClass('active');
    } else {
        $('#step4Progress').removeClass('completed active');
    }
    
    // Cek Pembayaran
    let paymentComplete = $('#payment_method').val() && $('#agreeTerms').is(':checked');
    if (paymentComplete) {
        $('#step5Progress').addClass('completed').removeClass('active');
    } else {
        $('#step5Progress').removeClass('completed active');
    }
    
    // Tambah class active ke step yang belum completed (pertama yang belum)
    if (!senderComplete) {
        $('#step1Progress').addClass('active');
    } else if (!receiverComplete) {
        $('#step2Progress').addClass('active');
    } else if (!itemComplete) {
        $('#step3Progress').addClass('active');
    } else if (!serviceComplete) {
        $('#step4Progress').addClass('active');
    } else if (!paymentComplete) {
        $('#step5Progress').addClass('active');
    }
    
    // Highlight card yang sudah lengkap
    if (senderComplete) $('#cardSender').addClass('completed-card');
    else $('#cardSender').removeClass('completed-card');
    
    if (receiverComplete) $('#cardReceiver').addClass('completed-card');
    else $('#cardReceiver').removeClass('completed-card');
    
    if (itemComplete) $('#cardItem').addClass('completed-card');
    else $('#cardItem').removeClass('completed-card');
    
    if (serviceComplete) $('#cardService').addClass('completed-card');
    else $('#cardService').removeClass('completed-card');
    
    if ($('#payment_method').val() && $('#agreeTerms').is(':checked')) {
        $('#cardPaymentMethod').addClass('completed-card');
    } else {
        $('#cardPaymentMethod').removeClass('completed-card');
    }
}

// =====================================================
// LOAD FUNCTIONS
// =====================================================
function loadCitiesForSender() {
    let provinceId = $('#sender_province_id').val();
    let citySelect = $('#sender_city_id');
    citySelect.html('<option value="">Pilih Kota</option>');
    if (provinceId && citiesData) {
        let cities = citiesData.filter(c => c.province_id == provinceId);
        cities.forEach(city => {
            let selected = (city.id == {{ $shipment->sender_city_id ?? 0 }}) ? 'selected' : '';
            citySelect.append(`<option value="${city.id}" ${selected}>${city.name}</option>`);
        });
    }
}

function loadDistrictsForSender() {
    let cityId = $('#sender_city_id').val();
    let districtSelect = $('#sender_district_id');
    districtSelect.html('<option value="">Pilih Kecamatan</option>');
    if (cityId && districtsData) {
        let districts = districtsData.filter(d => d.city_id == cityId);
        districts.forEach(district => {
            let selected = (district.id == {{ $shipment->sender_district_id ?? 0 }}) ? 'selected' : '';
            districtSelect.append(`<option value="${district.id}" ${selected}>${district.name}</option>`);
        });
    }
}

function loadCitiesForReceiver() {
    let provinceId = $('#receiver_province_id').val();
    let citySelect = $('#receiver_city_id');
    citySelect.html('<option value="">Pilih Kota</option>');
    if (provinceId && citiesData) {
        let cities = citiesData.filter(c => c.province_id == provinceId);
        cities.forEach(city => {
            let selected = (city.id == {{ $shipment->receiver_city_id ?? 0 }}) ? 'selected' : '';
            citySelect.append(`<option value="${city.id}" ${selected}>${city.name}</option>`);
        });
    }
}

function loadDistrictsForReceiver() {
    let cityId = $('#receiver_city_id').val();
    let districtSelect = $('#receiver_district_id');
    districtSelect.html('<option value="">Pilih Kecamatan</option>');
    if (cityId && districtsData) {
        let districts = districtsData.filter(d => d.city_id == cityId);
        districts.forEach(district => {
            let selected = (district.id == {{ $shipment->receiver_district_id ?? 0 }}) ? 'selected' : '';
            districtSelect.append(`<option value="${district.id}" ${selected}>${district.name}</option>`);
        });
    }
}

function loadBranchesByCity(cityId) {
    if (!cityId) {
        $('#pickup_branch_id').html('<option value="">Pilih Cabang</option>');
        return;
    }
    let cityName = $('#receiver_city_id option:selected').text().replace(/^Kota\s+/i, '').replace(/^Kabupaten\s+/i, '');
    $('#pickup_branch_id').html('<option value="">Memuat cabang...</option>');
    $.ajax({
        url: '/get-branches-by-city-name',
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', city_name: cityName },
        success: function(branches) {
            let html = '<option value="">Pilih Cabang</option>';
            if (branches && branches.length > 0) {
                branches.forEach(branch => {
                    let selected = (branch.id == {{ $shipment->pickup_branch_id ?? 0 }}) ? 'selected' : '';
                    html += `<option value="${branch.id}" ${selected}>${branch.name} - ${branch.address}</option>`;
                });
            }
            $('#pickup_branch_id').html(html);
        }
    });
}

// =====================================================
// SHIPPING CALCULATION
// =====================================================
function calculateShippingCost() {
    let originCity = $('#sender_city_id option:selected').text().replace(/^(Kabupaten|Kota)\s+/i, '');
    let destinationCity = $('#receiver_city_id option:selected').text().replace(/^(Kabupaten|Kota)\s+/i, '');
    let weight = $('#weight').val();
    
    console.log('🌐 calculateShippingCost called!');
    console.log('   Origin:', originCity);
    console.log('   Destination:', destinationCity);
    console.log('   Weight:', weight);
    
    if (!originCity) {
        originCity = '{{ $branchCityName ?? "Makassar" }}';
        console.log('   Using default origin:', originCity);
    }
    
    if (originCity && destinationCity && weight > 0) {
        $('#serviceList').html('<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat tarif...</div>');
        
        $.ajax({
            url: '/hitung-tarif',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                origin_city: originCity,
                destination_city: destinationCity,
                weight: weight
            },
            success: function(response) {
                console.log('✅ Rate response:', response);
                if (response.success && response.rates && response.rates.length > 0) {
                    let html = '';
                    response.rates.forEach(rate => {
                        let isActive = (rate.service_type == selectedService) ? 'active' : '';
                        html += `<div class="service-option ${isActive}" data-service="${rate.service_type}" data-price="${rate.price}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${rate.service_type === 'reguler' ? 'REG (Reguler) - 2-3 Hari' : 'OND (One Day) - 1 Hari'}</strong>
                                    <div class="small text-muted">Estimasi ${rate.days} hari</div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-danger">Rp ${new Intl.NumberFormat('id-ID').format(rate.price)}</div>
                                    <div class="small text-muted">${rate.price_per_kg}/kg</div>
                                </div>
                            </div>
                        </div>`;
                    });
                    $('#serviceList').html(html);
                    
                    // Update selected service dengan yang aktif atau pilih pertama
                    if ($('.service-option.active').length) {
                        let activeService = $('.service-option.active');
                        selectedService = activeService.data('service');
                        shippingCost = activeService.data('price');
                        $('#selectedService').val(selectedService);
                        $('#shipping_cost').val(shippingCost);
                        $('#shippingCostDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost));
                        updateTotalPrice();
                        console.log('   Updated from active service:', selectedService, shippingCost);
                    } else if (response.rates.length > 0) {
                        $('.service-option:first').click();
                        console.log('   Auto-selected first service');
                    }
                    
                    updateStepProgress();
                } else {
                    $('#serviceList').html('<div class="alert alert-warning">Tarif tidak ditemukan untuk rute tersebut</div>');
                }
            },
            error: function(xhr) {
                console.error('❌ Error calculating shipping:', xhr);
                $('#serviceList').html('<div class="alert alert-danger">Gagal memuat tarif</div>');
            }
        });
    } else {
        console.log('⚠️ Missing data for shipping calculation');
    }
}

function updateTotalPrice() {
    let total = shippingCost + courierFee + insuranceFee;
    $('#totalPriceDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(total));
    $('#total_price_hidden').val(total);
}

// =====================================================
// EVENT HANDLERS
// =====================================================
$(document).ready(function() {
    // Load initial data
    loadCitiesForSender();
    loadDistrictsForSender();
    loadCitiesForReceiver();
    loadDistrictsForReceiver();
    
    if ($('#pickup_at_branch').is(':checked')) {
        let cityId = $('#receiver_city_id').val();
        if (cityId) loadBranchesByCity(cityId);
    }
    
    // Trigger update progress
    updateStepProgress();
    
    // Hitung ongkir
    setTimeout(function() {
        if ($('#sender_city_id').val() && $('#receiver_city_id').val()) {
            calculateShippingCost();
        }
    }, 500);
    
    // Event handlers
    $('#sender_province_id').on('change', function() { loadCitiesForSender(); updateStepProgress(); });
    $('#sender_city_id').on('change', function() {
        let cityId = $(this).val();
        console.log('Sender city changed to:', cityId);
        loadDistrictsForSender();
        
        if (cityId && $('#receiver_city_id').val()) {
            calculateShippingCost();
        }
    });
    $('#sender_name, #sender_phone, #sender_address').on('input', updateStepProgress);
    
    $('#receiver_province_id').on('change', function() { loadCitiesForReceiver(); updateStepProgress(); });
    // Ganti event handler receiver_city_id dengan ini:
    $('#receiver_city_id').on('change', function() {
        let cityId = $(this).val();
        let cityName = $(this).find('option:selected').text();
        console.log('Receiver city changed to:', cityId, cityName);
        
        // Load kecamatan
        loadDistrictsForReceiver();
        
        // Load cabang untuk pickup branch
        if (cityId) {
            loadBranchesByCity(cityId);
        }
        
        // Hitung ulang ongkos kirim - PASTIKAN INI DIPANGGIL
        if ($('#sender_city_id').val() && cityId) {
            console.log('Triggering calculateShippingCost...');
            calculateShippingCost();
        } else if (cityId) {
            // Jika sender city belum dipilih, minimal reset serviceList
            console.log('Waiting for sender city...');
        }
    });
    $('#receiver_name, #receiver_phone, #receiver_address').on('input', updateStepProgress);
    
    $('#item_name, #weight').on('input', function() { if ($('#receiver_city_id').val()) calculateShippingCost(); updateStepProgress(); });
    
    // Service selection
    $(document).on('click', '.service-option', function() {
        $('.service-option').removeClass('active');
        $(this).addClass('active');
        selectedService = $(this).data('service');
        shippingCost = $(this).data('price');
        $('#selectedService').val(selectedService);
        $('#shipping_cost').val(shippingCost);
        $('#shippingCostDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost));
        updateTotalPrice();
        updateStepProgress();
    });
    
    // Asuransi
    $('#is_insured').on('change', function() {
        insuranceFee = $(this).is(':checked') ? Math.round(shippingCost * 0.05) : 0;
        $('#insuranceDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(insuranceFee));
        $('#insuranceRow').toggle($(this).is(':checked'));
        updateTotalPrice();
    });
    
    // Delivery method
    $('#delivery_to_home').on('change', function() {
        if ($(this).is(':checked')) {
            $('#pickupBranchSection').slideUp();
            $('#courierFeeRow').show();
            courierFee = 15000;
            $('#courierFeeDisplay').text('Rp 15.000');
            $('#receiver_delivery_option').val('delivery');
            updateTotalPrice();
        }
    });
    $('#pickup_at_branch').on('change', function() {
        if ($(this).is(':checked')) {
            $('#pickupBranchSection').slideDown();
            $('#courierFeeRow').hide();
            courierFee = 0;
            $('#courierFeeDisplay').text('Rp 0');
            $('#receiver_delivery_option').val('pickup_branch');
            let cityId = $('#receiver_city_id').val();
            if (cityId) loadBranchesByCity(cityId);
            updateTotalPrice();
        }
    });
    
    // Payment method
    $('.payment-method-card').on('click', function() {
        $('.payment-method-card').removeClass('active');
        $(this).addClass('active');
        $('#payment_method').val($(this).data('method'));
        updateStepProgress();
    });
    
    // Terms
    $('#agreeTerms').on('change', updateStepProgress);
    
    // Toggle kategori
    $(document).on('click', '.badge-category[data-category]', function() {
        $('.badge-category[data-category]').removeClass('active');
        $(this).addClass('active');
        let packageType = $(this).data('category');
        $('#package_type').val(packageType);
        $('#categorySection').toggle(packageType !== 'Dokumen');
        updateStepProgress();
    });
    
    // Submit form
    $('#orderForm').on('submit', function(e) {
        e.preventDefault();
        let total = shippingCost + courierFee + insuranceFee;
        
        $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
        
        let formData = new FormData(this);
        formData.append('total_price', total);
        formData.append('shipping_cost', shippingCost);
        formData.append('courier_fee', courierFee);
        formData.append('insurance_amount', insuranceFee);
        formData.append('_method', 'PUT');
        
        $.ajax({
            url: '/admin/cashier/update-order/{{ $shipment->id }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, timer: 1500, showConfirmButton: false })
                        .then(() => { window.location.href = '{{ route("admin.cashier.index") }}'; });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: response.message });
                    $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i> Simpan Perubahan');
                }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Error!', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
                $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i> Simpan Perubahan');
            }
        });
    });
    
    // Photo preview
    window.previewPhoto = function(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { $('#previewImg').attr('src', e.target.result); $('#photoPreview').show(); };
            reader.readAsDataURL(input.files[0]);
        }
    };
    window.removePhoto = function() { $('#photo').val(''); $('#photoPreview').hide(); };
});
</script>
@endsection