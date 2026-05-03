@extends('admin.layouts.app')

@section('title', 'Edit Cabang')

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
        <h4 class="fw-bold mb-0"><i class="fas fa-store me-2 text-danger"></i>Edit Cabang</h4>
    </div>

    <div class="form-section">
        <div class="form-section-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-edit text-danger me-2"></i> Form Edit Cabang
            </h5>
            <small class="text-muted">Edit informasi cabang</small>
        </div>

        <form action="{{ route('admin.manager.update-branch', $branch->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Kode Cabang <span class="required-field">*</span>
                    </label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" 
                           value="{{ old('code', $branch->code) }}" required>
                    @error('code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Nama Cabang <span class="required-field">*</span>
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $branch->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Kota <span class="required-field">*</span>
                    </label>
                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                           value="{{ old('city', $branch->city) }}" required>
                    @error('city')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Telepon <span class="required-field">*</span>
                    </label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                           value="{{ old('phone', $branch->phone) }}" required>
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label fw-bold">
                        Alamat <span class="required-field">*</span>
                    </label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                              rows="3" required>{{ old('address', $branch->address) }}</textarea>
                    @error('address')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $branch->is_active ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ !$branch->is_active ? 'selected' : '' }}>Nonaktif</option>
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