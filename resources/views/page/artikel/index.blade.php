@extends('layouts.app')

@section('title', 'Artikel - Wrapstation')

@section('content')

    <div class="container py-5">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Artikel Wrapstation</h1>
            <p class="text-muted">
                Informasi, tips, dan edukasi seputar Paint Protection Film
                serta perawatan kendaraan.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($artikels as $artikel)
                <div class="col-md-4">

                    <div class="card h-100 shadow-sm border-0">

                        @if ($artikel->gambar && file_exists(public_path('images/artikel/' . basename($artikel->gambar))))
                            <img src="{{ asset('images/artikel/' . basename($artikel->gambar)) }}" class="card-img-top"
                                alt="{{ $artikel->judul }}" style="height: 230px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 230px;">
                                <span class="text-muted">Tidak ada gambar</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">

                            <span class="badge bg-dark align-self-start mb-2">
                                {{ $artikel->kategori }}
                            </span>

                            <h5 class="card-title fw-bold">
                                {{ $artikel->judul }}
                            </h5>

                            <p class="card-text text-muted">
                                {{ \Illuminate\Support\Str::limit(strip_tags($artikel->isi), 120) }}
                            </p>

                            <a href="{{ route('artikel.show', $artikel->id) }}" class="btn btn-dark mt-auto">
                                baca selengkapnya
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <h5>Belum Ada Artikel</h5>
                    <p class="text-muted">
                        Artikel dari Wrapstation akan segera hadir.
                    </p>
                </div>
            @endforelse

        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $artikels->links('pagination::bootstrap-5') }}
        </div>

    </div>

@endsection
