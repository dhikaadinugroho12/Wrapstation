@extends('layouts.admin')

@section('title', 'Data Galeri - Wrapstation')
@section('page-title', 'Data Galeri')

@section('content')

    <div class="mb-4">
        <h3>Kelola Galeri</h3>
        <p class="text-muted mb-0">
            Kelola foto hasil pengerjaan dan kegiatan Wrapstation.
        </p>
    </div>

    {{-- Tombol tambah di luar card --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
            + Tambah Foto
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- Pencarian dan jumlah data --}}
            <form action="{{ route('admin.galeri.index') }}" method="GET" class="row g-2 mb-3">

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
                        placeholder="Cari judul atau deskripsi galeri..." value="{{ $search }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">
                        Cari
                    </button>
                </div>

                @if ($search)
                    <div class="col-md-2">
                        <a href="{{ route('admin.galeri.index', ['per_page' => $perPage]) }}"
                            class="btn btn-outline-secondary w-100">
                            Reset
                        </a>
                    </div>
                @endif

            </form>

            {{-- Tabel Galeri --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="12%">Foto</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($galeri as $index => $item)
                            <tr>
                                <td class="text-center">
                                    {{ $galeri->firstItem() + $index }}
                                </td>

                                <td class="text-center">
                                    @if ($item->gambar && file_exists(public_path($item->gambar)))
                                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" width="80"
                                            height="55" style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>

                                <td>{{ $item->judul }}</td>

                                <td>{{ Str::limit($item->deskripsi, 70) }}</td>

                                <td class="text-center">
                                    <a href="{{ route('admin.galeri.show', $item->id) }}"
                                        class="btn btn-info btn-sm text-white">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.galeri.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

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
                                <td colspan="5" class="text-center py-4 text-muted">
                                    @if ($search)
                                        Foto galeri tidak ditemukan.
                                    @else
                                        Belum ada foto galeri.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Informasi dan pagination --}}
            <div class="row align-items-center mt-3">
                <div class="col-md-6 mb-2">
                    <p class="text-muted mb-0">
                        Showing {{ $galeri->firstItem() ?? 0 }}
                        to {{ $galeri->lastItem() ?? 0 }}
                        of {{ $galeri->total() }} entries
                    </p>
                </div>

                <div class="col-md-6">
                    <div class="d-flex justify-content-md-end">
                        {{ $galeri->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
