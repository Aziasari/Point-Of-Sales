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
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                            id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                <br>

                <!-- Data Laporan -->
                <div class="container mt-5">

                    {{-- COMPONENT UNTUK LAPORAN MASUK, KELUAR, DAN STOK --}}
                    @php
                        $laporanData = [
                            [
                                'title' => 'Laporan Stok Gudang',
                                'color' => 'primary',
                                'route' => 'stokgudang',
                            ],
                            [
                                'title' => 'Laporan Barang Masuk',
                                'color' => 'success',
                                'route' => 'laporanmasuk',
                            ],
                            [
                                'title' => 'Laporan Barang Keluar',
                                'color' => 'info',
                                'route' => 'laporankeluar',
                            ],
                        ];
                    @endphp

                    @foreach ($laporanData as $laporan)
                        <div class="card mb-4">
                            <div class="card-header bg-{{ $laporan['color'] }} text-white">
                                <h5 class="mb-0">{{ $laporan['title'] }}</h5>
                            </div>
                            <div class="card-body">
                                {{-- Filter Harian --}}
                                <form action="{{ route($laporan['route'] . '.harian') }}" method="GET" target="_blank"
                                    class="form-row align-items-end mb-3">
                                    <div class="form-group col-md-5">
                                        <label for="dari_tanggal">Dari Tanggal:</label>
                                        <input type="date" id="dari_tanggal" name="dari_tanggal" class="form-control"
                                            required>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="sampai_tanggal">Sampai Tanggal:</label>
                                        <input type="date" id="sampai_tanggal" name="sampai_tanggal"
                                            class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <button type="submit" class="btn btn-{{ $laporan['color'] }} btn-block">
                                            Cetak Harian
                                        </button>
                                    </div>
                                </form>

                                {{-- Tombol Cetak Mingguan --}}
                                <a href="{{ route($laporan['route'] . '.mingguan') }}" target="_blank"
                                    class="btn btn-{{ $laporan['color'] }} mb-3">Cetak Mingguan</a>

                                {{-- Cetak Bulanan --}}
                                <form action="{{ route($laporan['route'] . '.bulanan') }}" method="GET"
                                    target="_blank" class="form-inline mb-3">
                                    <select name="bulan" class="form-control mr-2" required>
                                        @foreach (range(1, 12) as $bln)
                                            <option value="{{ $bln }}">
                                                {{ \Carbon\Carbon::createFromDate(null, $bln, 1)->translatedFormat('F') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="tahun" class="form-control mr-2" required>
                                        @for ($thn = date('Y'); $thn >= date('Y') - 5; $thn--)
                                            <option value="{{ $thn }}">{{ $thn }}</option>
                                        @endfor
                                    </select>
                                    <button type="submit" class="btn btn-{{ $laporan['color'] }}">Cetak
                                        Bulanan</button>
                                </form>

                                {{-- Cetak Tahunan --}}
                                <form action="{{ route($laporan['route'] . '.tahunan') }}" method="GET"
                                    target="_blank" class="form-inline">
                                    <select name="tahun" class="form-control mr-2" required>
                                        @for ($thn = date('Y'); $thn >= date('Y') - 5; $thn--)
                                            <option value="{{ $thn }}">{{ $thn }}</option>
                                        @endfor
                                    </select>
                                    <button type="submit" class="btn btn-{{ $laporan['color'] }}">Cetak
                                        Tahunan</button>
                                </form>
                            </div>
                        </div>
                    @endforeach

                    {{-- LAPORAN TRANSAKSI --}}
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0">Laporan Transaksi (Profit)</h5>
                        </div>
                        <div class="card-body">
                            {{-- Filter Harian --}}
                            <form action="{{ route('laporan.harian') }}" method="GET" target="_blank"
                                class="form-row align-items-end mb-3">
                                <div class="form-group col-md-5">
                                    <label for="dari_tanggal"> Dari Tanggal:</label>
                                    <input type="date" name="dari_tanggal" class="form-control" required>
                                </div>
                                <div class="form-group col-md-5">
                                    <label for="sampai_tanggal">Sampai Tanggal:</label>
                                    <input type="date" name="sampai_tanggal" class="form-control" required>
                                </div>
                                <div class="form-group col-md-2">
                                    <button type="submit" class="btn btn-warning btn-block">Cetak Harian</button>
                                </div>
                            </form>

                            {{-- Tombol Cetak Mingguan --}}
                            <a href="{{ route('laporan.mingguan') }}" target="_blank"
                                class="btn btn-warning mb-3">Cetak
                                Mingguan</a>

                            {{-- Cetak Bulanan --}}
                            <form action="{{ route('laporan.bulanan') }}" method="GET" target="_blank"
                                class="form-inline mb-3">
                                <select name="bulan" class="form-control mr-2" required>
                                    @foreach (range(1, 12) as $bln)
                                        <option value="{{ $bln }}">
                                            {{ \Carbon\Carbon::createFromDate(null, $bln, 1)->translatedFormat('F') }}
                                        </option>
                                    @endforeach
                                </select>
                                <select name="tahun" class="form-control mr-2" required>
                                    @for ($tahun = date('Y'); $tahun >= date('Y') - 5; $tahun--)
                                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                                    @endfor
                                </select>
                                <button type="submit" class="btn btn-warning">Cetak Bulanan</button>
                            </form>

                            {{-- Cetak Tahunan --}}
                            <form action="{{ route('laporan.tahunan') }}" method="GET" target="_blank"
                                class="form-inline">
                                <select name="tahun" class="form-control mr-2" required>
                                    @for ($tahun = date('Y'); $tahun >= date('Y') - 5; $tahun--)
                                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                                    @endfor
                                </select>
                                <button type="submit" class="btn btn-warning">Cetak Tahunan</button>
                            </form>
                        </div>
                    </div>
                </div>

                <br>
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
    <a class="scroll-to-top rounded" href="#content-wrapper">
        <i class="fas fa-angle-up"></i>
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Barang</h4>
                    <button type="button" class="btn-close" data-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <label for="nama_perusahaan">Nama Perusahaan:</label>
                        <input type="text" name="nama_perusahaan" placeholder="Nama Perusahaan"
                            id="nama_perusahaan" class="form-control" required>
                        <br>
                        <label for="biaya_perjalanan">Biaya Perjalanan</label>
                        <input type="text" name="biaya_perjalanan" placeholder="Biaya Perjalanan"
                            id="biaya_perjalanan" class="form-control" oninput="formatRupiah(this)" required>
                        <br>
                        <label for="alamat">Alamat</label>
                        <input type="text" name="alamat" placeholder="Alamat" id="alamat"
                            class="form-control" required>
                        <br>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Tambahkan</button>
                    </div>
                </form>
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
