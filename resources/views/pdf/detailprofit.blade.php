<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        thead {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <h3>{{ $title }}</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Id Barang</th>
                <th>Nama Barang</th>
                <th>Total Barang Keluar</th>
                <th>Harga Jual</th>
                <th>Total Harga Jual</th>
                <th>Harga Beli</th>
                <th>Total Harga Beli</th>
                <th>Profit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detailProfits as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->barangMasuk->id_barang ?? '-' }}</td>
                    <td>{{ $item->nama_barang ?? '-' }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ number_format($item->harga_jual) }}</td>
                    <td>{{ number_format($item->harga_jual * $item->jumlah) }}</td>
                    <td>{{ number_format(optional($item->barangMasuk)->harga_beli) }}</td>
                    <td>{{ number_format(optional($item->barangMasuk)->harga_beli * $item->jumlah) }}</td>
                    <td>{{ number_format(($item->harga_jual - optional($item->barangMasuk)->harga_beli) * $item->jumlah) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Total Harga Beli:</strong> {{ number_format($totalHargaBeli) }}</p>
    <p><strong>Total Harga Jual:</strong> {{ number_format($totalHargaJual) }}</p>
    <p><strong>Total Profit:</strong> {{ number_format($totalProfit) }}</p>

</body>

</html>
