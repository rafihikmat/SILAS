<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <!-- DataTales Example -->
    <div id="rekap" class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">verifikasi Perpanjangan</h6>
        </div>

        <?= $this->session->flashdata('success'); ?>
        <?= $this->session->flashdata('error'); ?>

        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Tanggal</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($perpanjangan as $p): ?>
                        <tr>
                            <td><?= $p['nama']; ?></td>
                            <td><?= $p['email']; ?></td>
                            <td>Rp <?= number_format($p['jumlah'], 0, ',', '.'); ?></td>
                            <td><?= $p['metode']; ?></td>
                            <td><?= date('d-m-Y', strtotime($p['tanggal_pembayaran'])); ?></td>
                            <td>
                                <a href="<?= base_url('uploads/bukti_pembayaran/' . $p['bukti']); ?>"
                                    target="_blank">Lihat</a>
                            </td>
                            <td>
                                <a href="<?= site_url('admin/setujui_perpanjangan/' . $p['id_pembayaran']); ?>"
                                    class="btn btn-success btn-sm">Terima</a>
                                <a href="<?= site_url('admin/tolak_perpanjangan/' . $p['id_pembayaran']); ?>"
                                    class="btn btn-danger btn-sm">Tolak</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($perpanjangan)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada permintaan perpanjangan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>