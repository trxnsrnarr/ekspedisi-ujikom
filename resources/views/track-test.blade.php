<!DOCTYPE html>
<html>
<head>
    <title>Test Tracking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h4>TEST - Daftar Pengiriman</h4>
        </div>
        <div class="card-body">
            @php
                // Cek variabel
                if(!isset($shipments)) {
                    echo '<div class="alert alert-danger">Variable $shipments TIDAK ADA!</div>';
                } elseif($shipments->count() == 0) {
                    echo '<div class="alert alert-warning">Data shipments KOSONG!</div>';
                } else {
                    echo '<div class="alert alert-success">Data shipments ADA! Jumlah: ' . $shipments->count() . '</div>';
                }
            @endphp

            @if(isset($shipments) && $shipments->count() > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No. Resi</th>
                            <th>Berat</th>
                            <th>Status</th>
                        </th
                    </thead>
                    <tbody>
                        @foreach($shipments as $s)
                        <tr>
                            <td>{{ $s->tracking_number }}</td
                            <td>{{ $s->total_weight }} kg</td
                            <td>{{ $s->status }}</td
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-danger">TIDAK ADA DATA</div>
            @endif
        </div>
    </div>
</div>
</body>
</html>