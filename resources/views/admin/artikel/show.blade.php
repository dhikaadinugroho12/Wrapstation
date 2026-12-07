@extends('layouts.admin')

@section('title', 'Detail Artikel - Wrapstation')
@section('page-title', 'Detail Artikel')

@section('content')

    <div class="mb-4">
        <h4>Detail Artikel</h4>
        <p class="text-muted">Informasi lengkap artikel Wrapstation.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="mb-4">
                <label class="fw-semibold text-muted">Judul Artikel</label>
                <h4>{{ $artikel->judul }}</h4>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-muted">Kategori</label>
                <p>{{ $artikel->kategori }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-muted">Status</label>
                <p>
                    <span class="badge {{ $artikel->status == 'Publikasi' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $artikel->status }}
                    </span>
                </p>
            </div>

            <div class="mb-4">
                <label class="fw-semibold text-muted">Gambar Artikel</label>

                @if ($artikel->gambar)
                    <div class="mt-2">
                        <img src="{{ asset('images/artikel/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}"
                            style="max-width: 400px; width: 100%; height: auto;">
                    </div>
                @else
                    <p class="text-muted">Tidak ada gambar.</p>
                @endif
            </div>

            <div class="mb-4">
                <label class="fw-semibold text-muted">Isi Artikel</label>

                <div class="border rounded p-3 mt-2" style="white-space: pre-line; min-height: 150px;">
                    {{ $artikel->isi }}
                </div>
            </div>

            <div class="mb-3">
                <label class="fw-semibold text-muted">Tanggal Dibuat</label>
                <p>{{ $artikel->created_at->format('d-m-Y H:i') }}</p>
            </div>

            <div class="d-flex gap-2">

                <a href="{{ route('admin.artikel.edit', $artikel->id) }}" class="btn btn-warning">
                    Edit Artikel
                </a>

                <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </div>
    </div>

@endsection
