<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Masuk Bulan {{ $month }}/{{ $year }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }
    </style>
</head>

<body>
    <h2>Laporan Barang Masuk Bulan {{ $month }}/{{ $year }}</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Id Barang</th>
                <th>Nama Barang</th>
                <th>Total Barang Masuk</th>
                <th>Total Harga Barang Masuk</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($groupedDetails as $idBarang => $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $idBarang }}</td>
                    <td>{{ $data['nama_barang'] }}</td>
                    <td>{{ number_format($data['total_jumlah'], 0, ',', '.') }} Kg</td>
                    <td>Rp {{ number_format($data['total_harga'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
