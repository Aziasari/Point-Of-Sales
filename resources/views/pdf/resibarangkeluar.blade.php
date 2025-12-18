<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Surat Jalan</title>
    <style>
        @page {
            size: 24cm 14cm landscape;
            /* Custom kertas surat jalan */
            margin: 10px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header img {
            width: 70px;
        }

        .judul {
            font-weight: bold;
            font-size: 14px;
            margin-top: 5px;
        }

        .info {
            width: 100%;
            margin-bottom: 10px;
        }

        .info td {
            font-size: 11px;
            padding: 3px 5px;
            vertical-align: top;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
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

        .barcode {
            text-align: right;
            margin-top: 10px;
        }

        /* Hilangkan border untuk tabel info */
        .info td {
            border: none !important;
            text-align: left;
            padding: 3px 5px;
        }

        /* Hilangkan border untuk tabel footer */
        .footer td {
            border: none !important;
            text-align: center;
            height: 50px;
            vertical-align: bottom;
        }

        .judul {
            font-weight: bold;
            font-size: 14px;
            margin-top: 5px;
            letter-spacing: 6px;
            /* atur jarak huruf */
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="judul">SURAT JALAN </div>
    </div>

    <br><br><br>

    <table class="info">
        <tr>
            <td style="width: 50%;">
                Pengirim : <strong>PT Palokoto Agro Industri</strong>
            </td>
            <td style="width: 50%;">
                Tanggal Kirim : <strong>{{ \Carbon\Carbon::now()->format('d-m-Y') }} <br></strong>
                Kepada : <strong>{{ $barangkeluar->customer->nama_perusahaan ?? '-' }}</strong> <br>
                Alamat : <strong>{{ $barangkeluar->customer->alamat ?? '-' }}</strong>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Berat/Kg</th>
                <th>Harga Jual/Kg</th>
                {{-- <th>Total</th> --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($details as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->jumlah }} Kg</td>
                    {{-- <td>{{ number_format($item->berat ?? 0, 0, ',', '.') }}</td> --}}
                    <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    {{-- <td>Rp {{ number_format($item->jumlah * $item->harga_jual, 0, ',', '.') }}</td> --}}
                </tr>
            @endforeach
        </tbody>
    </table>
    {{-- 
    <table class="info" style="margin-top: 10px;">
        <tr>
            <td><strong>Total Berat:</strong> {{ number_format($totalberat ?? 0, 0, ',', '.') }} Kg</td>
            <td><strong>Total Harga:</strong> Rp {{ number_format($totalharga ?? 0, 0, ',', '.') }}</td>
        </tr>
    </table> --}}

    <table class="footer">
        <tr>
            <td>Penerima</td>
            <td>Sopir</td>
            <td>Hormat Kami</td>
        </tr>
        <tr>
            <td>(..................)</td>
            <td>{{ $barangkeluar->pengirim ?? 'PT PALO KOTO AGRO INDUSTRI' }}</td>
            <td>(..................)</td>
        </tr>
    </table>


</body>

</html>
