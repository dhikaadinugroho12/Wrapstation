@extends('layouts.admin')

@section('title', 'Edit Foto Galeri - Wrapstation')
@section('page-title', 'Edit Foto Galeri')

@section('content')

    <div class="mb-4">
        <h3>Edit Foto Galeri</h3>
        <p class="text-muted mb-0">
            Perbarui informasi foto galeri Wrapstation.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Foto</label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul', $galeri->judul) }}">

                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label>
                    <div>
                        @if ($galeri->gambar && file_exists(public_path($galeri->gambar)))
                            <img src="{{ asset($galeri->gambar) }}" alt="{{ $galeri->judul }}" width="180"
                                class="rounded mb-2">
                        @else
                            <p class="text-muted">Foto tidak ditemukan.</p>
                        @endif
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Ganti Foto (Opsional)</label>
                    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection
