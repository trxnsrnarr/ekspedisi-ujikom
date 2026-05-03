@extends('admin.layouts.app')

@section('title', 'Master Data')

@section('content')
<style>
    .nav-tabs-custom .nav-link {
        color: #4a5568;
        font-weight: 600;
        padding: 12px 24px;
        border: none;
        border-bottom: 3px solid transparent;
    }
    .nav-tabs-custom .nav-link:hover {
        border-color: #e2e8f0;
    }
    .nav-tabs-custom .nav-link.active {
        color: #e60012;
        border-bottom-color: #e60012;
        background: transparent;
    }
    .table-master {
        font-size: 13px;
    }
    .table-master thead th {
        background: #f8fafc;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 10px;
    }
    .table-master tbody td {
        padding: 10px;
        vertical-align: middle;
    }
    .btn-action {
        padding: 4px 8px;
        margin: 0 2px;
    }
    .search-filter {
        margin-bottom: 16px;
    }
    .filter-input {
        max-width: 250px;
    }
    .badge-active {
        background: #d1fae5;
        color: #059669;
        padding: 4px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-inactive {
        background: #fee2e2;
        color: #dc2626;
        padding: 4px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }
    .card-stats {
        background: linear-gradient(135deg, #e60012 0%, #cc0010 100%);
        border-radius: 16px;
        padding: 16px 20px;
        color: white;
        margin-bottom: 20px;
    }
    .card-stats h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 0;
    }
    .card-stats p {
        margin-bottom: 0;
        opacity: 0.9;
        font-size: 12px;
    }

    /* Highlight untuk hasil pencarian */
    .table-master tbody tr.highlight {
        background-color: #fff3cd !important;
    }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-database me-2 text-danger"></i>Master Data</h4>
            <p class="text-muted">Kelola cabang, provinsi, kota, kecamatan, dan tarif</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card-stats">
                <p><i class="fas fa-store me-1"></i> Total Cabang</p>
                <h3>{{ $branches->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stats" style="background: linear-gradient(135deg, #2563eb, #1e40af);">
                <p><i class="fas fa-map me-1"></i> Total Provinsi</p>
                <h3>{{ $provinces->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stats" style="background: linear-gradient(135deg, #10b981, #059669);">
                <p><i class="fas fa-city me-1"></i> Total Kota</p>
                <h3>{{ $cities->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stats" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <p><i class="fas fa-tag me-1"></i> Total Tarif</p>
                <h3>{{ $rates->count() }}</h3>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs-custom mb-4" id="masterTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="branch-tab" data-bs-toggle="tab" data-bs-target="#branch" type="button" role="tab">
                <i class="fas fa-store me-2"></i> Cabang
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="province-tab" data-bs-toggle="tab" data-bs-target="#province" type="button" role="tab">
                <i class="fas fa-map me-2"></i> Provinsi
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="city-tab" data-bs-toggle="tab" data-bs-target="#city" type="button" role="tab">
                <i class="fas fa-city me-2"></i> Kota
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="district-tab" data-bs-toggle="tab" data-bs-target="#district" type="button" role="tab">
                <i class="fas fa-road me-2"></i> Kecamatan
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="rate-tab" data-bs-toggle="tab" data-bs-target="#rate" type="button" role="tab">
                <i class="fas fa-tags me-2"></i> Tarif
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Tab Cabang -->
        <div class="tab-pane fade show active" id="branch" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-store me-2 text-danger"></i>Data Cabang</h6>
                    <div class="d-flex gap-2">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" id="searchBranch" class="form-control" placeholder="Cari cabang, kota, kode...">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch('searchBranch', 'branchTable')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <button class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addBranchModal">
                            <i class="fas fa-plus me-1"></i> Tambah Cabang
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-master mb-0" id="branchTable">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Cabang</th>
                                    <th>Kota</th>
                                    <th>Alamat</th>
                                    <th>Telepon</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($branches as $branch)
                                <tr class="branch-row">
                                    <td><span class="badge bg-light text-dark">{{ $branch->code }}</span></td>
                                    <td><strong>{{ $branch->name }}</strong></td>
                                    <td>{{ $branch->city }}</td>
                                    <td>{{ Str::limit($branch->address, 40) }}</td>
                                    <td>{{ $branch->phone }}</td>
                                    <td>
                                        @if($branch->is_active)
                                            <span class="badge-active">Aktif</span>
                                        @else
                                            <span class="badge-inactive">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-info rounded-circle btn-action" onclick="viewBranch({{ $branch->id }})" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning rounded-circle btn-action" onclick="editBranch({{ $branch->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action" onclick="deleteBranch({{ $branch->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data cabang</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Provinsi -->
        <div class="tab-pane fade" id="province" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-map me-2 text-danger"></i>Data Provinsi</h6>
                    <div class="d-flex gap-2">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" id="searchProvince" class="form-control" placeholder="Cari provinsi, kode...">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch('searchProvince', 'provinceTable')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <button class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addProvinceModal">
                            <i class="fas fa-plus me-1"></i> Tambah Provinsi
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-master mb-0" id="provinceTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Provinsi</th>
                                    <th>Kode</th>
                                    <th>Pulau</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($provinces as $province)
                                <tr class="province-row">
                                    <td>{{ $province->id }}</td>
                                    <td><strong>{{ $province->name }}</strong></td>
                                    <td>{{ $province->code }}</td>
                                    <td>{{ $province->island ?? '-' }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-info rounded-circle btn-action" onclick="viewProvince({{ $province->id }})" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning rounded-circle btn-action" onclick="editProvince({{ $province->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action" onclick="deleteProvince({{ $province->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data provinsi</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Kota -->
        <div class="tab-pane fade" id="city" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-city me-2 text-danger"></i>Data Kota</h6>
                    <div class="d-flex gap-2">
                        <div class="input-group input-group-sm" style="width: 300px;">
                            <input type="text" id="searchCity" class="form-control" placeholder="Cari kota, provinsi...">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch('searchCity', 'cityTable')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <select id="filterCityProvince" class="form-select form-select-sm" style="width: 180px;" onchange="filterCityByProvince()">
                            <option value="">Semua Provinsi</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province->name }}">{{ $province->name }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addCityModal">
                            <i class="fas fa-plus me-1"></i> Tambah Kota
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-master mb-0" id="cityTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Provinsi</th>
                                    <th>Nama Kota</th>
                                    <th>Tipe</th>
                                    <th>Kode Pos</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cities as $city)
                                <tr class="city-row" data-province="{{ $city->province->name ?? '' }}">
                                    <td>{{ $city->id }}</td>
                                    <td>{{ $city->province->name ?? '-' }}</td>
                                    <td><strong>{{ $city->name }}</strong></td>
                                    <td>{{ $city->type ?? '-' }}</td>
                                    <td>{{ $city->postal_code ?? '-' }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-info rounded-circle btn-action" onclick="viewCity({{ $city->id }})" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning rounded-circle btn-action" onclick="editCity({{ $city->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action" onclick="deleteCity({{ $city->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data kota</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Kecamatan -->
        <div class="tab-pane fade" id="district" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-road me-2 text-danger"></i>Data Kecamatan</h6>
                    <div class="d-flex gap-2">
                        <div class="input-group input-group-sm" style="width: 300px;">
                            <input type="text" id="searchDistrict" class="form-control" placeholder="Cari kecamatan, kota...">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch('searchDistrict', 'districtTable')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <select id="filterDistrictCity" class="form-select form-select-sm" style="width: 180px;" onchange="filterDistrictByCity()">
                            <option value="">Semua Kota</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->name }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addDistrictModal">
                            <i class="fas fa-plus me-1"></i> Tambah Kecamatan
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-master mb-0" id="districtTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Kota</th>
                                    <th>Nama Kecamatan</th>
                                    <th>Kode Pos</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($districts as $district)
                                <tr class="district-row" data-city="{{ $district->city->name ?? '' }}">
                                    <td>{{ $district->id }}</td>
                                    <td>{{ $district->city->name ?? '-' }}</td>
                                    <td><strong>{{ $district->name }}</strong></td>
                                    <td>{{ $district->postal_code ?? '-' }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-info rounded-circle btn-action" onclick="viewDistrict({{ $district->id }})" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning rounded-circle btn-action" onclick="editDistrict({{ $district->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action" onclick="deleteDistrict({{ $district->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data kecamatan</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Tarif -->
        <div class="tab-pane fade" id="rate" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-tags me-2 text-danger"></i>Data Tarif</h6>
                    <div class="d-flex gap-2">
                        <div class="input-group input-group-sm" style="width: 300px;">
                            <input type="text" id="searchRate" class="form-control" placeholder="Cari kota asal, kota tujuan...">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch('searchRate', 'rateTable')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <select id="filterRateStatus" class="form-select form-select-sm" style="width: 120px;" onchange="filterRateByStatus()">
                            <option value="">Semua Status</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                        <button class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addRateModal">
                            <i class="fas fa-plus me-1"></i> Tambah Tarif
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-master mb-0" id="rateTable">
                            <thead>
                                <tr>
                                    <th>Kota Asal</th>
                                    <th>Kota Tujuan</th>
                                    <th>Harga/kg</th>
                                    <th>Estimasi Hari</th>
                                    <th>Layanan</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rates as $rate)
                                <tr class="rate-row" data-status="{{ $rate->is_active ? 'Aktif' : 'Nonaktif' }}">
                                    <td><strong>{{ $rate->origin_city }}</strong></td>
                                    <td><i class="fas fa-arrow-right text-danger mx-1"></i> {{ $rate->destination_city }}</td>
                                    <td class="text-danger fw-bold">Rp {{ number_format($rate->price_per_kg, 0, ',', '.') }}</td>
                                    <td>{{ $rate->estimated_days }} hari</td>
                                    <td>{{ ucfirst($rate->service_type) }}</td>
                                    <td>
                                        @if($rate->is_active)
                                            <span class="badge-active">Aktif</span>
                                        @else
                                            <span class="badge-inactive">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-info rounded-circle btn-action" onclick="viewRate({{ $rate->id }})" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning rounded-circle btn-action" onclick="editRate({{ $rate->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action" onclick="deleteRate({{ $rate->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data tarif</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================= -->
<!-- MODAL TAMBAH CABANG -->
<!-- ============================================= -->
<div class="modal fade" id="addBranchModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-store me-2"></i>Tambah Cabang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.manager.store-branch') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Cabang <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: CGK01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Cabang <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Nama cabang" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kota <span class="text-danger">*</span></label>
                        <input type="text" name="city" class="form-control" placeholder="Kota" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="Nomor telepon" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL TAMBAH PROVINSI -->
<!-- ============================================= -->
<div class="modal fade" id="addProvinceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-map me-2"></i>Tambah Provinsi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.manager.store-province') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Provinsi <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Nama provinsi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Kode provinsi (contoh: JKT)" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pulau</label>
                        <select name="island" class="form-select">
                            <option value="">Pilih Pulau</option>
                            <option value="Sumatera">Sumatera</option>
                            <option value="Jawa">Jawa</option>
                            <option value="Kalimantan">Kalimantan</option>
                            <option value="Sulawesi">Sulawesi</option>
                            <option value="Bali & Nusa Tenggara">Bali & Nusa Tenggara</option>
                            <option value="Maluku">Maluku</option>
                            <option value="Papua">Papua</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL TAMBAH KOTA -->
<!-- ============================================= -->
<div class="modal fade" id="addCityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-city me-2"></i>Tambah Kota</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.manager.store-city') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Provinsi <span class="text-danger">*</span></label>
                        <select name="province_id" class="form-select" required>
                            <option value="">Pilih Provinsi</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province->id }}">{{ $province->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kota <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Nama kota" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipe</label>
                        <select name="type" class="form-select">
                            <option value="kota">Kota</option>
                            <option value="kabupaten">Kabupaten</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Pos</label>
                        <input type="text" name="postal_code" class="form-control" placeholder="Kode pos">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL TAMBAH KECAMATAN -->
<!-- ============================================= -->
<div class="modal fade" id="addDistrictModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-road me-2"></i>Tambah Kecamatan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.manager.store-district') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kota <span class="text-danger">*</span></label>
                        <select name="city_id" class="form-select" required>
                            <option value="">Pilih Kota</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Nama kecamatan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Pos</label>
                        <input type="text" name="postal_code" class="form-control" placeholder="Kode pos">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL TAMBAH TARIF -->
<!-- ============================================= -->
<div class="modal fade" id="addRateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-tags me-2"></i>Tambah Tarif</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.manager.store-rate') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kota Asal <span class="text-danger">*</span></label>
                        <input type="text" name="origin_city" class="form-control" placeholder="Contoh: Jakarta" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kota Tujuan <span class="text-danger">*</span></label>
                        <input type="text" name="destination_city" class="form-control" placeholder="Contoh: Surabaya" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga per Kg <span class="text-danger">*</span></label>
                        <input type="number" name="price_per_kg" class="form-control" placeholder="Harga per kilogram" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Estimasi Hari <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_days" class="form-control" placeholder="Jumlah hari" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Layanan</label>
                        <select name="service_type" class="form-select">
                            <option value="reguler">Reguler</option>
                            <option value="one_day">One Day</option>
                            <option value="express">Express</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL DETAIL CABANG -->
<!-- ============================================= -->
<div class="modal fade" id="detailBranchModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-store me-2"></i>Detail Cabang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr><td width="120"><strong>Kode</strong></td><td>: <span id="detailBranchCode"></span></td></tr>
                    <tr><td><strong>Nama</strong></td><td>: <span id="detailBranchName"></span></td></tr>
                    <tr><td><strong>Kota</strong></td><td>: <span id="detailBranchCity"></span></td></tr>
                    <tr><td><strong>Alamat</strong></td><td>: <span id="detailBranchAddress"></span></td></tr>
                    <tr><td><strong>Telepon</strong></td><td>: <span id="detailBranchPhone"></span></td></tr>
                    <tr><td><strong>Status</strong></td><td>: <span id="detailBranchStatus"></span></td></tr>
                    <tr><td><strong>Dibuat</strong></td><td>: <span id="detailBranchCreated"></span></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL DETAIL PROVINSI -->
<!-- ============================================= -->
<div class="modal fade" id="detailProvinceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-map me-2"></i>Detail Provinsi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr><td width="120"><strong>ID</strong></td><td>: <span id="detailProvinceId"></span></td></tr>
                    <tr><td><strong>Nama</strong></td><td>: <span id="detailProvinceName"></span></td></tr>
                    <tr><td><strong>Kode</strong></td><td>: <span id="detailProvinceCode"></span></td></tr>
                    <tr><td><strong>Pulau</strong></td><td>: <span id="detailProvinceIsland"></span></td></tr>
                    <tr><td><strong>Dibuat</strong></td><td>: <span id="detailProvinceCreated"></span></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL DETAIL KOTA -->
<!-- ============================================= -->
<div class="modal fade" id="detailCityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-city me-2"></i>Detail Kota</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr><td width="120"><strong>ID</strong></td><td>: <span id="detailCityId"></span></td></tr>
                    <tr><td><strong>Provinsi</strong></td><td>: <span id="detailCityProvince"></span></td></tr>
                    <tr><td><strong>Nama</strong></td><td>: <span id="detailCityName"></span></td></tr>
                    <tr><td><strong>Tipe</strong></td><td>: <span id="detailCityType"></span></td></tr>
                    <tr><td><strong>Kode Pos</strong></td><td>: <span id="detailCityPostal"></span></td></tr>
                    <tr><td><strong>Dibuat</strong></td><td>: <span id="detailCityCreated"></span></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL DETAIL KECAMATAN -->
<!-- ============================================= -->
<div class="modal fade" id="detailDistrictModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-road me-2"></i>Detail Kecamatan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr><td width="120"><strong>ID</strong></td><td>: <span id="detailDistrictId"></span></td></tr>
                    <tr><td><strong>Kota</strong></td><td>: <span id="detailDistrictCity"></span></td></tr>
                    <tr><td><strong>Nama</strong></td><td>: <span id="detailDistrictName"></span></td></tr>
                    <tr><td><strong>Kode Pos</strong></td><td>: <span id="detailDistrictPostal"></span></td></tr>
                    <tr><td><strong>Dibuat</strong></td><td>: <span id="detailDistrictCreated"></span></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL DETAIL TARIF -->
<!-- ============================================= -->
<div class="modal fade" id="detailRateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-tags me-2"></i>Detail Tarif</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr><td width="120"><strong>Kota Asal</strong></td><td>: <span id="detailRateOrigin"></span></td></tr>
                    <tr><td><strong>Kota Tujuan</strong></td><td>: <span id="detailRateDestination"></span></td></tr>
                    <tr><td><strong>Harga per Kg</strong></td><td>: <span id="detailRatePrice"></span></td></tr>
                    <tr><td><strong>Estimasi Hari</strong></td><td>: <span id="detailRateDays"></span></td></tr>
                    <tr><td><strong>Layanan</strong></td><td>: <span id="detailRateService"></span></td></tr>
                    <tr><td><strong>Status</strong></td><td>: <span id="detailRateStatus"></span></td></tr>
                    <tr><td><strong>Dibuat</strong></td><td>: <span id="detailRateCreated"></span></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Pastikan jQuery sudah loaded
$(document).ready(function() {
    
    // =============================================
    // FUNGSI FILTER PENCARIAN
    // =============================================
    
    // Filter untuk Branch
    $('#searchBranch').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#branchTable tbody tr').each(function() {
            var text = $(this).text().toLowerCase();
            $(this).toggle(text.indexOf(value) > -1);
        });
    });
    
    // Filter untuk Province
    $('#searchProvince').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#provinceTable tbody tr').each(function() {
            var text = $(this).text().toLowerCase();
            $(this).toggle(text.indexOf(value) > -1);
        });
    });
    
    // Filter untuk City - dengan kombinasi pencarian teks + dropdown provinsi
    function filterCityByProvince() {
        var province = $('#filterCityProvince').val().toLowerCase();
        var search = $('#searchCity').val().toLowerCase();
        
        $('#cityTable tbody tr').each(function() {
            var rowProvince = $(this).data('province')?.toLowerCase() || '';
            var rowText = $(this).text().toLowerCase();
            var matchProvince = province === '' || rowProvince === province;
            var matchSearch = search === '' || rowText.indexOf(search) > -1;
            $(this).toggle(matchProvince && matchSearch);
        });
    }
    
    $('#searchCity').on('keyup', function() {
        filterCityByProvince();
    });
    
    $('#filterCityProvince').on('change', function() {
        filterCityByProvince();
    });
    
    // Filter untuk District - dengan kombinasi pencarian teks + dropdown kota
    function filterDistrictByCity() {
        var city = $('#filterDistrictCity').val().toLowerCase();
        var search = $('#searchDistrict').val().toLowerCase();
        
        $('#districtTable tbody tr').each(function() {
            var rowCity = $(this).data('city')?.toLowerCase() || '';
            var rowText = $(this).text().toLowerCase();
            var matchCity = city === '' || rowCity === city;
            var matchSearch = search === '' || rowText.indexOf(search) > -1;
            $(this).toggle(matchCity && matchSearch);
        });
    }
    
    $('#searchDistrict').on('keyup', function() {
        filterDistrictByCity();
    });
    
    $('#filterDistrictCity').on('change', function() {
        filterDistrictByCity();
    });
    
    // Filter untuk Rate - dengan kombinasi pencarian teks + dropdown status
    function filterRateByStatus() {
        var status = $('#filterRateStatus').val();
        var search = $('#searchRate').val().toLowerCase();
        
        $('#rateTable tbody tr').each(function() {
            var rowStatus = $(this).data('status');
            var rowText = $(this).text().toLowerCase();
            var matchStatus = status === '' || rowStatus === status;
            var matchSearch = search === '' || rowText.indexOf(search) > -1;
            $(this).toggle(matchStatus && matchSearch);
        });
    }
    
    $('#searchRate').on('keyup', function() {
        filterRateByStatus();
    });
    
    $('#filterRateStatus').on('change', function() {
        filterRateByStatus();
    });
    
});

// Clear search function (diletakkan di luar $(document).ready)
function clearSearch(inputId, tableId) {
    $('#' + inputId).val('');
    $('#' + tableId + ' tbody tr').show();
    
    // Reset dropdown filters juga jika ada
    if (inputId === 'searchCity') {
        $('#filterCityProvince').val('');
    }
    if (inputId === 'searchDistrict') {
        $('#filterDistrictCity').val('');
    }
    if (inputId === 'searchRate') {
        $('#filterRateStatus').val('');
    }
}

// Branch functions
function editBranch(id) {
    window.location.href = '/admin/manager/master-data/branch/' + id + '/edit';
}

function deleteBranch(id) {
    Swal.fire({
        title: 'Hapus Cabang?',
        text: 'Data cabang akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/manager/master-data/branch/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    Swal.fire('Terhapus!', 'Cabang berhasil dihapus', 'success').then(() => location.reload());
                },
                error: function() {
                    Swal.fire('Gagal!', 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

// Province functions
function editProvince(id) {
    window.location.href = '/admin/manager/master-data/province/' + id + '/edit';
}

function deleteProvince(id) {
    Swal.fire({
        title: 'Hapus Provinsi?',
        text: 'Data provinsi akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/manager/master-data/province/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    Swal.fire('Terhapus!', 'Provinsi berhasil dihapus', 'success').then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    Swal.fire('Gagal!', msg, 'error');
                }
            });
        }
    });
}

// City functions
function editCity(id) {
    window.location.href = '/admin/manager/master-data/city/' + id + '/edit';
}

function deleteCity(id) {
    Swal.fire({
        title: 'Hapus Kota?',
        text: 'Data kota akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/manager/master-data/city/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Terhapus!', response.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    Swal.fire('Gagal!', msg, 'error');
                }
            });
        }
    });
}

// District functions
function editDistrict(id) {
    window.location.href = '/admin/manager/master-data/district/' + id + '/edit';
}

function deleteDistrict(id) {
    Swal.fire({
        title: 'Hapus Kecamatan?',
        text: 'Data kecamatan akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/manager/master-data/district/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Terhapus!', response.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    Swal.fire('Gagal!', msg, 'error');
                }
            });
        }
    });
}

// Rate functions
function editRate(id) {
    window.location.href = '/admin/manager/master-data/rate/' + id + '/edit';
}

function deleteRate(id) {
    Swal.fire({
        title: 'Hapus Tarif?',
        text: 'Data tarif akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e60012',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/manager/master-data/rate/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Terhapus!', response.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    Swal.fire('Gagal!', msg, 'error');
                }
            });
        }
    });
}

// =============================================
// FUNGSI DETAIL POPUP
// =============================================

// Detail Cabang
function viewBranch(id) {
    $.ajax({
        url: '/admin/manager/master-data/branch/' + id,
        method: 'GET',
        success: function(data) {
            $('#detailBranchCode').text(data.code);
            $('#detailBranchName').text(data.name);
            $('#detailBranchCity').text(data.city);
            $('#detailBranchAddress').text(data.address);
            $('#detailBranchPhone').text(data.phone);
            $('#detailBranchStatus').html(data.is_active ? '<span class="badge-active">Aktif</span>' : '<span class="badge-inactive">Nonaktif</span>');
            $('#detailBranchCreated').text(data.created_at);
            $('#detailBranchModal').modal('show');
        },
        error: function() {
            Swal.fire('Gagal!', 'Gagal memuat data cabang', 'error');
        }
    });
}

// Detail Provinsi
function viewProvince(id) {
    $.ajax({
        url: '/admin/manager/master-data/province/' + id,
        method: 'GET',
        success: function(data) {
            $('#detailProvinceId').text(data.id);
            $('#detailProvinceName').text(data.name);
            $('#detailProvinceCode').text(data.code);
            $('#detailProvinceIsland').text(data.island || '-');
            $('#detailProvinceCreated').text(data.created_at);
            $('#detailProvinceModal').modal('show');
        },
        error: function() {
            Swal.fire('Gagal!', 'Gagal memuat data provinsi', 'error');
        }
    });
}

// Detail Kota
function viewCity(id) {
    $.ajax({
        url: '/admin/manager/master-data/city/' + id,
        method: 'GET',
        success: function(data) {
            $('#detailCityId').text(data.id);
            $('#detailCityProvince').text(data.province?.name || '-');
            $('#detailCityName').text(data.name);
            $('#detailCityType').text(data.type || '-');
            $('#detailCityPostal').text(data.postal_code || '-');
            $('#detailCityCreated').text(data.created_at);
            $('#detailCityModal').modal('show');
        },
        error: function() {
            Swal.fire('Gagal!', 'Gagal memuat data kota', 'error');
        }
    });
}

// Detail Kecamatan
function viewDistrict(id) {
    $.ajax({
        url: '/admin/manager/master-data/district/' + id,
        method: 'GET',
        success: function(data) {
            $('#detailDistrictId').text(data.id);
            $('#detailDistrictCity').text(data.city?.name || '-');
            $('#detailDistrictName').text(data.name);
            $('#detailDistrictPostal').text(data.postal_code || '-');
            $('#detailDistrictCreated').text(data.created_at);
            $('#detailDistrictModal').modal('show');
        },
        error: function() {
            Swal.fire('Gagal!', 'Gagal memuat data kecamatan', 'error');
        }
    });
}

// Detail Tarif
function viewRate(id) {
    $.ajax({
        url: '/admin/manager/master-data/rate/' + id,
        method: 'GET',
        success: function(data) {
            $('#detailRateOrigin').text(data.origin_city);
            $('#detailRateDestination').text(data.destination_city);
            $('#detailRatePrice').text('Rp ' + new Intl.NumberFormat('id-ID').format(data.price_per_kg));
            $('#detailRateDays').text(data.estimated_days + ' hari');
            $('#detailRateService').text(data.service_type);
            $('#detailRateStatus').html(data.is_active ? '<span class="badge-active">Aktif</span>' : '<span class="badge-inactive">Nonaktif</span>');
            $('#detailRateCreated').text(data.created_at);
            $('#detailRateModal').modal('show');
        },
        error: function() {
            Swal.fire('Gagal!', 'Gagal memuat data tarif', 'error');
        }
    });
}
</script>
@endsection