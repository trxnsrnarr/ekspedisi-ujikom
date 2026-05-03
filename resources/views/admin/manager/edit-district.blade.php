@extends('admin.layouts.app')

@section('title', 'Edit Kecamatan')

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
        <h4 class="fw-bold mb-0"><i class="fas fa-road me-2 text-danger"></i>Edit Kecamatan</h4>
    </div>

    <div class="form-section">
        <div class="form-section-header">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-edit text-danger me-2"></i> Form Edit Kecamatan
            </h5>
            <small class="text-muted">Edit informasi kecamatan</small>
        </div>

        <form action="{{ route('admin.manager.update-district', $district->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">
                        Kota <span class="required-field">*</span>
                    </label>
                    <select name="city_id" class="form-select @error('city_id') is-invalid @enderror" required>
                        <option value="">Pilih Kota</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ $district->city_id == $city->id ? 'selected' : '' }}>
                                {{ $city->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('city_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Nama Kecamatan <span class="required-field">*</span>
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $district->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kode Pos</label>
                    <input type="text" name="postal_code" class="form-control" 
                           value="{{ old('postal_code', $district->postal_code) }}">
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