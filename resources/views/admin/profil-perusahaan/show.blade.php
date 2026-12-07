@extends('layouts.admin')

@section('title', 'Detail Profil Perusahaan')
@section('page-title', 'Detail Profil Perusahaan')

@section('content')

    <div class="mb-4">
        <h3>Detail Profil Perusahaan</h3>
        <p class="text-muted">Informasi lengkap mengenai perusahaan Wrapstation.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row">

                <div class="col-md-4 text-center mb-4">
                    @if ($profil->logo && file_exists(public_path($profil->logo)))
                        <img src="{{ asset($profil->logo) }}" alt="Logo {{ $profil->nama_perusahaan }}"
                            class="img-fluid rounded mb-3" style="max-width: 200px; max-height: 200px; object-fit: contain;">
                    @else
                        <div class="bg-light rounded p-5 mb-3">
                            <span class="text-muted">Logo belum tersedia</span>
                        </div>
                    @endif
                </div>

                <div class="col-md-8">

                    <h5 class="mb-3">Identitas Perusahaan</h5>

                    <table class="table table-borderless">

                        <tr>
                            <th width="180">Nama Perusahaan</th>
                            <td>: {{ $profil->nama_perusahaan }}</td>
                        </tr>

                        <tr>
                            <th>Tagline</th>
                            <td>: {{ $profil->tagline ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Deskripsi</th>
                            <td>: {!! nl2br(e($profil->deskripsi ?? '-')) !!}</td>
                        </tr>

                    </table>

                    <hr>

                    <h5 class="mb-3">Visi dan Misi</h5>

                    <table class="table table-borderless">

                        <tr>
                            <th width="180">Visi</th>
                            <td>: {!! nl2br(e($profil->visi ?? '-')) !!}</td>
                        </tr>

                        <tr>
                            <th>Misi</th>
                            <td>: {!! nl2br(e($profil->misi ?? '-')) !!}</td>
                        </tr>

                    </table>

                    <hr>

                    <h5 class="mb-3">Informasi Perusahaan</h5>

                    <table class="table table-borderless">

                        <tr>
                            <th width="180">Bidang Usaha</th>
                            <td>: {!! nl2br(e($profil->bidang_usaha ?? '-')) !!}</td>
                        </tr>

                        <tr>
                            <th>Keunggulan</th>
                            <td>: {!! nl2br(e($profil->keunggulan ?? '-')) !!}</td>
                        </tr>

                        <tr>
                            <th>Komitmen</th>
                            <td>: {!! nl2br(e($profil->komitmen ?? '-')) !!}</td>
                        </tr>

                    </table>

                    <hr>

                    <h5 class="mb-3">Informasi Kontak Perusahaan</h5>

                    <table class="table table-borderless">

                        <tr>
                            <th width="180">Alamat</th>
                            <td>: {{ $profil->alamat ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Telepon</th>
                            <td>: {{ $profil->telepon ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>: {{ $profil->email ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Website</th>
                            <td>:
                                @if ($profil->website)
                                    <a href="{{ $profil->website }}" target="_blank">
                                        {{ $profil->website }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>

                    </table>

                    <hr>

                    <h5 class="mb-3">Informasi Data</h5>

                    <table class="table table-borderless">

                        <tr>
                            <th width="180">Dibuat</th>
                            <td>: {{ $profil->created_at->format('d-m-Y H:i') }}</td>
                        </tr>

                        <tr>
                            <th>Terakhir Diperbarui</th>
                            <td>: {{ $profil->updated_at->format('d-m-Y H:i') }}</td>
                        </tr>

                    </table>

                </div>

            </div>

            <hr>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.profil-perusahaan.edit', $profil->id) }}" class="btn btn-warning">
                    Edit Profil
                </a>

                <a href="{{ route('admin.profil-perusahaan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>

@endsection
