<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <!-- DataTales Example -->
    <div id="rekap" class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">verifikasi Pembayaran</h6>
        </div>

        <?php if ($this->session->flashdata('message')): ?>
            <?= $this->session->flashdata('message'); ?>
        <?php endif; ?>

        <div>
            <?php if (empty($pembayaran_menunggu)): ?>
                <div class="alert alert-info">Tidak ada pembayaran yang menunggu verifikasi.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Email</th>
                                <th>Nama</th>
                                <th>Bukti Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1;
                            foreach ($pembayaran_menunggu as $p): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $p['email']; ?></td>
                                    <td><?= $p['nama']; ?></td>
                                    <td><a href="<?= base_url('uploads/bukti_pembayaran/' . $p['bukti']); ?>"
                                            target="_blank">Lihat
                                            Bukti</a>
                                    </td>

                                    <td>
                                        <?php if ($p['status_pembayaran'] === 'Menunggu'): ?>
                                            <span class="badge badge-warning">Menunggu</span>
                                        <?php elseif ($p['status_pembayaran'] === 'Ditolak'): ?>
                                            <span class="badge badge-danger">Ditolak</span>
                                        <?php elseif ($p['status_pembayaran'] === 'Diterima'): ?>
                                            <span class="badge badge-success">Diterima</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary"><?= $p['status_pembayaran']; ?></span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="<?= base_url('admin/verifikasi?aksi=terima&id=' . $p['id']); ?>"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Yakin ingin menerima pendaftar ini?')">Terima</a>

                                        <a href="<?= base_url('admin/verifikasi?aksi=tolak&id=' . $p['id']); ?>"
                                            class="btn btn-warning btn-sm"
                                            onclick="return confirm('Yakin ingin menolak pendaftar ini?')">Tolak</a>

                                        <a href="<?= base_url('admin/hapus_pendaftar/' . $p['id']); ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus pendaftar ini secara permanen? Tindakan ini tidak bisa dibatalkan.')">Hapus
                                            Permanen</a>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Email</th>
                                <th>Nama</th>
                                <th>Bukti Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
    <!-- /.container-fluid -->