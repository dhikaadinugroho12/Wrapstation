@extends('layouts.app')

@section('title', $artikel->judul . ' - Wrapstation')

@section('content')

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-9">

                <a href="{{ route('artikel.index') }}" class="btn btn-outline-dark mb-4">
                    ← Kembali ke Artikel
                </a>

                <div class="mb-3">
                    <span class="badge bg-dark">
                        {{ $artikel->kategori }}
                    </span>
                </div>

                <h1 class="fw-bold mb-3">
                    {{ $artikel->judul }}
                </h1>

                <p class="text-muted mb-4">
                    Dipublikasikan pada
                    {{ $artikel->created_at->format('d F Y') }}
                </p>

                @if ($artikel->gambar && file_exists(public_path('images/artikel/' . basename($artikel->gambar))))
                    <img src="{{ asset('images/artikel/' . basename($artikel->gambar)) }}" alt="{{ $artikel->judul }}"
                        class="img-fluid rounded shadow-sm w-100 mb-4" style="max-height: 450px; object-fit: cover;">
                @endif

                <div class="article-content" style="font-size: 16px; line-height: 1.9;">

                    {!! nl2br(e($artikel->isi)) !!}

                </div>

                <hr class="my-5">

                <a href="{{ route('artikel.index') }}" class="btn btn-dark">
                    Lihat Artikel Lainnya
                </a>

            </div>

        </div>

    </div>

@endsection
