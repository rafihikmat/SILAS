<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Pengumuman</h1>

    <?= $this->session->flashdata('message'); ?>

    <a href="<?= base_url('admin/tambah_pengumuman'); ?>" class="btn btn-primary mb-3">+ Tambah Pengumuman</a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>No</th>
                    <th>Pesan</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($pengumuman as $p): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($p['pesan']); ?></td>
                        <td><?= $p['waktu']; ?></td>
                        <td>
                            <a href="<?= base_url('admin/hapus_pengumuman/' . $p['id_pengumuman']); ?>"
                                onclick="return confirm('Yakin ingin hapus pengumuman ini?');"
                                class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>