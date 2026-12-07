<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Artikel Wrapstation</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #e9ecef;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .gambar {
            width: 90px;
            height: 60px;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA ARTIKEL WRAPSTATION</h2>
    <p class="subtitle">Laporan Pengelolaan Artikel Website Wrapstation</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Gambar</th>
                <th width="30%">Judul Artikel</th>
                <th width="20%">Kategori</th>
                <th width="12%">Status</th>
                <th width="18%">Tanggal Dibuat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($artikels as $index => $artikel)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td class="center">
                        @php
                            $pathGambar = $artikel->gambar
                                ? public_path('images/artikel/' . basename($artikel->gambar))
                                : null;
                        @endphp

                        @if ($pathGambar && file_exists($pathGambar))
                            <img src="{{ $pathGambar }}" class="gambar">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $artikel->judul }}</td>
                    <td>{{ $artikel->kategori }}</td>
                    <td class="center">{{ $artikel->status }}</td>
                    <td class="center">{{ $artikel->created_at->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data artikel.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>
