@extends('layouts.admin')

@section('title', 'Dashboard Admin - Wrapstation')
@section('page-title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h4>Dashboard</h4>
        <p class="text-muted">
            Selamat datang di halaman admin Wrapstation.
        </p>
    </div>

    <div class="dashboard-card">
        <p class="text-muted mb-2">Total Layanan PPF</p>
        <h3 class="fw-bold mb-0">{{ $jumlahLayanan }}</h3>
    </div>

@endsection
