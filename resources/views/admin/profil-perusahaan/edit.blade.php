@extends('layouts.admin')

@section('title', 'Edit Profil Perusahaan')
@section('page-title', 'Edit Profil Perusahaan')

@section('content')

    <div class="mb-4">
        <h3>Edit Profil Perusahaan</h3>
        <p class="text-muted">
            Perbarui informasi dan identitas perusahaan Wrapstation.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.profil-perusahaan.update', $profil->id) }}" method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- IDENTITAS PERUSAHAAN --}}
                <h5 class="mb-3">Identitas Perusahaan</h5>

                <div class="mb-3">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan"
                        class="form-control @error('nama_perusahaan') is-invalid @enderror"
                        value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}">

                    @error('nama_perusahaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="tagline" class="form-control @error('tagline') is-invalid @enderror"
                        value="{{ old('tagline', $profil->tagline) }}">

                    @error('tagline')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Perusahaan</label>
                    <textarea name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $profil->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">

                {{-- VISI DAN MISI --}}
                <h5 class="mb-3">Visi dan Misi</h5>

                <div class="mb-3">
                    <label class="form-label">Visi Perusahaan</label>
                    <textarea name="visi" rows="3" class="form-control @error('visi') is-invalid @enderror"
                        placeholder="Masukkan visi perusahaan">{{ old('visi', $profil->visi) }}</textarea>

                    @error('visi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Misi Perusahaan</label>
                    <textarea name="misi" rows="5" class="form-control @error('misi') is-invalid @enderror"
                        placeholder="Masukkan misi perusahaan">{{ old('misi', $profil->misi) }}</textarea>

                    @error('misi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">

                {{-- INFORMASI PERUSAHAAN --}}
                <h5 class="mb-3">Informasi Perusahaan</h5>

                <div class="mb-3">
                    <label class="form-label">Bidang Usaha</label>
                    <textarea name="bidang_usaha" rows="3" class="form-control @error('bidang_usaha') is-invalid @enderror"
                        placeholder="Jelaskan bidang usaha perusahaan">{{ old('bidang_usaha', $profil->bidang_usaha) }}</textarea>

                    @error('bidang_usaha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keunggulan Perusahaan</label>
                    <textarea name="keunggulan" rows="4" class="form-control @error('keunggulan') is-invalid @enderror"
                        placeholder="Jelaskan keunggulan perusahaan">{{ old('keunggulan', $profil->keunggulan) }}</textarea>

                    @error('keunggulan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Komitmen Perusahaan</label>
                    <textarea name="komitmen" rows="4" class="form-control @error('komitmen') is-invalid @enderror"
                        placeholder="Jelaskan komitmen perusahaan">{{ old('komitmen', $profil->komitmen) }}</textarea>

                    @error('komitmen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">

                {{-- LOGO --}}
                <h5 class="mb-3">Logo Perusahaan</h5>

                <div class="mb-4">
                    <label class="form-label">Logo Perusahaan</label>

                    @if ($profil->logo && file_exists(public_path($profil->logo)))
                        <div class="mb-3">
                            <img src="{{ asset($profil->logo) }}" alt="Logo perusahaan" width="140"
                                style="max-height: 120px; object-fit: contain;">
                        </div>
                    @endif

                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti logo.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">

                {{-- INFORMASI KONTAK --}}
                <h5 class="mb-3">Informasi Kontak Perusahaan</h5>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $profil->alamat) }}</textarea>

                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror"
                            value="{{ old('telepon', $profil->telepon) }}">

                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $profil->email) }}">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Website</label>
                    <input type="text" name="website" class="form-control @error('website') is-invalid @enderror"
                        value="{{ old('website', $profil->website) }}">

                    @error('website')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- BUTTON --}}
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.profil-perusahaan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection
