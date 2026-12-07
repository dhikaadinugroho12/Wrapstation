@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('page-title', 'Profil Perusahaan')

@section('content')

    <div class="mb-4">
        <h3>Kelola Profil Perusahaan</h3>
        <p class="text-muted mb-0">
            Kelola informasi dan identitas perusahaan Wrapstation.
        </p>
    </div>

    {{-- Tombol tambah di luar card --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.profil-perusahaan.create') }}" class="btn btn-primary">
            + Tambah Profil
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
            <form action="{{ route('admin.profil-perusahaan.index') }}" method="GET" class="row g-2 mb-3">

                <div class="col-md-2">
                    <select name="per_page" class="form-select" onchange="this.form.submit()">
                        <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5 Data</option>
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 Data</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 Data</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 Data</option>
                    </select>
                </div>

                <div class="col-md-4 ms-auto">
                    <input type="text" name="search" class="form-control" placeholder="Cari profil perusahaan..."
                        value="{{ $search }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">
                        Cari
                    </button>
                </div>

                @if ($search)
                    <div class="col-md-2">
                        <a href="{{ route('admin.profil-perusahaan.index', ['per_page' => $perPage]) }}"
                            class="btn btn-outline-secondary w-100">
                            Reset
                        </a>
                    </div>
                @endif

            </form>

            {{-- Tabel Profil Perusahaan --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="12%">Logo</th>
                            <th>Nama Perusahaan</th>
                            <th>Tagline</th>
                            <th>Email</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($profil as $index => $item)
                            <tr>
                                <td class="text-center">
                                    {{ $profil->firstItem() + $index }}
                                </td>

                                <td class="text-center">
                                    @if ($item->logo && file_exists(public_path($item->logo)))
                                        <img src="{{ asset($item->logo) }}" alt="Logo {{ $item->nama_perusahaan }}"
                                            width="65" height="50" style="object-fit: contain;">
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>

                                <td>{{ $item->nama_perusahaan }}</td>
                                <td>{{ $item->tagline ?? '-' }}</td>
                                <td>{{ $item->email ?? '-' }}</td>

                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('admin.profil-perusahaan.show', $item->id) }}"
                                            class="btn btn-info btn-sm text-white">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.profil-perusahaan.edit', $item->id) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.profil-perusahaan.destroy', $item->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus profil ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    @if ($search)
                                        Profil perusahaan tidak ditemukan.
                                    @else
                                        Belum ada data profil perusahaan.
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
                        Showing {{ $profil->firstItem() ?? 0 }}
                        to {{ $profil->lastItem() ?? 0 }}
                        of {{ $profil->total() }} entries
                    </p>
                </div>

                <div class="col-md-6">
                    <div class="d-flex justify-content-md-end">
                        {{ $profil->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
