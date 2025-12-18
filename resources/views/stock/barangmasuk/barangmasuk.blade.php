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

                <!-- Page Heading -->
                <div class="text-center mt-4 p-3 shadow rounded"
                    style="background: linear-gradient(to right, #e3f2fd, #bbdefb);">
                    <h1 class="h3 mb-0 text-primary"><b>{{ $title }}</b></h1>
                </div>

                <!-- Filter Data -->
                <div class="card-header">
                    <form method="GET" action="{{ route('barangmasuk') }}" class="mt-3">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="from_date" class="form-label">Dari Tanggal:</label>
                                <input type="date" name="from_date" id="from_date" class="form-control"
                                    value="{{ request('from_date') }}">
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="to_date" class="form-label">Sampai Tanggal:</label>
                                <input type="date" name="to_date" id="to_date" class="form-control"
                                    value="{{ request('to_date') }}">
                            </div>

                            <div class="col-md-3 d-flex align-items-end mt-3 mt-md-0">
                                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                <a href="{{ route('barangmasuk') }}" class="btn btn-secondary">Reset</a>
                            </div>

                        </div>
                    </form>


                    <!-- Role Admin-->
                    @auth
                        @if (auth()->user()->role == 'admin')
                            <br>
                            <!-- Button to Open the Modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                                Tambah
                            </button>
                        @endif
                    @endauth
                </div>

                <!-- Notifikasi penambahan data -->
                @if (session('success'))
                    <!-- Modal -->
                    <div class="modal fade" id="successModal" tabindex="-1" role="dialog"
                        aria-labelledby="successModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg rounded-lg">
                                <div class="modal-body text-center p-5">
                                    <!-- Ikon centang animasi -->
                                    <div class="checkmark-wrapper mb-3">
                                        <div class="checkmark-circle">
                                            <div class="background"></div>
                                            <div class="checkmark draw"></div>
                                        </div>
                                    </div>

                                    <!-- Pesan -->
                                    <h4 class="text-success font-weight-bold mb-2">Berhasil!</h4>
                                    <p class="mb-0 text-secondary">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        /* Animasi centang */
                        .checkmark-circle {
                            width: 80px;
                            height: 80px;
                            position: relative;
                            display: inline-block;
                        }

                        .checkmark-circle .background {
                            width: 80px;
                            height: 80px;
                            border-radius: 50%;
                            background: #e6f9ec;
                            position: absolute;
                            top: 0;
                            left: 0;
                        }

                        .checkmark-circle .checkmark {
                            position: absolute;
                            left: 25px;
                            top: 22px;
                            width: 22px;
                            height: 44px;
                            border-right: 5px solid #28a745;
                            border-bottom: 5px solid #28a745;
                            transform: rotate(45deg);
                            transform-origin: bottom left;
                            opacity: 0;
                            animation: draw-check 0.5s ease forwards 0.2s;
                        }

                        @keyframes draw-check {
                            to {
                                opacity: 1;
                            }
                        }

                        /* Transisi muncul */
                        .modal-content {
                            animation: fadeInUp 0.4s ease;
                        }

                        @keyframes fadeInUp {
                            from {
                                transform: translateY(30px);
                                opacity: 0;
                            }

                            to {
                                transform: translateY(0);
                                opacity: 1;
                            }
                        }
                    </style>

                    <script>
                        // Tampilkan modal otomatis
                        document.addEventListener("DOMContentLoaded", function() {
                            $('#successModal').modal({
                                backdrop: 'static',
                                keyboard: false,
                                show: true
                            });

                            // Tutup otomatis setelah 3 detik
                            setTimeout(function() {
                                $('#successModal').modal('hide');
                            }, 3000);
                        });
                    </script>
                @endif

                @if (session('error'))
                    <!-- Modal -->
                    <div class="modal fade" id="errorModal" tabindex="-1" role="dialog"
                        aria-labelledby="errorModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg rounded-lg">
                                <div class="modal-body text-center p-5">
                                    <!-- Ikon silang animasi -->
                                    <div class="crossmark-wrapper mb-3">
                                        <div class="crossmark-circle">
                                            <div class="background"></div>
                                            <div class="crossmark crossmark-left"></div>
                                            <div class="crossmark crossmark-right"></div>
                                        </div>
                                    </div>

                                    <!-- Pesan -->
                                    <h4 class="text-danger font-weight-bold mb-2">Gagal!</h4>
                                    <p class="mb-0 text-secondary">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        /* Animasi silang */
                        .crossmark-circle {
                            width: 80px;
                            height: 80px;
                            position: relative;
                            display: inline-block;
                        }

                        .crossmark-circle .background {
                            width: 80px;
                            height: 80px;
                            border-radius: 50%;
                            background: #fdeaea;
                            position: absolute;
                            top: 0;
                            left: 0;
                        }

                        .crossmark {
                            position: absolute;
                            top: 38px;
                            left: 22px;
                            width: 36px;
                            height: 5px;
                            background: #dc3545;
                            border-radius: 3px;
                            opacity: 0;
                            animation: draw-cross 0.4s ease forwards 0.3s;
                        }

                        .crossmark-left {
                            transform: rotate(45deg);
                        }

                        .crossmark-right {
                            transform: rotate(-45deg);
                        }

                        @keyframes draw-cross {
                            to {
                                opacity: 1;
                            }
                        }

                        /* Transisi muncul */
                        .modal-content {
                            animation: fadeInUp 0.4s ease;
                        }

                        @keyframes fadeInUp {
                            from {
                                transform: translateY(30px);
                                opacity: 0;
                            }

                            to {
                                transform: translateY(0);
                                opacity: 1;
                            }
                        }
                    </style>

                    <script>
                        // Tampilkan modal otomatis
                        document.addEventListener("DOMContentLoaded", function() {
                            $('#errorModal').modal({
                                backdrop: 'static',
                                keyboard: false,
                                show: true
                            });

                            // Tutup otomatis setelah 3 detik
                            setTimeout(function() {
                                $('#errorModal').modal('hide');
                            }, 3000);
                        });
                    </script>
                @endif
                <!-- Notifikasi penambahan data -->

                <!-- Table Barang Masuk -->
                <div class="card shadow mb-4" id="profit-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Table Profit</h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <table class="table table-bordered  text-center profit-table" id="dataTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Supplier</th>
                                        <th>Pengirim</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $nomor = 1; @endphp
                                    @foreach ($barangmasuk as $barangmsk)
                                        <tr>
                                            <td>{{ $nomor }}</td>
                                            <td>{{ $barangmsk->created_at->format('d F Y') }}</td>
                                            <td>{{ $barangmsk->supplier }} </td>
                                            <td>{{ $barangmsk->pengirim }} </td>
                                            <td>
                                                <div
                                                    style="display: flex; justify-content: center; gap: 10px; align-items: center;">
                                                    <a href="{{ route('barangmasuk.detail', $barangmsk->id_masuk) }}">
                                                        <button type="button" class="btn btn-primary">
                                                            Detail
                                                        </button>
                                                    </a>

                                                    @auth
                                                        <!-- Role Admin-->
                                                        @if (auth()->user()->role == 'admin')
                                                            <!-- Tombol Hapus -->
                                                            <button type="button" class="btn btn-danger"
                                                                data-toggle="modal"
                                                                data-target="#confirmDeleteModal{{ $barangmsk->id_masuk }}">
                                                                Hapus
                                                            </button>

                                                            <!-- Modal Konfirmasi -->
                                                            <div class="modal fade"
                                                                id="confirmDeleteModal{{ $barangmsk->id_masuk }}"
                                                                tabindex="-1" aria-labelledby="confirmDeleteLabel"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="confirmDeleteLabel">
                                                                                Konfirmasi Penghapusan</h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            Apakah Anda yakin ingin menghapus barang
                                                                            <strong>{{ $barangmsk->keterangan ?? 'ini' }}</strong>?
                                                                            Data yang dihapus tidak dapat dikembalikan.
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <!-- Tombol Batal -->
                                                                            <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-dismiss="modal">Batal</button>
                                                                            <!-- Tombol Konfirmasi Hapus -->
                                                                            <form
                                                                                action="{{ route('barangmasuk.hapus', ['id_masuk' => $barangmsk->id_masuk]) }}"
                                                                                method="POST">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger">Ya,
                                                                                    Hapus</button>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endauth



                                                </div>
                                            </td>
                                        </tr>
                                        @php $nomor++; @endphp
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <br>

                <!-- Table Barang Masuk Perbulan-->
                {{-- <div class="card mt-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Table Barang Masuk Per Bulan</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered" id="dataTable" >
                            <thead>
                                <tr>
                                    <th>Bulan/Tahun</th>
                                    <th>Total Barang Masuk</th>
                                    <th>Total Harga Barang Masuk</th>
                                    <th>Aksi</th> {{-- Kolom baru --}}
                {{-- </tr>
                            </thead>
                            <tbody>
                                @foreach ($monthlyProfits as $monthlyProfit)
                                    <tr>
                                        <td>
                                            {{ DateTime::createFromFormat('!m', $monthlyProfit->month)->format('F') }}/{{ $monthlyProfit->year }}
                                        </td>
                                        <td>{{ number_format($monthlyProfit->total_barangmasuk, 0, ',', '.') }} Kg</td>
                                        <td>Rp {{ number_format($monthlyProfit->total_harga_beli, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <a
                                                href="{{ route('detail-barang-masuk', ['month' => $monthlyProfit->month, 'year' => $monthlyProfit->year]) }}">
                                                <button type="button" class="btn btn-primary">
                                                    Detail
                                                </button>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div> --}}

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

    <!-- The Modal Tambah -->
    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Barang</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Modal body -->
                <form action="{{ route('barangmasuk.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>
                            <b>{{ \Carbon\Carbon::now()->format('l d/m/Y') }}</b>
                        </p>

                        <label for="supplier">Supplier :</label>
                        <input type="text" name="supplier" placeholder="Supplier" id="supplier"
                            class="form-control" required>

                        <br>

                        <label for="pengirim">Pengirim :</label>
                        <input type="text" name="pengirim" placeholder="pengirim" id="pengirim"
                            class="form-control" required>
                        <!-- Menampilkan tanggal dan hari -->

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-layout>
