@extends('layouts.admin')

@section('title', 'Data Layanan PPF - Wrapstation')
@section('page-title', 'Data Layanan PPF')

@section('content')

    <div class="mb-4">
        <h3>Kelola Layanan PPF</h3>
        <p class="text-muted mb-0">
            Kelola informasi layanan Paint Protection Film Wrapstation.
        </p>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="{{ route('admin.layanan-ppf.pdf') }}" class="btn btn-danger">
            Export PDF
        </a>

        <a href="{{ route('admin.layanan-ppf.create') }}" class="btn btn-primary">
            + Tambah Layanan
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.layanan-ppf.index') }}" method="GET" class="row g-2 mb-3">

                <div class="col-md-2">
                    <select name="per_page" class="form-select" onchange="this.form.submit()">
                        <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5 Data</option>
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 Data</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 Data</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 Data</option>
                    </select>
                </div>

                <div class="col-md-4 ms-auto">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama layanan atau kendaraan..." value="{{ $search }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">
                        Cari
                    </button>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="12%">Gambar</th>
                            <th>Nama Layanan</th>
                            <th>Jenis Kendaraan</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($layanan as $index => $item)
                            <tr>
                                <td class="text-center">
                                    {{ $layanan->firstItem() + $index }}
                                </td>

                                <td class="text-center">
                                    @if ($item->gambar)
                                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama_layanan }}"
                                            width="80" height="55" style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </td>

                                <td>{{ $item->nama_layanan }}</td>

                                <td>{{ $item->jenis_kendaraan }}</td>

                                <td>
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    @if ($item->status)
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Tersedia</span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.layanan-ppf.show', $item->id) }}"
                                        class="btn btn-info btn-sm text-white">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.layanan-ppf.edit', $item->id) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.layanan-ppf.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Belum ada data layanan PPF.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $layanan->links() }}
            </div>

        </div>
    </div>

@endsection
