@extends('layouts.admin')

@section('title', 'Tambah Artikel - Wrapstation')
@section('page-title', 'Tambah Artikel')

@section('content')

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h4 class="mb-4">Form Tambah Artikel</h4>

            <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Artikel</label>

                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul') }}" required>

                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror"
                        value="{{ old('kategori') }}" required>

                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Artikel</label>

                    <textarea name="isi" rows="8" class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi') }}</textarea>

                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Artikel</label>

                    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Artikel</label>

                    <select name="status" class="form-select" required>
                        <option value="Draft" {{ old('status', 'Draft') == 'Draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="Publikasi" {{ old('status') == 'Publikasi' ? 'selected' : '' }}>
                            Publikasi
                        </option>
                    </select>

                    @error('status')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-success">
                        Simpan Artikel
                    </button>

                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

@endsection
