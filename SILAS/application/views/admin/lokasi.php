<!-- admin/lokasi.php -->
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Tempat & Lokasi</h1>

    <?= $this->session->flashdata('message'); ?>

    <a href="<?= base_url('admin/tambah_lokasi'); ?>" class="btn btn-primary mb-3">+ Tambah Lokasi</a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th>Waktu Update</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($lokasi as $lok): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($lok['nama_lokasi']); ?></td>
                        <td><?= $lok['waktu_update']; ?></td>
                        <td>
                            <a href="<?= base_url('admin/edit_lokasi/' . $lok['id_lokasi']); ?>"
                                class="btn btn-sm btn-warning">Edit</a>
                            <a href="<?= base_url('admin/hapus_lokasi/' . $lok['id_lokasi']); ?>"
                                onclick="return confirm('Yakin ingin menghapus lokasi ini?');"
                                class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>