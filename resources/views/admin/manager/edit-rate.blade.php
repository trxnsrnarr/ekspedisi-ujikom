@extends('admin.layouts.app')

@section('title', 'Edit Tarif')

@section('content')
<style>
    .form-section {
        background: white;
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .form-section-header {
        border-bottom: 2px solid #e60012;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }
    .required-field {
        color: #dc2626;
        margin-left: 4px;
    }
</style>

<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.manager.master-data') }}" class="btn btn-outline-secondary rounded-pill me-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Master Data
        </a>
        <h4 class="fw-bold mb-0"><i class="fas fa-tags me-2 text-danger"></i>Edit Tarif</h4>
    </div>

    <div class="form-section">
        <div class="form-section-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-edit text-danger me-2"></i> Form Edit Tarif
            </h5>
            <small class="text-muted">Edit informasi tarif pengiriman</small>
        </div>

        <form action="{{ route('admin.manager.update-rate', $rate->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Kota Asal <span class="required-field">*</span>
                    </label>
                    <input type="text" name="origin_city" class="form-control @error('origin_city') is-invalid @enderror" 
                           value="{{ old('origin_city', $rate->origin_city) }}" required>
                    @error('origin_city')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Kota Tujuan <span class="required-field">*</span>
                    </label>
                    <input type="text" name="destination_city" class="form-control @error('destination_city') is-invalid @enderror" 
                           value="{{ old('destination_city', $rate->destination_city) }}" required>
                    @error('destination_city')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">
                        Harga per Kg <span class="required-field">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="price_per_kg" class="form-control @error('price_per_kg') is-invalid @enderror" 
                               value="{{ old('price_per_kg', $rate->price_per_kg) }}" required>
                    </div>
                    @error('price_per_kg')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">
                        Estimasi Hari <span class="required-field">*</span>
                    </label>
                    <div class="input-group">
                        <input type="number" name="estimated_days" class="form-control @error('estimated_days') is-invalid @enderror" 
                               value="{{ old('estimated_days', $rate->estimated_days) }}" required>
                        <span class="input-group-text">hari</span>
                    </div>
                    @error('estimated_days')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Jenis Layanan</label>
                    <select name="service_type" class="form-select">
                        <option value="reguler" {{ $rate->service_type == 'reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="one_day" {{ $rate->service_type == 'one_day' ? 'selected' : '' }}>One Day</option>
                        <option value="express" {{ $rate->service_type == 'express' ? 'selected' : '' }}>Express</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $rate->is_active ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ !$rate->is_active ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-danger rounded-pill px-4">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.manager.master-data') }}" class="btn btn-secondary rounded-pill px-4">
                    <i class="fas fa-times me-1"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection