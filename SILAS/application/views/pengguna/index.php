<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

    <!-- Content Row Pertama -->
    <div class="row">

        <!-- Anggota Aktif -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Anggota Aktif
                            </div>
                            <div class="h5 font-weight-bold text-gray-800">
                                <?= $jumlah_anggota ?? '0' ?> orang
                            </div>
                        </div>
                        <div class="text-primary">
                            <i class="fa fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nama Pengurus per Divisi -->
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card border-left-success shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Struktur Pengurus
                            </div>
                        </div>
                        <div class="text-success">
                            <i class="fa fa-users-cog fa-2x"></i>
                        </div>
                    </div>

                    <?php if (!empty($pengurus_terbaru)): ?>
                        <?php
                        $pengurus_per_divisi = [];
                        foreach ($pengurus_terbaru as $p) {
                            $divisi = $p->divisi ?? 'Tidak diketahui';
                            $pengurus_per_divisi[$divisi][] = $p;
                        }
                        ?>

                        <?php foreach ($pengurus_per_divisi as $divisi => $pengurus_list): ?>
                            <div class="mb-3">
                                <div class="font-weight-bold text-primary">
                                    <?= htmlspecialchars($divisi ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                                <ul class="mb-0 pl-3 small text-gray-800">
                                    <?php foreach ($pengurus_list as $peng): ?>
                                        <li>
                                            <strong><?= htmlspecialchars($peng->nama ?? '-', ENT_QUOTES, 'UTF-8'); ?></strong>
                                            (<?= htmlspecialchars($peng->jabatan ?? '-', ENT_QUOTES, 'UTF-8'); ?>)
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-gray-600 small">Belum ada data pengurus.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Tempat dan Lokasi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Tempat dan Lokasi
                            </div>
                            <div class="h6 font-weight-bold text-gray-800">
                                <?= !empty($lokasi_terbaru['nama_lokasi']) ? htmlspecialchars($lokasi_terbaru['nama_lokasi'], ENT_QUOTES, 'UTF-8') : 'Belum ditentukan'; ?>
                            </div>
                        </div>
                        <div class="text-info">
                            <i class="fa fa-map-marker-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- Tutup Row Pertama -->

    <!-- Event -->
    <div class="card shadow-sm mb-4 rounded-3 border-left-warning">
        <div class="card-header py-3 bg-warning text-white rounded-top">
            <h6 class="m-0 font-weight-bold">
                <i class="fa fa-bullhorn mr-1"></i> Event / Pengumuman Terbaru
            </h6>
        </div>
        <div class="card-body">
            <?php if (!empty($pengumuman_terbaru['pesan'])): ?>
                <div class="d-flex align-items-start">
                    <div class="mr-3 text-warning">
                        <i class="fa fa-calendar-alt fa-2x"></i>
                    </div>
                    <div class="text-gray-800 small">
                        <?= nl2br(htmlspecialchars($pengumuman_terbaru['pesan'], ENT_QUOTES, 'UTF-8')); ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">
                    <i class="fa fa-info-circle mr-1"></i> Belum ada pengumuman atau event yang dipublikasikan.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabel Agenda & Kegiatan -->
    <div class="card shadow-sm mb-4 rounded-3 border-left-warning">
        <div class="card-header py-3 bg-warning text-white rounded-top">
            <h6 class="m-0 font-weight-bold">
                <i class="fa fa-calendar-alt mr-1"></i> Daftar Agenda & Kegiatan
            </h6>
        </div>
        <div class="card-body">
            <?php
            // Filter hanya agenda yang memiliki nama_kegiatan, tanggal, dan lokasi
            $agenda_lengkap = array_filter($agenda, function ($a) {
                return !empty($a->nama_kegiatan) && !empty($a->tanggal) && !empty($a->lokasi);
            });
            ?>

            <?php if (empty($agenda_lengkap)): ?>
                <div class="alert alert-info mb-0">
                    <i class="fa fa-info-circle mr-1"></i> Belum ada agenda resmi yang ditambahkan.
                </div>
            <?php else: ?>
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover table-sm align-middle mb-0">
                        <thead class="thead-light sticky-top bg-light shadow-sm">
                            <tr class="text-gray-700 text-sm text-uppercase">
                                <th scope="col">No</th>
                                <th scope="col">Nama Kegiatan</th>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($agenda_lengkap as $a): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($a->nama_kegiatan ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <span class="badge badge-warning text-white">
                                            <?= date('d-m-Y', strtotime($a->tanggal)) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($a->lokasi ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td style="word-break: break-word; white-space: pre-line;">
                                        <?= htmlspecialchars($a->deskripsi ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Content Row Kedua - Statistik -->
    <div class="row">
        <!-- Kosongkan jika belum ada -->
    </div> <!-- Tutup Row Kedua -->

</div> <!-- Tutup Container -->
<!-- End Page Content -->