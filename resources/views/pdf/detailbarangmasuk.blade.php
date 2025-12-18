<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bukti Barang Masuk</title>
    <style>
        body {
            font-family: "Arial", sans-serif;
            font-size: 12px;
            margin: 20px;
            background-color: #fff;
            /* pastikan body juga putih */
        }

        .container {
            width: 100%;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: #fff;
            /* background tabel putih polos */
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 6px;
            background-color: #fff;
            /* header & cell putih */
        }

        tfoot th {
            font-weight: bold;
        }

        .footer {
            width: 100%;
            margin-top: 20px;
            font-size: 11px;
        }

        .footer td {
            text-align: center;
            height: 50px;
            vertical-align: bottom;
        }

        /* Hilangkan border untuk tabel footer */
        table.footer,
        table.footer th,
        table.footer td {
            border: none !important;
            text-align: center;
            height: 50px;
            vertical-align: bottom;
            background-color: #fff;
            /* footer putih */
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
    <div class="container">
        <div class="header">
            <h1>Bukti Barang Masuk</h1>
        </div>

        <div class="info-pengiriman">
            <div>
                Pengirim: <strong>{{ $barangmasuk->supplier ?? '-' }}</strong>
            </div>
            <div>
                Penerima: <strong>PT Palokoto Agro Industri</strong>
            </div>

            <div>
                Barang dimasuk pada tanggal : <strong>
                    {{ \Carbon\Carbon::parse($barangmasuk->created_at)->setTimezone('Asia/Jakarta')->translatedFormat('d F Y') }}</strong>
            </div>

        </div>

        <table>
            <thead>
                <tr>
                    <th>Jam</th>
                    <th>Id Masuk</th>
                    <th>Code Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Satuan Beli</th>
                    <th>Karung</th>
                    <th>Jumlah/Kg</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($details as $detail)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($detail->created_at)->setTimezone('Asia/Jakarta')->format('H:i') }}
                        </td>
                        <td>{{ $detail->id }}</td>
                        <td>{{ $detail->stockbarang->code_barang ?? '-' }}</td>
                        <td>{{ $detail->stockbarang->nama ?? '-' }}</td>
                        <td>Rp{{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                        <td>{{ $detail->berat ?? '-' }}</td>
                        <td>{{ number_format($detail->jumlah, 0, ',', '.') }} Kg</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" style="text-align: center;">Total:</th>
                    <th>Rp{{ number_format($totalharga, 0, ',', '.') }}</th>
                    <th>{{ number_format($totalBerat, 0, ',', '.') }}</th>
                    <th>{{ number_format($totalbarangmasuk, 0, ',', '.') }} Kg</th>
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

        {{-- 
        <table class="footer">
            <tr>
                <td>Penerima</td>
                <td>Sopir</td>
            </tr>
            <tr>
                <td>{{ $barangkeluar->pengirim ?? 'PT PALO KOTO AGRO INDUSTRI' }}</td>
                <td>{{ $barangmasuk->pengirim ?? '-' }}</td>
            </tr>
        </table> 
        --}}
    </div>
</body>

</html>
