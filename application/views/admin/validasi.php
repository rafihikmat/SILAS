<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Validasi Dokumen</h1>
    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Dokumen Pendaftar</h6>
        </div>
        <div class="card-body">
            <?php if (empty($pendaftar)): ?>
                <div class="alert alert-info">Belum ada dokumen yang diunggah oleh pendaftar.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Foto/Dokumen</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($pendaftar as $p): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($p->nama); ?></td>
                                    <td><?= htmlspecialchars($p->email); ?></td>

                                    <td>
                                        <?php if (!empty($p->foto) && file_exists(FCPATH . 'upload/dokumen/foto/' . $p->foto)): ?>
                                            <div><strong>Foto:</strong><br>
                                                <img src="<?= base_url('upload/dokumen/foto/' . $p->foto); ?>"
                                                    class="img-thumbnail mb-2" width="100">
                                            </div>
                                        <?php else: ?>
                                            <div><strong>Foto:</strong> <span class="text-danger">Tidak ada</span></div>
                                        <?php endif; ?>

                                        <?php if (!empty($p->ktp) && file_exists(FCPATH . 'upload/dokumen/ktp/' . $p->ktp)): ?>
                                            <div><strong>KTP:</strong><br>
                                                <img src="<?= base_url('upload/dokumen/ktp/' . $p->ktp); ?>"
                                                    class="img-thumbnail mb-2" width="100">
                                            </div>
                                        <?php else: ?>
                                            <div><strong>KTP:</strong> <span class="text-danger">Tidak ada</span></div>
                                        <?php endif; ?>

                                        <?php if (!empty($p->ktm) && file_exists(FCPATH . 'upload/dokumen/ktm/' . $p->ktm)): ?>
                                            <div><strong>KTM:</strong><br>
                                                <img src="<?= base_url('upload/dokumen/ktm/' . $p->ktm); ?>" class="img-thumbnail"
                                                    width="100">
                                            </div>
                                        <?php else: ?>
                                            <div><strong>KTM:</strong> <span class="text-danger">Tidak ada</span></div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php
                                        if ($p->status_dokumen == 'Valid') {
                                            echo '<span class="badge badge-success">Valid</span>';
                                        } elseif ($p->status_dokumen == 'Tidak Valid') {
                                            echo '<span class="badge badge-danger">Tidak Valid</span>';
                                        } else {
                                            echo '<span class="badge badge-warning">Belum Divalidasi</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/proses_validasi_dokumen/' . $p->id . '/Valid'); ?>"
                                            class="btn btn-success btn-sm">Valid</a>
                                        <a href="<?= base_url('admin/proses_validasi_dokumen/' . $p->id . '/Tidak Valid'); ?>"
                                            class="btn btn-danger btn-sm">Tidak Valid</a>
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