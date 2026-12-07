@extends('layouts.app')

@section('title', 'Detail Layanan PPF - Wrapstation')

@section('content')

    <div class="container py-5">

        <div class="mb-4">
            <a href="{{ route('layanan.ppf') }}" class="btn btn-outline-secondary">
                &larr; Kembali ke Layanan PPF
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="row g-0">

                <div class="col-md-6">

                    @if ($layanan->gambar)
                        <img src="{{ asset($layanan->gambar) }}" class="img-fluid w-100 h-100"
                            alt="{{ $layanan->nama_layanan }}" style="min-height: 350px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center h-100"
                            style="min-height: 350px;">
                            <span class="text-muted">Gambar tidak tersedia</span>
                        </div>
                    @endif

                </div>

                <div class="col-md-6">

                    <div class="card-body p-4 p-lg-5">

                        <span class="badge bg-success mb-3">
                            Tersedia
                        </span>

                        <h2 class="fw-bold mb-3">
                            {{ $layanan->nama_layanan }}
                        </h2>

                        <p class="text-muted mb-4">
                            {{ $layanan->deskripsi }}
                        </p>

                        <hr>

                        <div class="mb-3">
                            <strong>Jenis Kendaraan</strong>
                            <p class="text-muted mb-0">
                                {{ $layanan->jenis_kendaraan }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <strong>Durasi Pengerjaan</strong>
                            <p class="text-muted mb-0">
                                {{ $layanan->durasi }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <strong>Garansi</strong>
                            <p class="text-muted mb-0">
                                {{ $layanan->garansi }}
                            </p>
                        </div>

                        <hr>

                        <h3 class="fw-bold mb-4">
                            Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                        </h3>

                        <a href="{{ route('layanan.ppf') }}" class="btn btn-primary">
                            Lihat Layanan Lainnya
                        </a>

                    </div>

                </div>

            </div>
        </div>

    </div>

@endsection
