@extends('admin.layouts.app')

@section('title', 'Edit Provinsi')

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
        <h4 class="fw-bold mb-0"><i class="fas fa-map me-2 text-danger"></i>Edit Provinsi</h4>
    </div>

    <div class="form-section">
        <div class="form-section-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-edit text-danger me-2"></i> Form Edit Provinsi
            </h5>
            <small class="text-muted">Edit informasi provinsi</small>
        </div>

        <form action="{{ route('admin.manager.update-province', $province->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Nama Provinsi <span class="required-field">*</span>
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $province->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Kode <span class="required-field">*</span>
                    </label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" 
                           value="{{ old('code', $province->code) }}" required>
                    @error('code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Pulau</label>
                    <select name="island" class="form-select">
                        <option value="">Pilih Pulau</option>
                        <option value="Sumatera" {{ $province->island == 'Sumatera' ? 'selected' : '' }}>Sumatera</option>
                        <option value="Jawa" {{ $province->island == 'Jawa' ? 'selected' : '' }}>Jawa</option>
                        <option value="Kalimantan" {{ $province->island == 'Kalimantan' ? 'selected' : '' }}>Kalimantan</option>
                        <option value="Sulawesi" {{ $province->island == 'Sulawesi' ? 'selected' : '' }}>Sulawesi</option>
                        <option value="Bali & Nusa Tenggara" {{ $province->island == 'Bali & Nusa Tenggara' ? 'selected' : '' }}>Bali & Nusa Tenggara</option>
                        <option value="Maluku" {{ $province->island == 'Maluku' ? 'selected' : '' }}>Maluku</option>
                        <option value="Papua" {{ $province->island == 'Papua' ? 'selected' : '' }}>Papua</option>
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