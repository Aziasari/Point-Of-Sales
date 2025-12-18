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

                <!-- Kembali -->
                <button type="button" class="btn btn-primary" onclick="location.href='/barangkeluar';">
                    Kembali
                </button>

                <br><br>

                <!-- Role Admin -->
                @auth
                    @if (auth()->user()->role == 'admin')
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                            Tambah
                        </button>
                    @endif
                @endauth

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

                <!-- Role Pimpinam -->
                {{-- @auth
                    @if (auth()->user()->role == 'pimpinan')
                        <!-- Export PDF -->
                        <button type="button" class="btn btn-success">
                            <a style="text-decoration: none; color: aliceblue;"
                                href="{{ route('barangkeluar.detail', ['id_keluar' => $barangkeluar->id_keluar]) }}?export=pdf">
                                Export Pdf
                            </a>
                        </button>

                        <!-- Export Excel -->
                        <button type="button" class="btn btn-success">
                            <a style="text-decoration: none; color: aliceblue;"
                                href="{{ route('barangkeluar.detail', ['id_keluar' => $barangkeluar->id_keluar]) }}?export=excel">
                                Export Excel
                            </a>
                        </button>
                    @endif
                @endauth --}}

                <!-- Cetak Surat Jalan -->
                <button type="button" class="btn btn-primary">
                    <a style="text-decoration: none; color: aliceblue;"
                        href="{{ route('barangkeluar.detail', ['id_keluar' => $barangkeluar->id_keluar]) }}?export=resi">
                        Cetak Surat Jalan
                    </a>
                </button>

                <button type="button" class="btn btn-primary">
                    <a style="text-decoration: none; color: aliceblue;"
                        href="{{ route('barangkeluar.detail', ['id_keluar' => $barangkeluar->id_keluar]) }}?export=pdf">
                        Cetak Invoice
                    </a>
                </button>

                <br><br>

                <p style="font-size: 20px">Detail pada <b>{{ $barangkeluar->keterangan }}
                        {{ $barangkeluar->created_at->format('d F Y') }} </b></p>

                <!-- Data Tabel Barang Keluar -->
                <div class="card shadow mb-4" id="profit-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Table Profit</h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <table class="table table-bordered  text-center profit-table" id="dataTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Jam</th>
                                        <th scope="col">id_keluar</th>
                                        <th scope="col">id_Barang</th>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col">Harga jual satuan</th>
                                        <th scope="col">Jumlah/Kg</th>
                                        <th scope="col">Karung</th>
                                        @auth
                                            @if (auth()->user()->role == 'admin')
                                                <th scope="col">Aksi</th>
                                            @endif
                                        @endauth

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($details as $detail)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($detail->created_at)->setTimezone('Asia/Jakarta')->format('H:i') }}
                                            </td>
                                            <td>{{ $detail->id }}</td>
                                            <td>{{ $detail->stockbarang->code_barang ?? '-' }}</td>
                                            <td>{{ $detail->stockbarang->nama ?? '-' }}</td>
                                            <td> Rp{{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                                            <td> {{ number_format($detail->jumlah, 0, ',', '.') }} Kg</td>
                                            <td>{{ number_format($detail->berat, 0, ',', '.') }} </td>
                                            @auth
                                                @if (auth()->user()->role == 'admin')
                                                    <td>
                                                        <div
                                                            style="display: flex; justify-content: center; gap: 10px; align-items: center;">

                                                            <!-- Edit -->
                                                            <button type="button" class="btn btn-warning"
                                                                data-toggle="modal"
                                                                data-target="#editModal{{ $detail->id }}">
                                                                Edit
                                                            </button>

                                                            <!-- Modal Edit -->
                                                            <div class="modal fade" id="editModal{{ $detail->id }}"
                                                                tabindex="-1"
                                                                aria-labelledby="editModalLabel{{ $detail->id }}"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content text-left"><!-- rata kiri -->
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="editModalLabel{{ $detail->id }}">
                                                                                Edit Barang Keluar</h5>
                                                                            <!-- Ganti btn-close → close (Bootstrap 4 style) -->
                                                                            <button type="button" class="close"
                                                                                data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>

                                                                        <form
                                                                            action="{{ route('barangkeluar.edit', $detail->id) }}"
                                                                            method="POST">
                                                                            @csrf
                                                                            @method('PUT')

                                                                            <input type="hidden" name="id_keluar"
                                                                                value="{{ $detail->id_keluar }}">
                                                                            <input type="hidden" name="id_barang"
                                                                                value="{{ $detail->id_barang }}">

                                                                            <div class="modal-body text-left">
                                                                                <!-- Nama Barang -->
                                                                                <div class="mb-3">
                                                                                    <label for="nama_barang"
                                                                                        class="form-label">Barang</label>
                                                                                    <input type="text" id="nama_barang"
                                                                                        class="form-control"
                                                                                        value="{{ $detail->nama_barang }}"
                                                                                        disabled>
                                                                                </div>

                                                                                <!-- Stok Tersedia -->
                                                                                <div class="mb-3">
                                                                                    <label for="stokTersediaEdit"
                                                                                        class="form-label">Stok
                                                                                        Tersedia</label>
                                                                                    <input type="number"
                                                                                        class="form-control"
                                                                                        id="stokTersediaEdit{{ $detail->id }}"
                                                                                        value="{{ $stockbarangs->where('id_barang', $detail->id_barang)->first()->stock ?? 0 }}"
                                                                                        readonly>
                                                                                </div>

                                                                                <!-- Harga Jual -->
                                                                                <div class="mb-3">
                                                                                    <label for="harga_jual"
                                                                                        class="form-label">Harga
                                                                                        Jual</label>
                                                                                    <input type="number" step="0.01"
                                                                                        class="form-control"
                                                                                        name="harga_jual"
                                                                                        value="{{ $detail->harga_jual }}"
                                                                                        required>
                                                                                </div>

                                                                                <!-- Jumlah -->
                                                                                <div class="mb-3">
                                                                                    <label for="jumlah"
                                                                                        class="form-label">Jumlah</label>
                                                                                    <input type="number"
                                                                                        class="form-control"
                                                                                        name="jumlah"
                                                                                        id="jumlahEdit{{ $detail->id }}"
                                                                                        value="{{ $detail->jumlah }}"
                                                                                        required
                                                                                        oninput="validateEditStock({{ $detail->id }})">
                                                                                    <div class="invalid-feedback"
                                                                                        id="invalidMsgEdit{{ $detail->id }}">
                                                                                        Jumlah melebihi stok yang tersedia.
                                                                                    </div>
                                                                                </div>

                                                                                <!-- Berat -->
                                                                                <div class="mb-3">
                                                                                    <label for="berat"
                                                                                        class="form-label">Berat</label>
                                                                                    <input type="number" step="0.01"
                                                                                        class="form-control"
                                                                                        name="berat"
                                                                                        value="{{ $detail->berat }}"
                                                                                        required>
                                                                                </div>
                                                                            </div>

                                                                            <div class="modal-footer">
                                                                                <button type="button"
                                                                                    class="btn btn-secondary"
                                                                                    data-dismiss="modal">Tutup</button>
                                                                                <button type="submit"
                                                                                    class="btn btn-primary">Simpan
                                                                                    Perubahan</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Modal Konfirmasi -->
                                                            <div class="modal fade"
                                                                id="confirmDeleteModal{{ $detail->id }}" tabindex="-1"
                                                                aria-labelledby="confirmDeleteLabel{{ $detail->id }}"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">

                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="confirmDeleteLabel{{ $detail->id }}">
                                                                                Konfirmasi Penghapusan
                                                                            </h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>

                                                                        <div class="modal-body">
                                                                            Apakah Anda yakin ingin menghapus barang
                                                                            <strong>{{ $detail->nama_barang ?? 'ini' }}</strong>?
                                                                            Data yang dihapus <span
                                                                                class="text-danger">tidak dapat
                                                                                dikembalikan</span>.
                                                                        </div>

                                                                        <div class="modal-footer">
                                                                            <!-- Tombol Batal -->
                                                                            <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">Batal</button>

                                                                            <!-- Tombol Hapus -->
                                                                            <form
                                                                                action="{{ route('barangkeluar.hapus', $detail->id) }}"
                                                                                method="POST">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger">
                                                                                    Ya, Hapus
                                                                                </button>
                                                                            </form>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <!-- Hapus -->
                                                            <button type="button" class="btn btn-danger"
                                                                data-toggle="modal"
                                                                data-target="#confirmDeleteModal{{ $detail->id }}">
                                                                Hapus
                                                            </button>

                                                            <!-- Modal Konfirmasi Hapus -->
                                                            <div class="modal fade"
                                                                id="confirmDeleteModal{{ $detail->id }}" tabindex="-1"
                                                                aria-labelledby="confirmDeleteLabel{{ $detail->id }}"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">

                                                                        <!-- Header Modal -->
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="confirmDeleteLabel{{ $detail->id }}">
                                                                                Konfirmasi Penghapusan
                                                                            </h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>

                                                                        <!-- Body Modal -->
                                                                        <div class="modal-body">
                                                                            Apakah Anda yakin ingin menghapus barang
                                                                            <strong>{{ $detail->nama_barang ?? 'ini' }}</strong>?
                                                                            <br>
                                                                            <span class="text-danger">Data yang dihapus
                                                                                tidak dapat dikembalikan.</span>
                                                                        </div>

                                                                        <!-- Footer Modal -->
                                                                        <div class="modal-footer">
                                                                            <!-- Tombol Batal -->
                                                                            <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">
                                                                                Batal
                                                                            </button>

                                                                            <!-- Tombol Konfirmasi Hapus -->
                                                                            <form
                                                                                action="{{ route('barangkeluar.hapus', $detail->id) }}"
                                                                                method="POST">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger">
                                                                                    Ya, Hapus
                                                                                </button>
                                                                            </form>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </td>
                                                @endif
                                            @endauth
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" style="text-align: center;" scope="row">Total:</th>
                                        <th scope="col">Rp{{ number_format($totalharga, 0, ',', '.') }}</th>
                                        <th scope="col">{{ number_format($totalbarangkeluar, 0, ',', '.') }} Kg
                                        </th>
                                        <th scope="col">{{ number_format($totalkarung, 0, ',', '.') }}</th>
                                        <th colspan="1" scope="col"></th>
                                    </tr>
                                </tfoot>
                            </table>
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
                    <h4 class="modal-title" id="myModalLabel">Tambah Barang</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <form id="tambahBarangForm" action="{{ route('barangkeluar.detail.tambah') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_keluar" value="{{ $barangkeluar->id_keluar }}">

                        {{-- Nama Barang --}}
                        <div class="form-group mb-3">
                            <label for="id_barang" class="form-label">Nama Barang</label>
                            <select class="form-control" name="id_barang[]" required
                                onchange="updateStockInfo(this)">
                                <option value="" disabled selected>Pilih Barang</option>
                                @foreach ($stockbarangs as $sb)
                                    <option value="{{ $sb->id_barang }}" data-stock="{{ $sb->stock }}">
                                        {{ $sb->nama }} — stok: {{ $sb->stock }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Stok Tersedia (readonly) --}}
                        <div class="form-group mb-3">
                            <label for="stoksedia" class="form-label">Stok Tersedia</label>
                            <input type="number" id="stoksedia" class="form-control current-stock" value="0"
                                readonly>
                        </div>

                        {{-- Harga Jual --}}
                        <div class="form-group mb-3">
                            <label for="harga_jual" class="form-label">Harga Jual</label>
                            <input type="number" step="0.01" class="form-control" name="harga_jual[]" required>
                        </div>

                        {{-- Jumlah --}}
                        <div class="form-group mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input type="number" class="form-control jumlah-input" name="jumlah[]" required
                                oninput="validateStock(this)">
                            <div class="invalid-feedback">
                                Jumlah melebihi stok yang tersedia.
                            </div>
                        </div>

                        {{-- Berat --}}
                        <div class="form-group mb-3">
                            <label for="berat" class="form-label">Berat</label>
                            <input type="number" step="0.01" class="form-control" name="berat[]" required>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" id="submitButton" class="btn btn-primary">Simpan
                                Perubahan</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        /**
         * Panggil saat select barang berubah.
         * Menampilkan stok & reset validasi jumlah.
         */
        function updateStockInfo(selectEl) {
            const selected = selectEl.options[selectEl.selectedIndex];
            const stockValue = parseInt(selected.getAttribute('data-stock') || 0, 10);
            const form = selectEl.closest('form');
            const stockField = form.querySelector('.current-stock');
            const jumlahField = form.querySelector('.jumlah-input');
            const submitBtn = form.querySelector('#submitButton');

            stockField.value = stockValue; // tampil stok
            jumlahField.value = ''; // kosongkan qty
            jumlahField.classList.remove('is-invalid'); // reset feedback
            submitBtn.disabled = false;
        }

        /**
         * Validasi jumlah <= stok.
         * Jika lebih besar: tampil invalid & disable tombol submit.
         */
        function validateStock(inputEl) {
            const form = inputEl.closest('form');
            const stockValue = parseInt(form.querySelector('.current-stock').value || 0, 10);
            const qtyValue = parseInt(inputEl.value || 0, 10);
            const submitBtn = form.querySelector('#submitButton');

            if (qtyValue > stockValue) {
                inputEl.classList.add('is-invalid');
                submitBtn.disabled = true;
            } else {
                inputEl.classList.remove('is-invalid');
                submitBtn.disabled = false;
            }
        }
    </script>

    <script>
        function validateEditStock(id) {
            const jumlahInput = document.getElementById('jumlahEdit' + id);
            const stokTersedia = parseInt(document.getElementById('stokTersediaEdit' + id).value);
            const invalidMsg = document.getElementById('invalidMsgEdit' + id);
            const submitButton = document.querySelector(`#editModal${id} .modal-footer button[type="submit"]`);

            if (parseInt(jumlahInput.value) > stokTersedia) {
                jumlahInput.classList.add('is-invalid');
                invalidMsg.style.display = 'block';
                submitButton.disabled = true;
            } else {
                jumlahInput.classList.remove('is-invalid');
                invalidMsg.style.display = 'none';
                submitButton.disabled = false;
            }
        }
    </script>


</x-layout>
