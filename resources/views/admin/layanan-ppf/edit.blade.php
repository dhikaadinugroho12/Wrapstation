@extends('layouts.admin')

@section('title', 'Edit Layanan PPF - Wrapstation')
@section('page-title', 'Edit Layanan PPF')

@section('content')

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h4 class="mb-4">Form Edit Layanan PPF</h4>

            <form action="{{ route('admin.layanan-ppf.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control"
                        value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required>
                    @error('nama_layanan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <input type="text" name="jenis_kendaraan" class="form-control"
                        value="{{ old('jenis_kendaraan', $layanan->jenis_kendaraan) }}" required>
                    @error('jenis_kendaraan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Durasi Pengerjaan</label>
                    <input type="text" name="durasi" class="form-control" value="{{ old('durasi', $layanan->durasi) }}"
                        required>
                    @error('durasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga', $layanan->harga) }}"
                        min="0" required>
                    @error('harga')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Layanan</label>

                    @if ($layanan->gambar)
                        <div class="mb-2">
                            <img src="{{ asset($layanan->gambar) }}" width="150" height="100"
                                style="object-fit: cover;" class="rounded" alt="{{ $layanan->nama_layanan }}">
                        </div>
                    @endif

                    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Garansi</label>
                    <input type="text" name="garansi" class="form-control"
                        value="{{ old('garansi', $layanan->garansi) }}" required>
                    @error('garansi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="1" {{ old('status', $layanan->status) == '1' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="0" {{ old('status', $layanan->status) == '0' ? 'selected' : '' }}>
                            Tidak Tersedia
                        </option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.layanan-ppf.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

@endsection
