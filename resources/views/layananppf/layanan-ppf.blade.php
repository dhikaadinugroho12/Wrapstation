@extends('layouts.app')

@section('title', 'Layanan PPF - Wrapstation')

@section('content')

    <div class="container py-5">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Layanan PPF Wrapstation</h1>
            <p class="text-muted">
                Pilihan layanan Paint Protection Film untuk melindungi dan menjaga tampilan kendaraan Anda.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($layanan as $item)
                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm border-0">

                        @if ($item->gambar)
                            <img src="{{ asset($item->gambar) }}" class="card-img-top" alt="{{ $item->nama_layanan }}"
                                style="height: 230px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 230px;">
                                <span class="text-muted">Gambar tidak tersedia</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title fw-bold mb-3">
                                {{ $item->nama_layanan }}
                            </h5>

                            <p class="mb-2">
                                <strong>Jenis Kendaraan:</strong><br>
                                {{ $item->jenis_kendaraan }}
                            </p>

                            <p class="text-muted mb-3">
                                {{ $item->deskripsi }}
                            </p>

                            <hr>

                            <div class="mb-2">
                                <strong>Durasi Pengerjaan:</strong>
                                <span>{{ $item->durasi }}</span>
                            </div>

                            <div class="mb-3">
                                <strong>Garansi:</strong>
                                <span>{{ $item->garansi }}</span>
                            </div>

                            <div class="mt-auto">

                                <h5 class="fw-bold mb-2">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </h5>

                                <span class="badge bg-success mb-3">
                                    Tersedia
                                </span>

                                <a href="{{ route('layanan.ppf.detail', $item->id) }}" class="btn btn-primary w-100">
                                    Lihat Detail
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="text-center py-5">
                        <h5>Belum Ada Layanan PPF</h5>
                        <p class="text-muted mb-0">
                            Informasi layanan PPF akan segera tersedia.
                        </p>
                    </div>
                </div>
            @endforelse

        </div>

    </div>

@endsection
