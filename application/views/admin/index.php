<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

    <div class="row">


        <!-- Anggota Aktif -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Anggota Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $jumlah_anggota ?> orang
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-users" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nama Pengurus -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Nama Pengurus</div>

                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                <?php if (!empty($pengurus_terbaru)): ?>
                                    <ul class="mb-0 pl-3">
                                        <?php foreach ($pengurus_terbaru as $peng): ?>
                                            <li><?= htmlspecialchars($peng->nama); ?> - <?= $peng->jabatan; ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    Belum ada pengurus
                                <?php endif; ?>
                            </div>


                        </div>
                        <div class="col-auto">
                            <i class="fa fa-user" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tempat Dan Lokasi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Tempat dan Lokasi</div>

                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                <?= !empty($lokasi_terbaru) ? htmlspecialchars($lokasi_terbaru['nama_lokasi']) : 'Belum ditentukan'; ?>
                            </div>
                            <a href="<?= base_url('admin/lokasi'); ?>" class="btn btn-sm btn-warning mt-2">Kelola</a>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-map-marker" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Event</div>

                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                <?= !empty($pengumuman_terbaru) ? htmlspecialchars($pengumuman_terbaru['pesan']) : 'Belum ada pengumuman'; ?>
                            </div>

                            <a href="<?= base_url('admin/daftar_pengumuman'); ?>"
                                class="btn btn-sm btn-warning mt-2">Kelola</a>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-bullhorn" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Agenda -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">Daftar Agenda & Kegiatan</h6>
        </div>
        <div class="card-body">
            <?php if (empty($agenda)): ?>
                <div class="alert alert-info">Belum ada agenda yang ditambahkan.</div>
            <?php else: ?>
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-bordered table-striped table-hover table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($agenda as $a): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($a->nama_kegiatan ?? '-'); ?></td>
                                    <td><?= $a->tanggal ? date('d-m-Y', strtotime($a->tanggal)) : '-'; ?></td>
                                    <td><?= htmlspecialchars($a->lokasi ?? '-'); ?></td>
                                    <td style="word-break: break-word;">
                                        <?= $a->deskripsi ? nl2br(htmlspecialchars($a->deskripsi)) : '-'; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<!-- /.container-fluid -->