@extends('admin.layouts.app')

@section('title', 'Laporan Pengiriman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-file-alt me-2 text-danger"></i>Laporan Pengiriman</h4>
            <p class="text-muted">Export laporan pengiriman cabang Anda</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" id="reportStartDate" class="form-control" value="{{ date('Y-m-01') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" id="reportEndDate" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">&nbsp;</label>
                    <button class="btn btn-danger w-100 rounded-pill" onclick="exportReport()">
                        <i class="fas fa-file-excel me-2"></i> Export ke Excel
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Resi</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Rute</th>
                            <th>Status</th>
                            <th>Total Harga</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportShipments as $shipment)
                        <tr>
                            <td>{{ $shipment->tracking_number }}</td>
                            <td>{{ $shipment->sender_name }}</td>
                            <td>{{ $shipment->receiver_name }}</td>
                            <td>{{ $shipment->originBranch->city ?? '-' }} → {{ $shipment->destinationBranch->city ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</td>
                            <td>Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</td>
                            <td>{{ $shipment->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function exportReport() {
    const startDate = document.getElementById('reportStartDate').value;
    const endDate = document.getElementById('reportEndDate').value;
    window.location.href = '/admin/manager/export-report?start=' + startDate + '&end=' + endDate;
}
</script>
@endsection