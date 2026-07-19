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

        <hr class="sidebar-divider my-0">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('admin'); ?>">
                <i class="fas fa-fw fa-tachometer-alt text-dark"></i>
                <span>Dashboard Admin</span>
            </a>
        </li>

        <?php if ($this->session->userdata('role_id') == 1): ?>

            <div class="sidebar-heading text-dark">Admin Panel</div>

            <!-- Verifikasi (Collapse) -->
            <li class="nav-item">
                <a class="nav-link text-dark" data-toggle="collapse" href="#collapseVerifikasi" role="button"
                    aria-expanded="false" aria-controls="collapseVerifikasi">
                    <i class="fas fa-check-circle text-dark"></i>
                    <span>Verifikasi</span>
                </a>
                <div id="collapseVerifikasi" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="<?= base_url('admin/verifikasi'); ?>">
                            <i class="fas fa-fw fa-check-circle text-success mr-2"></i>Pembayaran
                        </a>
                        <a class="collapse-item" href="<?= base_url('admin/verifikasi_perpanjangan'); ?>">
                            <i class="fas fa-id-card text-warning mr-2"></i>Perpanjangan KTA
                        </a>
                    </div>
                </div>
            </li>


            <!-- Kelola Konten -->
            <li class="nav-item">
                <a class="nav-link text-dark" data-toggle="collapse" href="#collapseKonten" role="button"
                    aria-expanded="false" aria-controls="collapseKonten">
                    <i class="fas fa-folder-open text-dark"></i>
                    <span>Kelola Konten</span>
                </a>
                <div id="collapseKonten" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="<?= base_url('admin/edit_beranda_home'); ?>">
                            <i class="fas fa-columns text-warning mr-2"></i>Beranda
                        </a>
                        <a class="collapse-item" href="<?= base_url('admin/edit_tentang'); ?>">
                            <i class="fas fa-info-circle text-info mr-2"></i>Tentang
                        </a>
                        <a class="collapse-item" href="<?= base_url('admin/edit_struktur'); ?>">
                            <i class="fas fa-users text-success mr-2"></i>Pengurus
                        </a>
                        <a class="collapse-item" href="<?= base_url('admin/agenda'); ?>">
                            <i class="fas fa-calendar-alt text-primary mr-2"></i>Agenda
                        </a>
                        <a class="collapse-item" href="<?= base_url('admin/edit_galeri'); ?>">
                            <i class="fas fa-images text-danger mr-2"></i>Galeri
                        </a>
                    </div>
                </div>
            </li>

            <!-- Laporan & Rekap -->
            <li class="nav-item">
                <a class="nav-link text-dark" data-toggle="collapse" href="#collapseLaporan" role="button"
                    aria-expanded="false" aria-controls="collapseLaporan">
                    <i class="fas fa-fw fa-file-alt text-dark"></i>
                    <span>Laporan & Rekap</span>
                </a>
                <div id="collapseLaporan" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="<?= base_url('admin/laporan'); ?>">
                            <i class="fas fa-chart-line text-info mr-2"></i>Laporan Umum
                        </a>
                        <a class="collapse-item" href="<?= base_url('admin/rekap_bulanan'); ?>">
                            <i class="fas fa-calendar-alt text-success mr-2"></i>Rekap Bulanan
                        </a>
                        <a class="collapse-item" href="<?= base_url('admin/rekap_perpanjangan'); ?>">
                            <i class="fas fa-id-card-alt text-primary mr-2"></i>Rekap Perpanjangan
                        </a>
                    </div>
                </div>
            </li>

            <!-- Reset Password -->
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('admin/reset_password'); ?>">
                    <i class="fas fa-fw fa-key text-dark"></i>
                    <span>Reset Password</span>
                </a>
            </li>

            <!-- Pendaftaran -->
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('admin/pendaftaran'); ?>">
                    <i class="fas fa-users-cog text-dark"></i>
                    <span>Pendaftaran</span>
                </a>
            </li>

            <!-- Hak Akses Pengguna -->
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('admin/pengguna'); ?>">
                    <i class="fas fa-cogs text-dark"></i>
                    <span>Hak Akses Pengguna</span>
                </a>
            </li>

            <!-- Manajemen Admin -->
            <li class="nav-item">
                <a class="nav-link text-dark" data-toggle="collapse" href="#collapseAdmin" role="button"
                    aria-expanded="false" aria-controls="collapseAdmin">
                    <i class="fas fa-user-shield text-dark"></i>
                    <span>Manajemen Admin</span>
                </a>
                <div id="collapseAdmin" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="<?= base_url('admin/tambah_admin'); ?>">
                            <i class="fas fa-user-plus text-success mr-2"></i>Tambah Admin
                        </a>
                        <a class="collapse-item" href="<?= base_url('admin/daftar_admin'); ?>">
                            <i class="fas fa-users-cog text-primary mr-2"></i>Kelola Admin
                        </a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider">

        <?php endif; ?>

        <!-- Logout -->
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('auth/logout'); ?>">
                <i class="fas fa-fw fa-sign-out-alt text-dark"></i>
                <span>Logout</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
    </ul>
    <!-- End of Sidebar -->