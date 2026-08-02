<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Data Anggota Aktif</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Anggota Terdaftar</h6>
        </div>

        <div class="card-body">
            <?php if (empty($anggota)): ?>
                <div class="alert alert-info">Belum ada anggota aktif yang terdaftar.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Nomor Anggota</th>
                                <th>Email</th>
                                <th>Minat</th>
                                <th>Status</th>
                                <th>Status Dokumen</th>
                                <th>Status Pembayaran</th>
                                <th>Tgl Daftar</th>
                                <th>Aksi</th> <!-- Tambah kolom Aksi -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($anggota as $a): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($a->nama); ?></td>
                                    <td><?= $a->nomor_anggota ?? '<span class="text-muted">Belum ada</span>'; ?></td>
                                    <td><?= $a->email; ?></td>
                                    <td><?= $a->minat; ?></td>
                                    <td><?= ucfirst($a->status); ?></td>
                                    <td>
                                        <?php
                                        if ($a->status_dokumen == 'Valid')
                                            echo '<span class="badge badge-success">Valid</span>';
                                        elseif ($a->status_dokumen == 'Tidak Valid')
                                            echo '<span class="badge badge-danger">Tidak Valid</span>';
                                        else
                                            echo '<span class="badge badge-warning">Belum Divalidasi</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($a->status_pembayaran == 'Diterima')
                                            echo '<span class="badge badge-success">Diterima</span>';
                                        elseif ($a->status_pembayaran == 'Tolak')
                                            echo '<span class="badge badge-danger">Tolak</span>';
                                        else
                                            echo '<span class="badge badge-warning">Menunggu</span>';
                                        ?>
                                    </td>
                                    <td><?= date('d-m-Y', strtotime($a->tanggal_daftar)); ?></td>
                                    <td>
                                        <a href="<?= base_url('admin/edit_anggota/' . $a->id); ?>"
                                            class="btn btn-sm btn-primary">Edit</a>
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