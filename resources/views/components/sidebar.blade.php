    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-light accordion toggled" id="accordionSidebar"
            style="background-color: #ffffff; box-shadow: 2px 0 5px rgba(0,0,0,0.1); font-family: 'Segoe UI', sans-serif;">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center py-4" href="/">
                <div class="sidebar-brand-icon">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo" width="60">
                </div>

            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ Route::is('dashboard') ? 'active' : '' }}">
                <a class="nav-link {{ Route::is('dashboard') ? 'text-white bg-primary rounded' : 'text-dark' }}"
                    href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt text-primary"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading text-dark">
                Menu
            </div>

            <!-- Stock Gudang -->
            <li class="nav-item {{ Request::is('stockbarang*') ? 'active' : '' }}">
                <a class="nav-link {{ Request::is('stockbarang*') ? 'text-white bg-primary rounded' : 'text-dark' }}"
                    href="/stockbarang">
                    <i class="fas fa-fw fa-boxes text-primary"></i>
                    <span>Stock Gudang</span>
                </a>
            </li>


            <!-- Kelola Barang -->
            <li class="nav-item {{ Request::is('barangmasuk*') || Request::is('barangkeluar*') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="false" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-box text-primary"></i>
                    <span>Kelola Barang</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-light py-2 collapse-inner rounded">
                        <h6 class="collapse-header font-weight-bold text-primary">Kelola:</h6>
                        <a class="collapse-item d-flex align-items-center {{ Request::is('barangmasuk*') ? 'text-white bg-primary rounded' : 'text-dark' }}"
                            href="/barangmasuk">
                            <i class="fas fa-box-open text-primary mr-2"></i> Barang Masuk
                        </a>
                        <a class="collapse-item d-flex align-items-center {{ Request::is('barangkeluar*') ? 'text-white bg-primary rounded' : 'text-dark' }}"
                            href="/barangkeluar">
                            <i class="fas fa-dolly text-primary mr-2"></i> Barang Keluar
                        </a>
                    </div>
                </div>
            </li>


            <!-- Profit -->
            <li class="nav-item {{ Request::is('profit*') ? 'active' : '' }}">
                <a class="nav-link {{ Request::is('profit*') ? 'text-white bg-primary rounded' : 'text-dark' }}"
                    href="/profit">
                    <i class="fas fa-fw fa-chart-line text-primary"></i>
                    <span>Profit</span>
                </a>
            </li>

            <!-- Laporan Pimpinan -->
            @auth
                @if (auth()->user()->role == 'pimpinan')
                    <li class="nav-item {{ Request::is('laporan*') ? 'active' : '' }}">
                        <a class="nav-link {{ Request::is('laporan*') ? 'text-white bg-primary rounded' : 'text-dark' }}"
                            href="/laporan">
                            <i class="fas fa-fw fa-boxes text-primary"></i>
                            <span>Laporan</span>
                        </a>
                    </li>
                @endif
            @endauth

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading text-dark">
                Lainnya
            </div>

            <!-- Customer -->
            <li class="nav-item {{ Request::is('customer*') ? 'active' : '' }}">
                <a class="nav-link {{ Request::is('customer*') ? 'text-white bg-primary rounded' : 'text-dark' }}"
                    href="/customer">
                    <i class="fas fa-fw fa-truck text-primary"></i>
                    <span>Customer</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0 bg-primary" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- End of Sidebar -->
