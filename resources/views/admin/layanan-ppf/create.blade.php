@extends('layouts.admin')

@section('title', 'Tambah Layanan PPF - Wrapstation')
@section('page-title', 'Tambah Layanan PPF')

@section('content')

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h4 class="mb-4">Form Tambah Layanan PPF</h4>

            <form action="{{ route('admin.layanan-ppf.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control @error('nama_layanan') is-invalid @enderror"
                        value="{{ old('nama_layanan') }}" required>

                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <input type="text" name="jenis_kendaraan"
                        class="form-control @error('jenis_kendaraan') is-invalid @enderror"
                        value="{{ old('jenis_kendaraan') }}" required>

                    @error('jenis_kendaraan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" required>{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Durasi Pengerjaan</label>
                    <input type="text" name="durasi" class="form-control @error('durasi') is-invalid @enderror"
                        value="{{ old('durasi') }}" placeholder="Contoh: 1 Day" required>

                    @error('durasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
                        value="{{ old('harga') }}" min="0" required>

                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Layanan</label>
                    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Garansi</label>
                    <input type="text" name="garansi" class="form-control @error('garansi') is-invalid @enderror"
                        value="{{ old('garansi') }}" placeholder="Contoh: 5 Years" required>

                    @error('garansi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>

                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                            Tersedia
                        </option>

                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                            Tidak Tersedia
                        </option>

                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Layanan
                </button>

                <a href="{{ route('admin.layanan-ppf.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

@endsection
