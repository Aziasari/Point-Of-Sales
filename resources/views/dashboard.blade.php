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

            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4 pb-2">
                        <div class="text-center mt-5 p-5 shadow-lg rounded-3"
                            style="background: linear-gradient(135deg, #2769e4, rgb(7, 58, 146)); color: #fff; border-radius: 6px;">
                            <h2 class="mb-3 fw-bold">{{ $title }}</h2>
                            <h4 class="mb-2">{{ $sapaan }},
                                <span class="fw-bolder text-white"><b>{{ $user->name }}</b></span>
                            </h4>
                        </div>
                    </div>

                    <!-- Content Row Harian -->
                    <div class="container-fluid px-4 mt-3 mb-4">
                        <div class="row g-4">

                            <!-- Total Stock Gudang -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card h-100 shadow-sm border border-primary rounded-4 bg-white"
                                    style="border-width:8px;">
                                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                                        <div>
                                            <div><b class="text-primary">Total Stock Gudang</b></div>
                                            <div><b class="text-primary">{{ number_format($totalStokBarang, 0, ',', '.') }}
                                                    Kg</b></div>
                                        </div>
                                        <div class="p-3 rounded-circle border border-primary d-flex align-items-center justify-content-center"
                                            style="border-width:6px;">
                                            <i class="fas fa-warehouse fa-lg text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Barang Masuk Hari Ini -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card h-100 shadow-sm border border-primary rounded-4 bg-white"
                                    style="border-width:8px;">
                                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                                        <div>
                                            <div><b class="text-primary">Barang Masuk Hari Ini</b></div>
                                            <div><b class="text-primary">{{ number_format($totalBarangMasukHariIni, 0, ',', '.') }}
                                                    Kg</b></div>
                                        </div>
                                        <div class="p-3 rounded-circle border border-primary d-flex align-items-center justify-content-center"
                                            style="border-width:6px;">
                                            <i class="fas fa-boxes fa-lg text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Barang Keluar Hari Ini -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card h-100 shadow-sm border border-primary rounded-4 bg-white"
                                    style="border-width:8px;">
                                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                                        <div>
                                            <div><b class="text-primary">Barang Keluar Hari Ini</b></div>
                                            <div><b class="text-primary">{{ number_format($totalBarangKeluarHariIni, 0, ',', '.') }}
                                                    Kg</b></div>
                                        </div>
                                        <div class="p-3 rounded-circle border border-primary d-flex align-items-center justify-content-center"
                                            style="border-width:6px;">
                                            <i class="fas fa-dolly fa-lg text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Profit Hari Ini -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card h-100 shadow-sm border border-primary rounded-4 bg-white"
                                    style="border-width:8px;">
                                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                                        <div>
                                            <div><b class="text-primary">Profit Hari Ini</b></div>
                                            <div><b class="text-primary">Rp
                                                    {{ number_format($totalprofithariini, 0, ',', '.') }}</b></div>
                                        </div>
                                        <div class="p-3 rounded-circle border border-primary d-flex align-items-center justify-content-center"
                                            style="border-width:6px;">
                                            <i class="fas fa-coins fa-lg text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Content Row -->


                    <!-- Chart Row -->
                    <div class="row d-flex align-items-stretch m-3">
                        <!-- Chart Total Profit -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4 h-100">
                                <div class="card-header py-3 bg-primary">
                                    <h6 class="m-0 font-weight-bold text-white ">
                                        Total Profit per Bulan – {{ now()->year }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="profitChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart Stock Barang -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4 h-100">
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                                    <h6 class="m-0 font-weight-bold text-white">Stock Barang</h6>
                                </div>
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <div class="chart-pie-container">
                                        <canvas id="stockPieChart" width="400" height="450"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Chart Row -->

                    <br>

                    <div class="row d-flex align-items-stretch m-2">
                        <div class="container-fluid px-4">
                            <div class="row">
                                <!-- Chart Barang Masuk -->
                                <div class="col-md-6">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3 bg-primary">
                                            <h6 class="m-0 font-weight-bold text-white">Barang Masuk Bulan Ini</h6>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="barangMasukChart"></canvas>
                                        </div>
                                    </div>
                                </div>

                                <!-- Chart Barang Keluar -->
                                <div class="col-md-6">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3 bg-primary">
                                            <h6 class="m-0 font-weight-bold text-white">Barang Keluar Bulan Ini</h6>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="barangKeluarChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Logout Modal-->
                    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    Apakah kamu yakin ingin keluar dari Aplikasi. jika iya tekan 'Logout'
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-secondary" type="button"
                                        data-dismiss="modal">Cancel</button>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary">Logout</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Scroll to Top Button-->
                    <a class="scroll-to-top rounded" href="#content-wrapper">
                        <i class="fas fa-angle-up"></i>
                    </a>

                    <br><br>

                </main>
                <footer class="py-4 bg-white mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Website 2025</div>
                            {{-- <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div> --}}
                        </div>
                    </div>
                </footer>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const profitCtx = document.getElementById('profitChart').getContext('2d');

                    const profitLabels = @json($monthlyProfits->pluck('month')->map(fn($m) => DateTime::createFromFormat('!m', $m)->format('F')));
                    const profitValues = @json($monthlyProfits->pluck('total_profit'));

                    function formatRupiah(value) {
                        return 'Rp ' + value.toLocaleString('id-ID').replace(/,/g, '.');
                    }

                    const roundedBarPlugin = {
                        id: 'roundedBar',
                        beforeDraw: chart => {
                            const {
                                ctx
                            } = chart;
                            ctx.save();
                        }
                    };

                    const optionsTemplate = (title) => ({
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#000',
                                titleColor: '#fff',
                                bodyColor: '#ffff',
                                cornerRadius: 5,
                                padding: 10,
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return formatRupiah(tooltipItem.raw);
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: title
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: true
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    borderDash: [5, 5]
                                },
                                ticks: {
                                    callback: function(value) {
                                        return formatRupiah(value);
                                    }
                                }
                            }
                        }
                    });

                    new Chart(profitCtx, {
                        type: "line",
                        data: {
                            labels: profitLabels, // Nama bulan
                            datasets: [{
                                label: "Total Profit (Rp)",
                                data: profitValues, // Nilai profit
                                backgroundColor: "rgba(13, 110, 253, 0.3)", // biru transparan (area fill)
                                borderColor: "#0d6efd", // biru primary
                                fill: true, // Area di bawah garis ikut diwarnai
                                tension: 0.2, // Bikin garis agak melengkung
                                pointRadius: 5, // Ukuran titik data
                                pointBackgroundColor: "rgba(54, 162, 235, 1)"
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(tooltipItem) {
                                            return formatRupiah(tooltipItem.raw);
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return formatRupiah(value);
                                        }
                                    }
                                }
                            }
                        }
                    });

                });
            </script>

            <script>
                // Data dari backend
                var stockData = @json($stockData);

                // Persiapkan data untuk Chart.js
                var labels = stockData.map(data => data.nama);
                var values = stockData.map(data => data.stock);

                // Konfigurasi Pie Chart
                var ctx = document.getElementById('stockPieChart').getContext('2d');
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                                'rgba(75, 192, 192, 0.7)',
                                'rgba(153, 102, 255, 0.7)',
                                'rgba(255, 159, 64, 0.7)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)'
                            ],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false, // Membuat chart lebih fleksibel
                        plugins: {
                            legend: {
                                position: 'bottom', // Label di bawah chart
                                labels: {
                                    padding: 20, // Tambahkan jarak antar label
                                    boxWidth: 20 // Ukuran box warna label
                                }
                            }
                        },
                        layout: {
                            padding: {
                                top: 20, // Jarak atas
                                bottom: 20 // Jarak bawah
                            }
                        }
                    }
                });
            </script>


            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const barangMasukCtx = document.getElementById('barangMasukChart').getContext('2d');
                    const barangKeluarCtx = document.getElementById('barangKeluarChart').getContext('2d');

                    const barangMasukLabels = @json($monthlyBarangMasuk->pluck('month')->map(fn($m) => DateTime::createFromFormat('!m', $m)->format('F')));
                    const barangMasukValues = @json($monthlyBarangMasuk->pluck('total'));

                    const barangKeluarLabels = @json($monthlyBarangKeluar->pluck('month')->map(fn($m) => DateTime::createFromFormat('!m', $m)->format('F')));
                    const barangKeluarValues = @json($monthlyBarangKeluar->pluck('total'));

                    const optionsTemplate = (title) => ({
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true
                            },
                            tooltip: {
                                backgroundColor: '#000',
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                cornerRadius: 5,
                                padding: 10
                            },
                            title: {
                                display: true,
                                text: title
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    borderDash: [5, 5]
                                }
                            }
                        }
                    });

                    // Barang Masuk → Line Chart
                    new Chart(barangMasukCtx, {
                        type: 'line',
                        data: {
                            labels: barangMasukLabels,
                            datasets: [{
                                label: 'Total Barang Masuk (Kg)',
                                data: barangMasukValues,
                                backgroundColor: "rgba(13, 110, 253, 0.3)", // biru transparan (area fill)
                                borderColor: "#0d6efd", // biru primary
                                fill: true,
                                tension: 0.3,
                                pointRadius: 5,
                                pointBackgroundColor: "rgba(54, 162, 235, 1)"
                            }]
                        },
                        options: optionsTemplate('Barang Masuk')
                    });

                    // Barang Keluar → Line Chart
                    new Chart(barangKeluarCtx, {
                        type: 'line',
                        data: {
                            labels: barangKeluarLabels,
                            datasets: [{
                                label: 'Total Barang Keluar (Kg)',
                                data: barangKeluarValues,
                                backgroundColor: "rgba(13, 110, 253, 0.3)", // biru transparan (area fill)
                                borderColor: "#0d6efd", // biru primary
                                fill: true,
                                tension: 0.3,
                                pointRadius: 5,
                                pointBackgroundColor: "rgba(54, 162, 235, 1)"
                            }]
                        },
                        options: optionsTemplate('Barang Keluar')
                    });
                });
            </script>



</x-layout>
