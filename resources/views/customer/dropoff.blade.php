@extends('layouts.customer')

@section('title', 'Dropoff - Ekspedisi Online')

@section('content')
<div class="container py-5">
    <div class="card">
        <div class="card-header bg-primary-custom text-white">
            <h5 class="mb-0"><i class="fas fa-flag-checkered me-2"></i> Layanan Dropoff</h5>
        </div>
        <div class="card-body">
            <p>Halaman ini untuk layanan pengantaran paket ke drop point.</p>
            <p>Fitur sedang dalam pengembangan.</p>
            <a href="{{ route('customer.dashboard') }}" class="btn btn-primary-custom">Kembali</a>
        </div>
    </div>
</div>
@endsection