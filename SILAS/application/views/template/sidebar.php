<!-- Page Wrapper -->
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar"
        style="background-color:rgb(255, 219, 57);">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('home'); ?>">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-crosshairs text-dark"></i>
            </div>
            <div class="sidebar-brand-text mx-3 text-dark">SILAS</div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Nav Item - Dashboard -->
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('pengguna'); ?>">
                <i class="fas fa-fw fa-tachometer-alt text-dark"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading text-dark">
            Pengguna
        </div>

        <!-- Nav Item - Dashboard -->
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('pengguna/myprofile'); ?>">
                <i class="fas fa-fw fa-user text-dark"></i>
                <span>My Profile</span></a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('pengguna/riwayat'); ?>">
                <i class="fas fa-fw fa-wallet text-dark"></i>
                <span>Riwayat Pembayaran</span></a>
        </li>

        <!-- Heading -->
        <div class="sidebar-heading text-dark">Fitur Anggota</div>


        <!-- Cetak KTA -->
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('pengguna/unduh_kta'); ?>">
                <i class="fas fa-fw fa-id-card text-dark"></i>
                <span>Cetak KTA</span>
            </a>
        </li>


        <!-- Logout -->
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('auth/logout'); ?>">
                <i class="fas fa-fw fa-sign-out-alt text-dark"></i>
                <span>Logout</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">
    </ul>
    <!-- End of Sidebar -->