<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Stok Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            padding: 20px;
            background-color: #ebebeb;
            color: rgb(0, 0, 0);
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th,
        table td {
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #ffffff;
            color: rgb(0, 0, 0);
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .img-thumbnail {
            border-radius: 4px;
        }

        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }

            .header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Laporan Stok Barang</h1>
            <p>Tanggal {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        </div>
        <div class="card-body">
            <table id="datatablesSimple" border="1">
                <thead>
                    <tr>
                        <th>No</th>
                        {{-- <th>Tanggal</th> --}}
                        <th>Code Barang</th>
                        <th>Nama Barang</th>
                        <th>Stock</th>
                        {{-- <th>Keterangan</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @php $nomor = 1; @endphp
                    @foreach ($stockbrgs as $stockbrg)
                        <tr>
                            <td>{{ $nomor++ }}</td>
                            {{-- <td>{{ $stockbrg->created_at->format('d F Y') }}</td> --}}
                            <td>
                            <td>{{ $stockbrg->code_barang }} Kg</td>
                            <a href="{{ route('stockbarang.keterangan', $stockbrg->id_barang) }}"
                                style="text-decoration: none; color: #333;">
                                {{ $stockbrg->nama }}
                            </a>
                            </td>
                            <td>{{ $stockbrg->stock }} Kg</td>
                            {{-- <td>{{ $stockbrg->keterangan }}</td> --}}
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
