@extends('admin.layouts.app')

@section('title', 'Buat Pesanan Baru - Kasir')

@section('content')
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body { 
        font-family: 'Inter', sans-serif; 
        background: linear-gradient(135deg, #f8f9fa 0%, #eef2f7 100%);
    }
    
    /* Modern Cards */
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
    
    /* Form Elements */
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
    
    /* Modern Buttons */
    .btn-primary {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border: none;
        border-radius: 16px;
        padding: 14px 28px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(230,0,18,0.2);
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(230,0,18,0.3);
        background: linear-gradient(135deg, #cc0010 0%, #b8000e 100%);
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
    
    /* Service Options */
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
    
    /* Badge Categories */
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
    
    /* Price Display */
    .price-display {
        font-size: 28px;
        font-weight: 800;
        color: #e60012;
    }
    
    /* Summary Sidebar */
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
    
    /* Payment Method Cards */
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
    
    /* Step Indicator */
    .step-indicator {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
        background: white;
        padding: 15px 20px;
        border-radius: 50px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .step {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #9ca3af;
        font-size: 13px;
        transition: all 0.3s ease;
    }
    .step.active {
        color: #e60012;
        font-weight: 600;
    }
    .step.completed {
        color: #10b981;
    }
    .step .step-number {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        transition: all 0.3s ease;
    }
    .step.active .step-number {
        background: #e60012;
        color: white;
        box-shadow: 0 0 0 3px rgba(230,0,18,0.2);
    }
    .step.completed .step-number {
        background: #10b981;
        color: white;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.2);
    }
    .step-line {
        width: 40px;
        height: 2px;
        background: #e5e7eb;
        transition: all 0.3s ease;
    }
    .step-line.completed {
        background: #10b981;
    }
    
    .btn-save {
        background: #e60012;
        color: white;
        border-radius: 40px;
        padding: 12px 24px;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
    }
    .btn-save:hover {
        background: #cc0010;
        transform: translateY(-2px);
        color: white;
    }
    
    .category-section {
        transition: all 0.3s ease;
    }
    
    .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
</style>

<div class="container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-plus-circle me-2 text-danger"></i> Buat Pesanan Baru
            </h2>
            <p class="text-muted mb-0">Isi formulir di bawah untuk membuat pesanan baru (Offline)</p>
        </div>
        <div class="action-buttons">
            <a href="{{ route('admin.cashier.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Kasir
            </a>
        </div>
    </div>

    <!-- Step Indicator -->
    <div class="step-indicator">
        <div class="step active" id="step1">
            <span class="step-number">1</span>
            <span>Data Pengirim</span>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step2">
            <span class="step-number">2</span>
            <span>Data Penerima</span>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step3">
            <span class="step-number">3</span>
            <span>Informasi Barang</span>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step4">
            <span class="step-number">4</span>
            <span>Pilih Layanan</span>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step5">
            <span class="step-number">5</span>
            <span>Pembayaran</span>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <form id="orderForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="delivery_type" value="dropoff">
                <input type="hidden" name="receiver_delivery_option" value="delivery">
                <input type="hidden" name="origin_branch_id" value="{{ $branch->id ?? 18 }}">
                <input type="hidden" name="shipping_cost" id="shipping_cost">
                <input type="hidden" name="service_type" id="selectedService">
                <input type="hidden" name="total_price" id="total_price_hidden">
                
                <!-- STEP 1: Data Pengirim -->
                <div class="form-step active" data-step="1">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-user text-danger me-2"></i> Data Pengirim
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="sender_name" id="sender_name" class="form-control" placeholder="Masukkan nama lengkap" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                    <input type="text" name="sender_phone" id="sender_phone" class="form-control" placeholder="08xxxxxxxxxx" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea name="sender_address" id="sender_address" class="form-control" rows="2" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" required></textarea>
                                </div>
<div class="col-md-4">
    <label class="form-label">Provinsi</label>
    <select name="sender_province_id" id="sender_province_id" class="form-select">
        <option value="">Pilih Provinsi</option>
        @foreach($provinces as $province)
        <option value="{{ $province->id }}" {{ ($branchProvinceId ?? 0) == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-4">
    <label class="form-label">Kota/Kabupaten</label>
    <select name="sender_city_id" id="sender_city_id" class="form-select">
        <option value="">Pilih Kota</option>
        @if($branchCityId)
            @foreach($cities as $city)
                @if($city->province_id == $branchProvinceId)
                    <option value="{{ $city->id }}" {{ $branchCityId == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                @endif
            @endforeach
        @endif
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
                </div>

                <!-- STEP 2: Data Penerima -->
                <div class="form-step" data-step="2">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-user-check text-danger me-2"></i> Data Penerima
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="receiver_name" id="receiver_name" class="form-control" placeholder="Masukkan nama lengkap" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                    <input type="text" name="receiver_phone" id="receiver_phone" class="form-control" placeholder="08xxxxxxxxxx" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea name="receiver_address" id="receiver_address" class="form-control" rows="2" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" required></textarea>
                                </div>
<div class="col-md-4">
    <label class="form-label">Provinsi <span class="text-danger">*</span></label>
    <select name="receiver_province_id" id="receiver_province_id" class="form-select" required>
        <option value="">Pilih Provinsi</option>
        @foreach($provinces as $province)
        <option value="{{ $province->id }}">{{ $province->name }}</option>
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
                </div>

                <!-- STEP 3: Informasi Barang -->
                <div class="form-step" data-step="3">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-box text-danger me-2"></i> Informasi Barang
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Jenis Paket</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge-category active" data-category="Barang">📦 Barang</span>
                                        <span class="badge-category" data-category="Dokumen">📄 Dokumen</span>
                                    </div>
                                    <input type="hidden" name="package_type" id="package_type" value="Barang">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                    <input type="text" name="item_name" id="item_name" class="form-control" placeholder="Contoh: Kipas Angin, Baju" required>
                                </div>
                                
                                <div class="col-md-6 category-section" id="categorySection">
                                    <label class="form-label">Kategori</label>
                                    <select name="item_category" id="item_category" class="form-select">
                                        <option value="">Pilih Kategori</option>
                                        <option>Elektronik</option>
                                        <option>Fashion</option>
                                        <option>Makanan & Minuman</option>
                                        <option>Kesehatan</option>
                                        <option>Lainnya</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label">Berat (kg) <span class="text-danger">*</span></label>
                                    <input type="number" name="total_weight" id="weight" class="form-control" step="0.1" min="0.1" value="1.0" required>
                                    <small class="text-muted">Berat ditagih: <strong id="billedWeight">1.00 kg</strong></small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Foto Barang (Opsional)</label>
                                    <input type="file" name="photo" id="photo" class="form-control" accept="image/*" onchange="previewPhoto(this)">
                                    <small class="text-muted">Upload foto barang untuk dokumentasi</small>
                                    <div id="photoPreview" class="mt-2" style="display: none;">
                                        <img id="previewImg" class="img-thumbnail" style="max-width: 100px; border-radius: 12px;">
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removePhoto()">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Catatan untuk Kurir</label>
                                    <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Contoh: Barang mudah pecah, Hati-hati"></textarea>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

<!-- ===================================================== -->
<!-- METODE PENGIRIMAN KE PENERIMA -->
<!-- ===================================================== -->
<div class="card">
    <div class="card-header bg-white">
        <i class="fas fa-truck-ramp-box text-danger me-2"></i> Metode Pengiriman ke Penerima
    </div>
    <div class="card-body">
        <div class="d-flex gap-4 mb-3">
            <div class="form-check">
                <input type="radio" name="receiver_delivery_option" id="delivery_to_home" value="delivery" class="form-check-input" checked>
                <label class="form-check-label fw-bold" for="delivery_to_home">
                    <i class="fas fa-truck"></i> Diantar ke Rumah
                </label>
                <div class="small text-muted">Kurir antar ke alamat penerima</div>
            </div>
            <div class="form-check">
                <input type="radio" name="receiver_delivery_option" id="pickup_at_branch" value="pickup_branch" class="form-check-input">
                <label class="form-check-label fw-bold" for="pickup_at_branch">
                    <i class="fas fa-store"></i> Ambil di Cabang
                </label>
                <div class="small text-muted">Penerima ambil sendiri di cabang</div>
            </div>
        </div>
        
        <div id="pickupBranchSection" style="display: none;">
            <label class="form-label fw-bold">Pilih Cabang <span class="text-danger">*</span></label>
            <select name="pickup_branch_id" id="pickup_branch_id" class="form-select">
                <option value="">Pilih Cabang</option>
            </select>
            <small class="text-muted">Penerima harus menunjukkan ID dan nomor resi</small>
        </div>
    </div>
</div>

             <!-- STEP 4: Pilih Layanan -->
                <div class="form-step" data-step="4">
                    <div class="card">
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
                </div>

        <!-- ASURANSI SECTION -->
        <div id="asuransiSection" class="mt-3 mb-2" style="display: none;">
            <div class="form-check">
                <input type="checkbox" name="is_insured" id="is_insured" class="form-check-input" value="1">
                <label class="form-check-label" for="is_insured">
                    <i class="fas fa-shield-alt text-danger"></i> Asuransi Pengiriman (+5% dari ongkos kirim)
                </label>
                <div class="small text-muted">Perlindungan barang hingga Rp 1.000.000</div>
            </div>
        </div>

<!-- ===================================================== -->
<!-- RINGKASAN PEMBAYARAN (LENGKAP DENGAN ASURANSI) -->
<!-- ===================================================== -->
<div class="card">
    <div class="card-header bg-white">
        <i class="fas fa-receipt text-danger me-2"></i> Ringkasan Pembayaran
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
            <span>Ongkos Kirim</span>
            <span id="shippingCostDisplay" class="fw-bold">Rp 0</span>
        </div>
        <div class="d-flex justify-content-between mb-2" id="courierFeeRow" style="display: none;">
            <span>Biaya Kurir (Pengantaran ke Rumah)</span>
            <span id="courierFeeDisplay">Rp 0</span>
        </div>
        <div class="d-flex justify-content-between mb-2" id="pickupBranchInfo" style="display: none;">
            <span><i class="fas fa-store"></i> Ambil di Cabang</span>
            <span class="text-success">Gratis</span>
        </div>       
        <div class="d-flex justify-content-between mb-2" id="insuranceRow" style="display: none;">
            <span>Biaya Asuransi</span>
            <span id="insuranceDisplay">Rp 0</span>
        </div>
        
        <hr>
        <div class="d-flex justify-content-between">
            <strong class="fs-5">Total</strong>
            <strong class="price-display" id="totalPriceDisplay">Rp 0</strong>
        </div>
    </div>
</div>

                <!-- STEP 5: Ringkasan & Pembayaran -->
                <div class="form-step" data-step="5">
                    <div class="card">
                        <div class="card-body">                            
                            <div class="mt-4">
                                <h6 class="fw-bold mb-3">Metode Pembayaran</h6>
                                <div class="row g-2">
                                    <div class="col-4">
                                        <div class="payment-method-card" data-method="cash">
                                            <i class="fas fa-money-bill-wave text-success"></i>
                                            <div class="fw-bold mt-1">Tunai</div>
                                            <small class="text-muted">Bayar di kasir</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="payment-method-card" data-method="transfer">
                                            <i class="fas fa-university text-primary"></i>
                                            <div class="fw-bold mt-1">Transfer</div>
                                            <small class="text-muted">Transfer Bank</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="payment-method-card" data-method="e-wallet">
                                            <i class="fab fa-gopay text-success"></i>
                                            <div class="fw-bold mt-1">E-Wallet</div>
                                            <small class="text-muted">GoPay/OVO/Dana</small>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="payment_method" id="payment_method" value="cash">
                                
                                <div class="form-check mt-4">
                                    <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                                    <label class="form-check-label small" for="agreeTerms">
                                        Saya menyetujui <a href="#" class="text-danger">syarat dan ketentuan</a> yang berlaku
                                    </label>
                                </div>
                            </div>
                            
                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary prev-step"><i class="fas fa-arrow-left me-2"></i> Sebelumnya</button>
                                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                    <i class="fas fa-save me-2"></i> Simpan Pesanan
                                </button>
                            </div>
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
                
                <h6><i class="fas fa-tag text-danger me-2"></i> Layanan Pengiriman</h6>
                <ul class="small">
                    <li><strong>REG (Reguler)</strong> - Ekonomis, estimasi 2-5 hari</li>
                    <li><strong>OND (One Day)</strong> - Sampai besok, estimasi 1 hari</li>
                </ul>
                
                <hr>
                
                <h6><i class="fas fa-shield-alt text-danger me-2"></i> Keuntungan</h6>
                <ul class="small">
                    <li><i class="fas fa-check-circle text-success me-2"></i> Tracking real-time</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Asuransi pengiriman</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Customer service 24/7</li>
                </ul>
                
                <hr>
                
                <h6><i class="fas fa-headset text-danger me-2"></i> Butuh Bantuan?</h6>
                <p class="small mb-0">Hubungi Customer Service kami:</p>
                <p class="fw-bold text-danger mb-0"><i class="fas fa-phone-alt me-2"></i> (021) 1234 5678</p>
                <p class="small text-muted"><i class="fab fa-whatsapp me-2"></i> 0812 3456 7890</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let currentStep = 1;
const totalSteps = 5;

// Data untuk dropdown
let provincesData = @json($provinces);
let citiesData = @json($cities);
let districtsData = @json($districts);
let branchCityId = {{ $branchCityId ?? 0 }};
let branchProvinceId = {{ $branchProvinceId ?? 0 }};

// Variabel untuk shipping
let shippingCost = 0;
let courierFee = 0;
let insuranceFee = 0;
let selectedService = null;

// =====================================================
// STEP NAVIGATION
// =====================================================
function showStep(step) {
    console.log('Showing step:', step);
    
    $('.form-step').removeClass('active');
    $(`.form-step[data-step="${step}"]`).addClass('active');
    
    $('.step').removeClass('active completed');
    for (let i = 1; i <= totalSteps; i++) {
        if (i < step) {
            $(`#step${i}`).addClass('completed');
        } else if (i === step) {
            $(`#step${i}`).addClass('active');
        }
        if (i < step) {
            $(`.step-line:eq(${i-1})`).addClass('completed');
        }
    }
    
    currentStep = step;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

$(document).on('click', '.next-step', function() {
    if (currentStep < totalSteps) showStep(currentStep + 1);
});

$(document).on('click', '.prev-step', function() {
    if (currentStep > 1) showStep(currentStep - 1);
});

// =====================================================
// LOAD FUNCTIONS
// =====================================================
function loadCities(provinceId, targetSelectId, selectedCityId = null) {
    let citySelect = $(targetSelectId);
    citySelect.html('<option value="">Pilih Kota</option>');
    if (provinceId && citiesData && citiesData.length > 0) {
        let cities = citiesData.filter(c => parseInt(c.province_id) == parseInt(provinceId));
        cities.forEach(city => {
            let selected = (selectedCityId && parseInt(city.id) == parseInt(selectedCityId)) ? 'selected' : '';
            citySelect.append(`<option value="${city.id}" ${selected}>${city.name}</option>`);
        });
    }
}

function loadDistricts(cityId, targetSelectId) {
    let districtSelect = $(targetSelectId);
    districtSelect.html('<option value="">Pilih Kecamatan</option>');
    if (cityId && districtsData && districtsData.length > 0) {
        let districts = districtsData.filter(d => parseInt(d.city_id) == parseInt(cityId));
        districts.forEach(district => {
            districtSelect.append(`<option value="${district.id}">${district.name}</option>`);
        });
    }
}

// =====================================================
// AUTO LOAD SENDER CITY FROM BRANCH
// =====================================================
$(document).ready(function() {
    console.log('Document ready');
    
    
    // Set kota pengirim dari branch
    if (branchProvinceId) {
        $('#sender_province_id').val(branchProvinceId).trigger('change');
        setTimeout(function() {
            if (branchCityId) {
                $('#sender_city_id').val(branchCityId).trigger('change');
            }
        }, 500);
    }

    $('#delivery_to_home').trigger('change');
    
    // Event handlers untuk dropdown - INI YANG PENTING!
    $('#sender_province_id').on('change', function() {
        let provId = $(this).val();
        console.log('Sender province changed to:', provId);
        loadCities(provId, '#sender_city_id');
    });
    
    $('#receiver_province_id').on('change', function() {
        let provId = $(this).val();
        console.log('Receiver province changed to:', provId);
        loadCities(provId, '#receiver_city_id');
    });
    
    $('#receiver_city_id').on('change', function() {
        let cityId = $(this).val();
        console.log('Receiver city changed to:', cityId);
        loadDistricts(cityId, '#receiver_district_id');
        if (cityId) {
            loadBranchesByCity(cityId);
            if ($('#sender_city_id').val()) {
                calculateShippingCost();
            }
        }
    });
    
    $('#sender_city_id').on('change', function() {
        let cityId = $(this).val();
        console.log('Sender city changed to:', cityId);
        loadDistricts(cityId, '#sender_district_id');
    });
    
    // Toggle kategori barang
    $(document).on('click', '.badge-category[data-category]', function() {
        $('.badge-category[data-category]').removeClass('active');
        $(this).addClass('active');
        let packageType = $(this).data('category');
        $('#package_type').val(packageType);
        
        if (packageType === 'Dokumen') {
            $('#categorySection').slideUp();
        } else {
            $('#categorySection').slideDown();
        }
    });
    
    // Payment method selection
    $('.payment-method-card').on('click', function() {
        $('.payment-method-card').removeClass('active');
        $(this).addClass('active');
        $('#payment_method').val($(this).data('method'));
        validateForm();
    });
    
    // Validasi form
    $('#sender_name, #sender_phone, #sender_address, #receiver_name, #receiver_phone, #receiver_address, #receiver_city_id, #item_name, #weight, #agreeTerms').on('input change click', function() {
        validateForm();
    });
    
    validateForm();
});

// =====================================================
// VALIDASI FORM
// =====================================================
function validateForm() {
    let isValid = true;
    
    if (!$('#sender_name').val() || $('#sender_name').val().trim() === '') isValid = false;
    if (!$('#sender_phone').val() || $('#sender_phone').val().trim() === '') isValid = false;
    if (!$('#sender_address').val() || $('#sender_address').val().trim() === '') isValid = false;
    if (!$('#receiver_name').val() || $('#receiver_name').val().trim() === '') isValid = false;
    if (!$('#receiver_phone').val() || $('#receiver_phone').val().trim() === '') isValid = false;
    if (!$('#receiver_address').val() || $('#receiver_address').val().trim() === '') isValid = false;
    if (!$('#receiver_city_id').val()) isValid = false;
    if (!$('#item_name').val() || $('#item_name').val().trim() === '') isValid = false;
    
    let weight = parseFloat($('#weight').val());
    if (isNaN(weight) || weight <= 0) isValid = false;
    
    if (!selectedService) isValid = false;
    if (!$('#agreeTerms').is(':checked')) isValid = false;
    
    $('#submitBtn').prop('disabled', !isValid);
}

// =====================================================
// SHIPPING CALCULATION
// =====================================================
function calculateShippingCost() {
    let originCity = $('#sender_city_id option:selected').text().replace(/^(Kabupaten|Kota)\s+/i, '');
    let destinationCity = $('#receiver_city_id option:selected').text().replace(/^(Kabupaten|Kota)\s+/i, '');
    let weight = $('#weight').val();
    
    if (!originCity) {
        originCity = '{{ $branchCityName ?? "Makassar" }}';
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
                if (response.success && response.rates && response.rates.length > 0) {
                    let html = '';
                    response.rates.forEach(rate => {
                        let serviceName = rate.service_type === 'reguler' ? 'REG (Reguler) - 2-3 Hari' : 'OND (One Day) - 1 Hari';
                        html += `<div class="service-option" data-service="${rate.service_type}" data-price="${rate.price}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${serviceName}</strong>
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
                    $('#asuransiSection').show();
                    $('.service-option:first').click();
                } else {
                    $('#serviceList').html('<div class="alert alert-warning">Tarif tidak ditemukan untuk rute tersebut</div>');
                }
            },
            error: function() {
                $('#serviceList').html('<div class="alert alert-danger">Gagal memuat tarif</div>');
            }
        });
    }
}

// Service selection
$(document).on('click', '.service-option', function() {
    $('.service-option').removeClass('active');
    $(this).addClass('active');
    selectedService = $(this).data('service');
    shippingCost = $(this).data('price');
    $('#selectedService').val(selectedService);
    $('#shipping_cost').val(shippingCost);
    $('#shippingCostDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost));
    $('#totalPriceDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost));
    validateForm();
});

// =====================================================
// ASURANSI
// =====================================================
$('#is_insured').on('change', function() {
    insuranceFee = $(this).is(':checked') ? Math.round(shippingCost * 0.05) : 0;
    $('#insuranceDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(insuranceFee));
    $('#insuranceRow').toggle($(this).is(':checked'));
    updateTotalPrice();
});

function updateTotalPrice() {
    let total = shippingCost + courierFee + insuranceFee;
    $('#totalPriceDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(total));
}

// =====================================================
// METODE PENGIRIMAN KE PENERIMA
// =====================================================
$('#delivery_to_home').on('change', function() {
    if ($(this).is(':checked')) {
        $('#pickupBranchSection').slideUp();
        $('#courierFeeRow').show();
        $('#pickupBranchInfo').hide();
        calculateCourierFee();
    }
});

$('#pickup_at_branch').on('change', function() {
    if ($(this).is(':checked')) {
        $('#pickupBranchSection').slideDown();
        $('#courierFeeRow').hide();
        $('#pickupBranchInfo').show();
        courierFee = 0;
        $('#courierFeeDisplay').text('Rp 0');
        updateTotalPrice();
    }
});

function loadBranchesByCity(cityId) {
    if (!cityId) {
        $('#pickup_branch_id').html('<option value="">Pilih Cabang</option>');
        return;
    }
    
    let cityName = $('#receiver_city_id option:selected').text();
    cityName = cityName.replace(/^Kota\s+/i, '');
    
    $.ajax({
        url: '/get-branches-by-city-name',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            city_name: cityName
        },
        success: function(branches) {
            let html = '<option value="">Pilih Cabang</option>';
            if (!branches || branches.length === 0) {
                html = '<option value="">Tidak ada cabang di kota ini</option>';
            } else {
                branches.forEach(branch => {
                    html += `<option value="${branch.id}">${branch.name} - ${branch.address}</option>`;
                });
            }
            $('#pickup_branch_id').html(html);
        },
        error: function() {
            $('#pickup_branch_id').html('<option value="">Gagal memuat cabang</option>');
        }
    });
}

function calculateCourierFee() {
    let isDeliveryToHome = $('#delivery_to_home').is(':checked');
    
    if (!isDeliveryToHome) {
        // Jika ambil di cabang, gratis
        courierFee = 0;
        $('#courierFeeRow').hide();
        $('#courierFeeDisplay').text('Rp 0');
        updateTotalPrice();
        return;
    }
    
    // Jika diantar ke rumah, biaya tetap Rp 15.000
    courierFee = 15000;
    $('#courierFeeDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(courierFee));
    $('#courierFeeRow').show();
    updateTotalPrice();
}

// =====================================================
// PHOTO PREVIEW
// =====================================================
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#previewImg').attr('src', e.target.result);
            $('#photoPreview').show();
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removePhoto() {
    $('#photo').val('');
    $('#photoPreview').hide();
    $('#previewImg').attr('src', '');
}

// =====================================================
// SUBMIT FORM
// =====================================================
$('#orderForm').on('submit', function(e) {
    e.preventDefault();
    
    if (!$('#agreeTerms').is(':checked')) {
        Swal.fire({ icon: 'warning', title: 'Perhatian!', text: 'Anda harus menyetujui syarat dan ketentuan', confirmButtonColor: '#e60012' });
        return;
    }
    
    if (!selectedService) {
        Swal.fire({ icon: 'warning', title: 'Perhatian!', text: 'Pilih layanan pengiriman terlebih dahulu', confirmButtonColor: '#e60012' });
        showStep(4);
        return;
    }
    
    $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
    
    let formData = new FormData(this);
    formData.append('total_price', shippingCost);
    formData.append('shipping_cost', shippingCost);
    formData.append('courier_fee', courierFee);
    formData.append('delivery_type', 'dropoff');
    formData.append('receiver_delivery_option', $('#delivery_to_home').is(':checked') ? 'delivery' : 'pickup_branch');
    formData.append('is_insured', $('#is_insured').is(':checked') ? 1 : 0);
    formData.append('insurance_amount', insuranceFee);
    
    $.ajax({
        url: '{{ route("customer.store-order") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Pesanan berhasil dibuat!',
                    confirmButtonColor: '#e60012',
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => {
                    if (response.shipment_id) {
                        window.location.href = '/admin/cashier/paket/' + response.shipment_id;
                    } else {
                        window.location.href = '{{ route("admin.cashier.index") }}';
                    }
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal!', text: response.message || 'Terjadi kesalahan', confirmButtonColor: '#e60012' });
                $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i> Simpan Pesanan');
            }
        },
        error: function(xhr) {
            let msg = 'Terjadi kesalahan pada server';
            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            Swal.fire({ icon: 'error', title: 'Error!', text: msg, confirmButtonColor: '#e60012' });
            $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i> Simpan Pesanan');
        }
    });
});
</script>
@endsection