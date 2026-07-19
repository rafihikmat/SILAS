<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading dan Breadcrumb -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Riwayat Pembayaran</h1>
            <small class="text-muted">Halaman ini menampilkan daftar riwayat pembayaran Anda</small>
        </div>
    </div>

    <!-- Card Riwayat Pembayaran -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h6 class="m-0 font-weight-bold text-white">Daftar Riwayat</h6>
        </div>
        <div class="card-body">
            <!-- Tabel Riwayat -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Status</th>
                            <th>Bukti Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($riwayat as $r): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= date('d M Y', strtotime($r['tanggal_pembayaran'])); ?></td>
                                <td>Rp <?= number_format($r['jumlah'], 0, ',', '.'); ?></td>
                                <td><?= date('F', mktime(0, 0, 0, (int) $r['bulan'], 10)); ?></td>
                                <td><?= $r['tahun']; ?></td>
                                <td>
                                    <?php if ($r['status'] == 'Diterima'): ?>
                                        <span class="badge badge-success">Diterima</span>
                                    <?php elseif ($r['status'] == 'Ditolak'): ?>
                                        <span class="badge badge-danger">Ditolak</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Menunggu</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $bukti = trim($r['bukti']);
                                    if (!empty($bukti) && $bukti !== '-'): ?>
                                        <a href="<?= base_url('uploads/bukti_pembayaran/' . $bukti); ?>"
                                            class="btn btn-sm btn-primary" target="_blank">Lihat</a>
                                    <?php else: ?>
                                        <span class="text-muted">Belum diunggah</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($riwayat)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada riwayat pembayaran</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->