<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Profit</title>
    <style>
        body {
            font-family: "Arial", sans-serif;
            font-size: 12px;
            margin: 30px;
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
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
        }

        th {
            background-color: #f3f3f3;
            text-align: center;
        }

        .total-row td {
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
    <h2>Laporan Profit</h2>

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


    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Total Beli</th>
                <th>Total Jual</th>
                <th>Customer</th>
                <th>Profit Bersih</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total_beli = 0;
                $total_jual = 0;
                $total_profit_bersih = 0;
            @endphp

            @foreach ($data as $d)
                @php
                    $jumlah = $d->jumlah ?? 0;
                    $total_harga_beli = ($d->harga_beli ?? 0) * $jumlah;
                    $total_harga_jual = ($d->harga_jual ?? 0) * $jumlah;
                    $biaya_perjalanan = $d->barangkeluar->customer->biaya_perjalanan ?? 0;
                    $profit_bersih = $total_harga_jual - $total_harga_beli - $biaya_perjalanan;
                    $total_beli += $total_harga_beli;
                    $total_jual += $total_harga_jual;
                    $total_profit_bersih += $profit_bersih;
                @endphp
                <tr>
                    <td>{{ $d->created_at->format('d-m-Y') }}</td>
                    <td>{{ $d->stockbarang->code_barang ?? '-' }}</td>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $jumlah }}</td>
                    <td>Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($d->harga_jual, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($total_harga_beli, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($total_harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $d->barangkeluar->customer->nama_perusahaan ?? '-' }}</td>
                    <td>Rp {{ number_format($profit_bersih, 0, ',', '.') }}</td>
                </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="6" style="text-align:center;">TOTAL</td>
                <td>Rp {{ number_format($total_beli, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($total_jual, 0, ',', '.') }}</td>
                <td></td>
                <td>Rp {{ number_format($total_profit_bersih, 0, ',', '.') }}</td>
            </tr>
        </tbody>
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
