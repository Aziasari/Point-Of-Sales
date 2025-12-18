<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Bukti Barang Masuk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            padding: 10px;
        }

        .header {
            text-align: center;
        }

        .info,
        .detail,
        .footer {
            margin-top: 10px;
        }

        .bold {
            font-weight: bold;
        }

        .barcode {
            text-align: center;
            margin-top: 15px;
        }

        table {
            width: 100%;
            font-size: 9px;
            border-collapse: collapse;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .tabel-detail,
        .tabel-detail td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
    </style>
</head>

<body>


    <div class="header">
        {{-- <img src="{{ public_path('logo-jnt.png') }}" width="80" alt="Logo PT PALO KOTO AGRO INDUSTRI"><br> --}}
        <strong>PT PALO KOTO AGRO INDUSTRI</strong> <br>
        <small>Resi Barang Masuk</small><br>
    </div>

    <p><strong>No Resi:</strong> {{ $noResi ?? '-' }}</p>

    <P><strong>Tanggal:</strong> {{ \Carbon\Carbon::now()->format('d-m-Y') }}</P>

    <div class="info">
        <strong>Supplier:</strong> {{ $barangmasuk->supplier ?? '-' }} <br>
    </div>

    <div class="info">
        <strong>Diterima Oleh:</strong> {{ $user->name ?? 'User' }} <br>
    </div>

    <div class="detail">
        <table border="1">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($details as $item)
                    <tr>
                        <td>{{ $item->nama_barang ?? '-' }}</td>
                        <td>{{ $item->jumlah ?? '0' }}</td>
                        <td>Rp {{ number_format($item->harga_beli ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- <table class="tabel-detail">
        <tr>
            <th scope="row">Berat</th>
            <td>{{ number_format($totalBerat ?? 0, 0, ',', '.') }} Kg</td>
        </tr>
        <tr>
            <th scope="row">Total Harga</th>
            <td>Rp {{ number_format($totalharga ?? 0, 0, ',', '.') }}</td>
        </tr>
    </table> --}}

    </div>

    {{-- <div class="barcode">
        <strong>{{ 'TT-' . ($barangmasuk->id_masuk ?? '000') }}</strong><br>
        <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG((string) $barangmasuk->id_masuk, 'C128') }}"
            alt="barcode" height="30" />
        <div style="font-size: 10px;">{{ $barangmasuk->id_masuk ?? '000' }}</div>
    </div> --}}

    <div class="footer line">
        {{-- <small>Dicetak oleh {{ $user->name ?? 'Admin' }} pada {{ now()->format('d-m-Y H:i') }}</small> --}}
    </div>

</body>

</html>
