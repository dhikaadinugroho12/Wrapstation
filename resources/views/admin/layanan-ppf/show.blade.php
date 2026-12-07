@extends('layouts.admin')

@section('title', 'Detail Layanan PPF - Wrapstation')
@section('page-title', 'Detail Layanan PPF')

@section('content')

    <div class="mb-4">
        <h3>Detail Layanan PPF</h3>
        <p class="text-muted mb-0">
            Informasi lengkap layanan Paint Protection Film Wrapstation.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="row g-4">

                <!-- Gambar Layanan -->
                <div class="col-md-5">
                    <h5 class="fw-bold mb-3">Gambar Layanan</h5>

                    @if ($layanan->gambar)
                        <img src="{{ asset($layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}"
                            class="img-fluid rounded shadow-sm" style="width: 100%; max-height: 350px; object-fit: cover;">
                    @else
                        <div class="bg-light rounded d-flex justify-content-center align-items-center"
                            style="height: 250px;">
                            <span class="text-muted">Tidak ada gambar</span>
                        </div>
                    @endif
                </div>

                <!-- Informasi Layanan -->
                <div class="col-md-7">

                    <h4 class="fw-bold mb-4">
                        {{ $layanan->nama_layanan }}
                    </h4>

                    <table class="table table-bordered align-middle">

                        <tr>
                            <th width="35%">Nama Layanan</th>
                            <td>{{ $layanan->nama_layanan }}</td>
                        </tr>

                        <tr>
                            <th>Jenis Kendaraan</th>
                            <td>{{ $layanan->jenis_kendaraan }}</td>
                        </tr>

                        <tr>
                            <th>Harga</th>
                            <td>
                                Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Durasi Pengerjaan</th>
                            <td>{{ $layanan->durasi }}</td>
                        </tr>

                        <tr>
                            <th>Garansi</th>
                            <td>{{ $layanan->garansi }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($layanan->status)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Tersedia</span>
                                @endif
                            </td>
                        </tr>

                    </table>

                </div>

            </div>

            <hr class="my-4">

            <!-- Deskripsi -->
            <div class="mb-4">
                <h5 class="fw-bold">Deskripsi Layanan</h5>

                <p class="text-muted" style="line-height: 1.8;">
                    {{ $layanan->deskripsi }}
                </p>
            </div>

            <!-- Tombol Aksi -->
            <div class="d-flex justify-content-between">

                <a href="{{ route('admin.layanan-ppf.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <a href="{{ route('admin.layanan-ppf.edit', $layanan->id) }}" class="btn btn-warning">
                    Edit Layanan
                </a>

            </div>

        </div>
    </div>

@endsection
