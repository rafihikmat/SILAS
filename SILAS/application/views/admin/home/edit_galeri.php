<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Galeri SILAS</h1>


    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>


    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#tambahGaleriModal">+ Tambah Gambar</button>

    <!-- Tabel Galeri -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Preview</th>
                    <th>Nama File</th>
                    <th>Judul</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($galeri as $g): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><img src="<?= base_url('assets_home/img/Galeri/' . $g['image']) ?>" width="100"></td>
                        <td><?= htmlspecialchars($g['image']) ?></td>
                        <td><?= htmlspecialchars($g['title']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-toggle="modal"
                                data-target="#editGaleriModal<?= $g['id'] ?>">Edit</button>
                            <a href="<?= base_url('admin/hapus_galeri/' . $g['id']) ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin ingin menghapus gambar ini?')">Hapus</a>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="editGaleriModal<?= $g['id'] ?>" tabindex="-1" role="dialog"
                        aria-labelledby="editGaleriModalLabel<?= $g['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <form action="<?= base_url('admin/update_galeri/' . $g['id']) ?>" method="post"
                                enctype="multipart/form-data">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Gambar Galeri</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Judul</label>
                                            <input type="text" name="title" class="form-control"
                                                value="<?= htmlspecialchars($g['title']) ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Gambar Saat Ini</label><br>
                                            <img src="<?= base_url('assets_home/img/Galeri/' . $g['image']) ?>" width="200">
                                        </div>
                                        <div class="form-group">
                                            <label>Ganti Gambar (Opsional)</label>
                                            <input type="file" name="image" class="form-control-file">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">Simpan</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahGaleriModal" tabindex="-1" role="dialog" aria-labelledby="tambahGaleriModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/tambah_galeri') ?>" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Gambar Galeri</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Pilih Gambar</label>
                        <input type="file" name="image" class="form-control-file" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>