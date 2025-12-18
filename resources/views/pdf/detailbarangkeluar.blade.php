<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 20px;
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
            font-size: 16px;
            margin-top: 5px;
            letter-spacing: 2px;
        }

        /* Tabel info tanpa border dan teks rata kiri */
        .info {
            width: 100%;
            margin-bottom: 10px;
            border: none;
        }

        .info td {
            font-size: 11px;
            padding: 3px 5px;
            vertical-align: top;
            text-align: left;
            border: none;
        }

        /* Tabel utama dengan border */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .totals td {
            border: none;
            text-align: right;
            padding: 6px;
        }

        /* Footer tanpa border */
        .footer {
            width: 100%;
            margin-top: 30px;
            font-size: 11px;
            text-align: center;
            border: none;
        }

        .footer td {
            height: 50px;
            border: none;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="judul">INVOICE</div>
    </div>

    <br><br><br>

    <table class="info">
        <tr>
            <td style="width: 50%;">
                Penjual : <strong>PT Palokoto Agro Industri <br></strong>
                Alamat : <strong>Jl. Contoh Alamat No.123, Kota</strong>
            </td>
            <td style="width: 50%;">
                Invoice No : <strong>INV-{{ $barangkeluar->id_keluar ?? '0001' }} <br></strong>
                Tanggal :<strong>{{ \Carbon\Carbon::now()->format('d-m-Y') }} <br></strong>
                Pembeli :<strong>{{ $barangkeluar->customer->nama_perusahaan ?? '-' }} <br></strong>
                Alamat :<strong>{{ $barangkeluar->customer->alamat ?? '-' }}</strong>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Code Barang</th>
                <th>Nama Barang</th>
                <th>Jumnlah / Kg</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($details as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->stockbarang->code_barang ?? '-' }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->jumlah }} Kg</td>
                    <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->jumlah * $item->harga_jual, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td><strong>Total Berat:</strong> {{ number_format($totalberat ?? 0, 0, ',', '.') }} Kg</td>
        </tr>
        <tr>
            <td><strong>Total Harga:</strong> Rp {{ number_format($totalharga ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>(PPN 11%):</strong> Rp {{ number_format(($totalharga ?? 0) * 0.11, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Total Keseluruhan:</strong> Rp {{ number_format(($totalharga ?? 0) * 1.11, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="footer">
        <tr>
            <td>Hormat Kami,</td>
            <td>Penerima,</td>
        </tr>
        <tr>
            <td>(PT Palokoto Agro Industri)</td>
            <td>(..................)</td>
        </tr>
    </table>

</body>

</html>
