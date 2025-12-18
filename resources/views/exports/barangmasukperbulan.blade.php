<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Id Barang</th>
            <th>Nama Barang</th>
            <th>Total Barang Masuk</th>
            <th>Total Harga Barang Masuk</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($groupedDetails as $idBarang => $data)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $idBarang }}</td>
                <td>{{ $data['nama_barang'] }}</td>
                <td>{{ number_format($data['total_jumlah'], 0, ',', '.') }} Kg</td>
                <td>Rp {{ number_format($data['total_harga'], 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
