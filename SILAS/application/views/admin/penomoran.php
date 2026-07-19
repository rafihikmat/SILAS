<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Penomoran Anggota</h1>
    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Pendaftar Siap Dinomori</h6>
            <a href="<?= base_url('admin/proses_penomoran'); ?>" class="btn btn-success btn-sm"
                onclick="return confirm('Yakin ingin memberi nomor anggota sekarang?')">
                <i class="fas fa-hashtag"></i> Beri Nomor Otomatis
            </a>
        </div>
        <div class="card-body">
            <?php if (empty($pendaftar)): ?>
                <div class="alert alert-info">Semua anggota sudah memiliki nomor.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Status Pembayaran</th>
                                <th>Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($pendaftar as $p): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($p->nama); ?></td>
                                    <td><?= htmlspecialchars($p->email); ?></td>
                                    <td><span class="badge badge-success">Diterima</span></td>
                                    <td><span class="badge badge-primary">Aktif</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>