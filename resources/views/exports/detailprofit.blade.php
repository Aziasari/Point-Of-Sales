  <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
      <thead>
          <tr>
              <th>Tanggal Keluar</th>
              <th>Id Masuk</th>
              <th>Id Keluar</th>
              <th>Id Barang</th>
              <th>Nama Barang</th>
              <th>Jumlah</th>
              <th>Harga Beli</th>
              <th>Total Harga Beli</th>
              <th>Harga Jual</th>
              <th>Total Harga Jual</th>
              <th>Profit</th>
              <th>Customer</th>
          </tr>
      </thead>

      <tbody>
          @foreach ($detailProfits as $item)
              @php
                  $hargaBeli = optional($item->barangMasuk)->harga_beli ?? 0;
                  $totalBeli = $hargaBeli * $item->jumlah;
                  $totalJual = $item->harga_jual * $item->jumlah;
                  $profit = $totalJual - $totalBeli;
              @endphp

              <tr>
                  <td>{{ $item->created_at->format('d M Y') }}</td>


                  {{-- <td>{{ optional($item->barangMasuk)->id ?? '-' }}</td> --}}

                  {{-- <td>{{ $item->id }}</td> --}}

                  <td>
                      @if (optional($item->barangMasuk)->id_masuk)
                          <a href="{{ route('barangmasuk.detail', optional($item->barangMasuk)->id_masuk) }}">
                              {{ optional($item->barangMasuk)->id ?? '-' }}
                          </a>
                      @else
                          -
                      @endif
                  </td>

                  {{-- kolom ini memang ada di detailbarangkeluars --}}
                  <td>
                      <a href="{{ route('barangkeluar.detail', $item->id_keluar) }}">
                          {{ $item->id }}
                      </a>
                  </td>


                  <td>{{ $item->id_barang }}</td>
                  <td>{{ $item->nama_barang }}</td>
                  <td>{{ $item->jumlah }}</td>

                  <td>Rp {{ number_format($hargaBeli, 0, ',', '.') }}</td>
                  <td>Rp {{ number_format($totalBeli, 0, ',', '.') }}</td>

                  <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                  <td>Rp {{ number_format($totalJual, 0, ',', '.') }}</td>

                  <td>Rp {{ number_format($profit, 0, ',', '.') }}</td>
                  <td>{{ $item->customer }}</td>
              </tr>
          @endforeach
      </tbody>

      {{--  (opsional) total bulan di footer tabel --}}
      <tfoot class="font-weight-bold">
          <tr>
              <td colspan="7" class="text-center">TOTAL BULAN INI</td>
              <td>Rp {{ number_format($totalHargaBeli, 0, ',', '.') }}</td>
              <td></td>
              <td>Rp {{ number_format($totalHargaJual, 0, ',', '.') }}</td>
              <td>Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
              <td></td>
          </tr>
      </tfoot>
  </table>
