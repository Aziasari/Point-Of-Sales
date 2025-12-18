<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white shadow-sm py-3 px-4 border-bottom">
                <!-- Sidebar Toggle (Topbar) -->
                <button id="sidebarToggleTop" class="btn btn-outline-secondary d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto align-items-center">

                    <!-- Nav Item - Alerts -->
                    <li class="nav-item dropdown no-arrow mx-2">
                        <button class="nav-link dropdown-toggle text-dark bg-transparent border-0" id="alertsDropdown"
                            data-toggle="dropdown"
                            onkeydown="if(event.key === 'Enter' || event.key === ' ') this.click();">
                            <i class="fas fa-bell fa-lg text-primary"></i>
                            @if ($stockHabis->isNotEmpty())
                                <span class="badge badge-danger badge-counter">{{ $stockHabis->count() }}</span>
                            @endif
                        </button>

                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in mt-2"
                            aria-labelledby="alertsDropdown">
                            <h6 class="dropdown-header">Notifikasi Stok Barang</h6>
                            @if ($stockHabis->isNotEmpty())
                                @foreach ($stockHabis as $barang)
                                    <a class="dropdown-item d-flex align-items-center"
                                        href="{{ route('stockbarang') }}">
                                        <div class="mr-3">
                                            <div class="icon-circle bg-danger">
                                                <i class="fas fa-exclamation-triangle text-white"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="small text-gray-500">Stok Habis</div>
                                            {{ $barang->nama }}
                                        </div>
                                    </a>
                                @endforeach
                            @else
                                <div class="dropdown-item text-center text-muted">
                                    <i class="fas fa-check-circle text-success"></i> Tidak ada notifikasi
                                </div>
                            @endif
                        </div>
                    </li>
                    <!-- Divider -->
                    <div class="vr mx-3" style="height: 40px; width: 1px; background-color: #dee2e6;"></div>

                    <!-- Nav Item - User Info -->
                    <li class="nav-item dropdown no-arrow">
                        <button class="nav-link dropdown-toggle d-flex align-items-center bg-transparent border-0"
                            id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                            onkeydown="if(event.key === 'Enter' || event.key === ' '){ this.click(); }">

                            <span class="mr-2 d-none d-lg-inline text-gray-700 small">{{ $user->name }}</span>

                            @if ($user->photo)
                                <img src="{{ asset('storage/' . $user->photo) }}" alt="Avatar"
                                    class="rounded-circle border border-primary"
                                    style="width: 40px; height: 40px; object-fit: cover;">
                            @else
                                <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava1-bg.webp"
                                    alt="Avatar" class="rounded-circle border border-secondary"
                                    style="width: 40px; height: 40px;">
                            @endif
                        </button>

                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in mt-2"
                            aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="/profil">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-primary"></i> Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="#" data-toggle="modal"
                                data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">

                <!-- Judul -->
                <div class="text-center mt-4 p-3 shadow rounded"
                    style="background: linear-gradient(to right, #e3f2fd, #bbdefb);">
                    <h1 class="h3 mb-0 text-primary"><b>{{ $title }}</b></h1>
                </div>

                <!-- Filter Data-->
                <div class="card-header">
                    <form method="GET"
                        action="{{ route('profit.detail', ['year' => request('year', $year ?? date('Y')), 'month' => request('month', $month ?? date('m'))]) }}"
                        class="mt-3">
                        <input type="hidden" name="year" value="{{ request('year', $year ?? date('Y')) }}">
                        <input type="hidden" name="month" value="{{ request('month', $month ?? date('m')) }}">

                        <div class="row">
                            <div class="col-md-3">
                                <label for="from_date" class="form-label">Dari Tanggal:</label>
                                <input type="date" name="from_date" id="from_date" class="form-control"
                                    value="{{ request('from_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="to_date" class="form-label">Sampai Tanggal:</label>
                                <input type="date" name="to_date" id="to_date" class="form-control"
                                    value="{{ request('to_date') }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                <a href="{{ route('profit.detail', ['year' => request('year', $year ?? date('Y')), 'month' => request('month', $month ?? date('m'))]) }}"
                                    class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>

                <br><br>

                <!-- Data Table Detail profit -->
                <div class="card shadow mb-4" id="profit-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Table Profit</h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <table class="table table-bordered  text-center profit-table" id="dataTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Tanggal Keluar</th>
                                        <th scope="col">Id Masuk</th>
                                        <th scope="col">Id Keluar</th>
                                        <th scope="col">Code Barang</th>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col">Jumlah</th>
                                        <th scope="col">Harga Beli</th>
                                        <th scope="col">Harga Jual</th>
                                        <th scope="col">Total Harga Beli</th>
                                        <th scope="col">Total Harga Jual</th>
                                        <th scope="col">Profit Kotor</th>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Profit Bersih</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalProfitBersihFix = 0; @endphp

                                    @foreach ($detailProfits as $item)
                                        @php
                                            $hargaBeli = $item->harga_beli;
                                            $hargaJual = $item->harga_jual;
                                            $jumlah = $item->jumlah;

                                            $totalBeli = $hargaBeli * $jumlah;
                                            $totalJual = $hargaJual * $jumlah;
                                            $profitKotor = $item->profit;

                                            $biayaPerjalanan =
                                                optional(optional($item->barangKeluar)->customer)->biaya_perjalanan ??
                                                0;
                                            $biayaPerjalanan = (int) preg_replace('/[^\d]/', '', $biayaPerjalanan);

                                            $profitBersih = $profitKotor - $biayaPerjalanan;

                                            $totalProfitBersihFix += $profitBersih;
                                        @endphp
                                        <tr>
                                            <td>{{ $item->created_at->format('d M Y') }}</td>
                                            <td>
                                                @if ($item->detailBarangMasuk?->barangMasuk?->id_masuk)
                                                    <a
                                                        href="{{ route('barangmasuk.detail', $item->detailBarangMasuk->barangMasuk->id_masuk) }}">
                                                        {{ $item->detailBarangMasuk->id }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('barangkeluar.detail', $item->id_keluar) }}">
                                                    {{ $item->id }}
                                                </a>
                                            </td>
                                            <td>{{ $item->stockbarang->code_barang ?? '-' }}</td>>
                                            <td>{{ $item->nama_barang }}</td>
                                            <td>{{ $item->jumlah }}</td>
                                            <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($totalBeli, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($totalJual, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($profitKotor, 0, ',', '.') }}</td>
                                            <td>{{ optional(optional($item->barangKeluar)->customer)->nama_perusahaan ?? '-' }}
                                            </td>
                                            <td>Rp {{ number_format($profitBersih, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="8" class="text-right" scope="row">Total Seluruh Harga Beli
                                        </th>
                                        <th scope="col">Rp
                                            {{ number_format($totalHargaBeliKeseluruhan, 0, ',', '.') }}</th>
                                        <th scope="col">Rp
                                            {{ number_format($totalHargaJualKeseluruhan, 0, ',', '.') }}</th>
                                        <th scope="col">Rp
                                            {{ number_format($totalProfitKotorKeseluruhan, 0, ',', '.') }}</th>
                                        <th scope="col"></th>
                                        <th scope="col">Rp {{ number_format($totalProfitBersihFix, 0, ',', '.') }}
                                        </th>
                                    </tr>
                                </tfoot>

                            </table>

                        </div>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Your Website 2020</span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded bg-primary text-white shadow-lg d-flex align-items-center justify-content-center"
        href="#content-wrapper"
        style="width: 50px; height: 50px; position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <i class="fas fa-angle-up fa-lg"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Select "Logout" below if you are ready to end your current session.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk memformat angka menjadi format Rupiah
        function formatRupiah(input) {
            let angka = input.value; // Ambil nilai dari input
            let number_string = angka.replace(/[^,\d]/g, '').toString();
            let split = number_string.split(',');
            let sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
            input.value = 'Rp ' + rupiah; // Set hasil kembali ke input
        }
    </script>
</x-layout>
