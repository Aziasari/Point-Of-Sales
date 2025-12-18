<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Category</th>
            <th>Satuan</th>
            <th>Stock</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @php $nomor = 1; @endphp
        @foreach ($stockbrgs as $stockbrg)
            <tr>
                <td>{{ $nomor++ }}</td>
                <td>{{ $stockbrg->created_at->format('d F Y') }}</td>
                <td>
                    @if ($stockbrg->gambar !== 'tidak ada')
                        {{ asset('storage/' . $stockbrg->gambar) }}
                    @else
                        Tidak ada gambar
                    @endif
                </td>
                <td>{{ $stockbrg->nama }}</td>
                <td>{{ $stockbrg->kategori }}</td>
                <td>{{ $stockbrg->satuan }}</td>
                <td>{{ $stockbrg->stock }}</td>
                <td>{{ $stockbrg->keterangan }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
