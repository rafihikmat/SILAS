<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Manajemen Pendaftaran</h1>

    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Pendaftar</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tempat, Tgl Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th>Minat</th>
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
                                <td><?= $p->tempat_lahir . ', ' . date('d-m-Y', strtotime($p->tanggal_lahir)); ?></td>
                                <td><?= $p->jenis_kelamin; ?></td>
                                <td><?= ucfirst($p->status); ?></td>
                                <td><?= $p->minat; ?></td>
                                <td>
                                    <?php if ($p->status_pembayaran == 'Diterima'): ?>
                                        <span class="badge badge-success">Diterima</span>
                                    <?php elseif ($p->status_pembayaran == 'Tolak'): ?>
                                        <span class="badge badge-danger">Ditolak</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Menunggu</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $p->is_active ? '<span class="badge badge-primary">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tempat, Tgl Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th>Minat</th>
                            <th>Status Pembayaran</th>
                            <th>Aktif</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->