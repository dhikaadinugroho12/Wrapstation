@extends('layouts.admin')

@section('title', 'Detail Galeri - Wrapstation')
@section('page-title', 'Detail Galeri')

@section('content')

    <div class="mb-4">
        <h3>Detail Foto Galeri</h3>
        <p class="text-muted mb-0">
            Informasi foto hasil pengerjaan atau kegiatan Wrapstation.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="mb-4">
                <label class="form-label fw-bold">Foto Galeri</label>
                <div>
                    @if ($galeri->gambar && file_exists(public_path($galeri->gambar)))
                        <img src="{{ asset($galeri->gambar) }}" alt="{{ $galeri->judul }}" class="img-fluid rounded"
                            style="max-width: 450px; max-height: 300px; object-fit: cover;">
                    @else
                        <p class="text-muted">Foto tidak ditemukan.</p>
                    @endif
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Judul Foto</label>
                <p>{{ $galeri->judul }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <p>{{ $galeri->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Tanggal Ditambahkan</label>
                <p>{{ $galeri->created_at->format('d-m-Y H:i') }}</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn btn-warning">
                    Edit
                </a>

                <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>

@endsection
