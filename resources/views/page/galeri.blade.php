@extends('layouts.app')

@section('title', 'Galeri - Wrapstation')

@section('content')

    <div class="container py-5">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Galeri Wrapstation</h1>
            <p class="text-muted">
                Dokumentasi hasil pengerjaan dan aktivitas layanan Wrapstation.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($galeri as $item)
                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm border-0">

                        @if ($item->gambar)
                            <img src="{{ asset($item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}"
                                style="height: 250px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                <span class="text-muted">Gambar tidak tersedia</span>
                            </div>
                        @endif

                        <div class="card-body">

                            <h5 class="card-title fw-bold">
                                {{ $item->judul }}
                            </h5>

                            @if ($item->deskripsi)
                                <p class="text-muted mb-0">
                                    {{ $item->deskripsi }}
                                </p>
                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="text-center py-5">
                        <h5>Belum Ada Foto Galeri</h5>
                        <p class="text-muted mb-0">
                            Foto dokumentasi Wrapstation akan segera tersedia.
                        </p>
                    </div>
                </div>
            @endforelse

        </div>

    </div>

@endsection
