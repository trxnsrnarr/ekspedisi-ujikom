@extends('admin.layouts.app')

@section('title', 'Dashboard Manager')

@section('content')
<style>
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(230,0,18,0.1);
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-chart-line me-2 text-danger"></i>Dashboard Manager</h4>
            <p class="text-muted">Ringkasan aktivitas pengiriman cabang Anda</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Pengiriman</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_shipments'] ?? 0 }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-truck fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pendapatan</p>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($stats['branch_revenue'] ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pengiriman Aktif</p>
                        <h3 class="fw-bold mb-0">{{ $stats['active_shipments'] ?? 0 }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-spinner fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Kurir</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_couriers'] ?? 0 }}</h3>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-motorcycle fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Navigasi -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="stat-card text-center" style="cursor: pointer;" onclick="location.href='{{ route('admin.monitoring') }}'">
                <div class="bg-danger bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="fas fa-truck fa-2x text-danger mt-2"></i>
                </div>
                <h5 class="fw-bold">Monitoring Pengiriman</h5>
                <p class="text-muted small">Pantau semua pengiriman cabang Anda</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center" style="cursor: pointer;" onclick="location.href='{{ route('admin.users') }}'">
                <div class="bg-danger bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="fas fa-users fa-2x text-danger mt-2"></i>
                </div>
                <h5 class="fw-bold">Manajemen User</h5>
                <p class="text-muted small">Kelola user, kurir, cashier, manager</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center" style="cursor: pointer;" onclick="location.href='{{ route('admin.customers') }}'">
                <div class="bg-danger bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="fas fa-user-friends fa-2x text-danger mt-2"></i>
                </div>
                <h5 class="fw-bold">Data Customer</h5>
                <p class="text-muted small">Lihat data customer</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center" style="cursor: pointer;" onclick="location.href='{{ route('admin.reports') }}'">
                <div class="bg-danger bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="fas fa-file-alt fa-2x text-danger mt-2"></i>
                </div>
                <h5 class="fw-bold">Laporan</h5>
                <p class="text-muted small">Export laporan pengiriman</p>
            </div>
        </div>
    </div>
</div>
@endsection