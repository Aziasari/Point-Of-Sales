<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Masuk</title>
    <style>
        body {
            font-family: "Arial", sans-serif;
            font-size: 12px;
            margin: 30px;
            color: #000;
        }

        h2 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        p {
            font-size: 12px;
            margin: 2px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f3f3f3;
            text-align: center;
        }

        tfoot td {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        table.footer {
            width: 100%;
            border: none !important;
            margin-top: 30px;
            background-color: #fff;
        }

        table.footer td {
            border: none !important;
            text-align: right;
            /* 🔹 Posisi ke kanan */
            padding-right: 60px;
            /* 🔹 Jarak dari tepi kanan */
            height: 50px;
            vertical-align: bottom;
            background-color: #fff;
        }

        table.footer .tanggal {
            padding-bottom: 40px;
            /* 🔹 Jarak antara tanggal dan tanda tangan */
        }
    </style>
</head>

<body>
    <h2>Laporan Barang Masuk</h2>

    <br><br>

    @isset($tanggalAwal)
        <p>Periode: <strong> {{ $tanggalAwal->format('d M Y') }} - {{ $tanggalAkhir->format('d M Y') }}</strong></p>
        </p>
    @endisset
    @isset($namaBulan)
        <p>Bulan: <strong>{{ $namaBulan }} {{ $tahun }}</strong></p>
    @endisset
    @isset($tahun)
        <p>Tahun: <strong>{{ $tahun }}</strong></p>
    @endisset

    @php
        $grandTotal = 0;
        $totalKarung = 0;
        $totalJumlah = 0;
    @endphp

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Masuk</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Harga Beli</th>
                <th>Karung</th>
                <th>Jumlah/Kg</th>
                <th>Total Harga Beli</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $i => $item)
                @php
                    $totalHarga = $item->harga_beli * $item->jumlah;
                    $grandTotal += $totalHarga;
                    $totalKarung += $item->berat;
                    $totalJumlah += $item->jumlah;
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                    <td>{{ $item->stockbarang->code_barang ?? '-' }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ $item->berat }}</td>
                    <td>{{ number_format($item->jumlah, 0, ',', '.') }} Kg</td>
                    <td>Rp {{ number_format($totalHarga, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align: center;">Total Keseluruhan</td>
                <td>{{ number_format($totalKarung, 0, ',', '.') }}</td>
                <td>{{ number_format($totalJumlah, 0, ',', '.') }} Kg</td>
                <td>Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="footer">
        <tr>
            <td class="tanggal">
                ..............., {{ \Carbon\Carbon::now()->format('d F Y') }}
            </td>
        </tr>
        <tr>
            <td class="tanda-tangan">
                (.............................)
            </td>
        </tr>
    </table>
</body>

</html>
