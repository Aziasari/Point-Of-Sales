<table>
    <thead>
        <tr>
            <th scope="col">Jam</th>
            <th scope="col">id_keluar</th>
            <th scope="col">id_Barang</th>
            <th scope="col">Nama Barang</th>
            <th scope="col">Harga jual satuan</th>
            <th scope="col">Jumlah</th>
            <th scope="col">Berat</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($details as $detail)
            <tr>
                <td>{{ \Carbon\Carbon::parse($detail->created_at)->setTimezone('Asia/Jakarta')->format('H:i') }}</td>
                <td>{{ $detail->id }}</td>
                <td>{{ $detail->stockbarang->id_barang ?? '-' }}</td>
                <td>{{ $detail->stockbarang->nama ?? '-' }}</td>
                <td>Rp{{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                <td>{{ number_format($detail->jumlah, 0, ',', '.') }} Kg</td>
                <td>{{ number_format($detail->berat, 0, ',', '.') }} Kg</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" style="text-align: center;" scope="row">Total:</th>
            <th scope="col">Rp{{ number_format($totalharga, 0, ',', '.') }}</th>
            <th scope="col">{{ number_format($totalbarangkeluar, 0, ',', '.') }} Kg</th>
            <th colspan="2" scope="col"></th>
        </tr>
    </tfoot>
</table>
