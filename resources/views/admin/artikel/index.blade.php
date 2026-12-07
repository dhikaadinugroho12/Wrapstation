@extends('layouts.admin')

@section('title', 'Data Artikel')
@section('page-title', 'Data Artikel')

@section('content')

    <div class="mb-4">
        <h3>Kelola Artikel</h3>
        <p class="text-muted">Kelola informasi dan artikel website Wrapstation.</p>
    </div>

    {{-- Tombol Export PDF dan Tambah Artikel --}}
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="{{ route('admin.artikel.pdf') }}" class="btn btn-danger">
            Export PDF
        </a>

        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">
            + Tambah Artikel
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            Terdapat kesalahan saat memproses data artikel.
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            {{-- Pilihan jumlah data dan pencarian --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

                {{-- Pilihan jumlah data --}}
                <form action="{{ route('admin.artikel.index') }}" method="GET">
                    <input type="hidden" name="search" value="{{ $search }}">

                    <select name="per_page" class="form-select" style="width: 150px;" onchange="this.form.submit()">

                        <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5 Data</option>
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 Data</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 Data</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 Data</option>

                    </select>
                </form>

                {{-- Kolom pencarian --}}
                <form action="{{ route('admin.artikel.index') }}" method="GET" class="d-flex gap-2">

                    <input type="hidden" name="per_page" value="{{ $perPage }}">

                    <input type="text" name="search" class="form-control" style="width: 350px;"
                        placeholder="Cari judul atau kategori..." value="{{ $search }}">

                    <button type="submit" class="btn btn-secondary">
                        Cari
                    </button>

                    @if ($search)
                        <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif

                </form>

            </div>

            {{-- Tabel Artikel --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul Artikel</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($artikels as $index => $artikel)
                            <tr>
                                <td>
                                    {{ $artikels->firstItem() + $index }}
                                </td>

                                <td>
                                    @if ($artikel->gambar)
                                        <img src="{{ asset('images/artikel/' . $artikel->gambar) }}"
                                            alt="{{ $artikel->judul }}" width="75" height="55"
                                            style="object-fit: cover; border-radius: 4px;">
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </td>

                                <td>{{ $artikel->judul }}</td>

                                <td>{{ $artikel->kategori }}</td>

                                <td>
                                    <span
                                        class="badge {{ $artikel->status == 'Publikasi' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $artikel->status }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('admin.artikel.show', $artikel->id) }}"
                                        class="btn btn-info btn-sm text-white">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.artikel.edit', $artikel->id) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.artikel.destroy', $artikel->id) }}" method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus artikel ini?')">
                                            Hapus
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    @if ($search)
                                        Artikel tidak ditemukan.
                                    @else
                                        Belum ada artikel.
                                    @endif
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Informasi jumlah data dan pagination --}}
            <div class="row align-items-center mt-3">

                <div class="col-md-6 mb-2">
                    <p class="text-muted mb-0">
                        Showing
                        {{ $artikels->firstItem() ?? 0 }}
                        to
                        {{ $artikels->lastItem() ?? 0 }}
                        of
                        {{ $artikels->total() }}
                        entries
                    </p>
                </div>

                <div class="col-md-6">
                    <div class="d-flex justify-content-md-end">
                        {{ $artikels->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
