<table id="datatablesSimple" border="1">

    @php
        $totalharga = $details->sum(function ($item) {
            return $item->harga_beli * $item->jumlah;
        });

        $totalBerat = $details->sum('berat');
        $totalbarangmasuk = $details->sum('jumlah');
    @endphp

    <thead>
        <tr>
            <th scope="col">Jam</th>
            <th scope="col">Id Masuk</th>
            <th scope="col">Id Barang</th>
            <th scope="col">Nama Barang</th>
            <th scope="col">Harga Satuan Beli</th>
            <th scope="col">Berat</th>
            <th scope="col">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @php $nomor = 1; @endphp
        @foreach ($details as $detail)
            <tr>
                <td>{{ \Carbon\Carbon::parse($detail->created_at)->setTimezone('Asia/Jakarta')->format('H:i') }}</td>
                <td>{{ $detail->id }}</td>
                <td>{{ $detail->stockbarang->id_barang ?? '-' }}</td>
                <td>{{ $detail->stockbarang->nama ?? '-' }}</td>
                <td>Rp{{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                <td>{{ $detail->berat ?? '-' }} Kg</td>
                <td>{{ number_format($detail->jumlah, 0, ',', '.') }} Kg</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" style="text-align: center;" scope="row">Total:</th>
            <th scope="col">Rp{{ number_format($totalharga, 0, ',', '.') }}</th>
            <th scope="col">{{ number_format($totalBerat, 0, ',', '.') }} Kg</th>
            <th scope="col">{{ number_format($totalbarangmasuk, 0, ',', '.') }} Kg</th>
        </tr>
    </tfoot>
</table>
