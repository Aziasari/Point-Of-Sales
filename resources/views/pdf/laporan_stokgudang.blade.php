<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laporan Stok Gudang</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        body {
            font-family: sans-serif;
        }

        table,
        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }

        th {
            text-align: left;
        }
    </style>
</head>

<body>
    <h2 class="text-center">Laporan Stokgudang</h2>
    @isset($tanggalAwal)
        <p>Periode: {{ $tanggalAwal->format('d-m-Y') }} s/d {{ $tanggalAkhir->format('d-m-Y') }}</p>
    @endisset
    @isset($namaBulan)
        <p>Bulan: {{ $namaBulan }} {{ $tahun }}</p>
    @endisset
    @isset($tahun)
        @empty($namaBulan)
            <p>Tahun: {{ $tahun }}</p>
        @endempty
    @endisset

    @php
        $totalStock = $data->sum('stock');
    @endphp

    <table>
        <thead>
            <tr>
                <th scope="col">Tanggal </th>
                <th scope="col">ID Barang</th>
                <th scope="col">Nama</th>
                <th scope="col">Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $barang)
                <tr>
                    <td>{{ $barang->created_at->format('d-m-Y') }}</td>
                    <td>{{ $barang->id_barang }}</td>
                    <td>{{ $barang->nama }}</td>
                    <td>{{ $barang->stock }} kg</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th style="text-align: center" colspan="3" scope="row">Total Stok</th>
                <th scope="col">{{ $totalStock }} kg</th>
            </tr>
        </tfoot>
    </table>

</body>

</html>
