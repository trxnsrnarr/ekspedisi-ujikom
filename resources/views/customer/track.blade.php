@extends('layouts.customer')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Daftar Pengiriman Saya</h4>
        </div>
        <div class="card-body">
            @if(isset($shipments) && $shipments->count() > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No. Resi</th>
                            <th>Berat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shipments as $s)
                        <tr>
                            <td>{{ $s->tracking_number }}</td
                            <td>{{ $s->total_weight }} kg</td
                            <td>{{ ucfirst(str_replace('_', ' ', $s->status)) }}</td
                            <td>
                                <a href="{{ url('/customer/track?tracking_number=' . $s->tracking_number) }}" class="btn btn-sm btn-danger">
                                    Detail
                                </a>
                            </td
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning">Belum ada pengiriman</div>
            @endif
        </div>
    </div>
</div>
@endsection