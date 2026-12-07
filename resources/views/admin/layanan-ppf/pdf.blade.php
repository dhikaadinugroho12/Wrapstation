<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan PPF</title>

    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px;
        }

        th {
            background-color: #eaeaea;
            text-align: center;
        }

        td {
            vertical-align: middle;
        }

        .center {
            text-align: center;
        }

        .harga {
            text-align: right;
        }

        .gambar {
            width: 75px;
            height: 55px;
            object-fit: contain;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA LAYANAN PPF WRAPSTATION</h2>

    <p>
        Laporan data layanan Paint Protection Film Wrapstation
    </p>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">Gambar</th>
                <th>Nama Layanan</th>
                <th>Jenis Kendaraan</th>
                <th>Durasi</th>
                <th>Harga</th>
                <th>Garansi</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($layanans as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td class="center">
                        @php
                            $pathGambar = $item->gambar ? public_path($item->gambar) : null;
                        @endphp

                        @if ($pathGambar && file_exists($pathGambar))
                            <img src="{{ $pathGambar }}" class="gambar">
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $item->nama_layanan }}</td>
                    <td>{{ $item->jenis_kendaraan }}</td>
                    <td class="center">{{ $item->durasi }}</td>

                    <td class="harga">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </td>

                    <td class="center">{{ $item->garansi }}</td>

                    <td class="center">
                        {{ $item->status ? 'Tersedia' : 'Tidak Tersedia' }}
                    </td>

                    <td class="center">
                        {{ $item->created_at ? $item->created_at->format('d-m-Y') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">
                        Belum ada data layanan PPF.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>
