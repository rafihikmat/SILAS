<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Daftar Pengurus</h1>

    <?= $this->session->flashdata('message'); ?>

    <!-- Form Tambah Pengurus -->
    <div class="card shadow mb-4 col-lg-6">
        <div class="card-body">
            <form method="post" action="<?= base_url('admin/tambah_struktur'); ?>">
                <div class="form-group">
                    <label for="nama">Nama Pengurus Baru</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Pengurus</button>
            </form>
        </div>
    </div>

    <!-- Tabel Pengurus -->
    <div class="card shadow mb-4">
        <div class="card-header">Daftar Pengurus</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Divisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($pengurus as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($p['nama'] ?? '') ?></td>
                                <td><?= htmlspecialchars($p['jabatan'] ?? '') ?></td>
                                <td><?= htmlspecialchars($p['divisi'] ?? '') ?></td>
                                <td>

                                    <!-- Tombol Edit buka modal -->
                                    <button class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#editModal<?= $p['id']; ?>">Edit</button>

                                    <!-- Tombol Hapus -->
                                    <a href="<?= base_url('admin/hapus_struktur/' . $p['id']); ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin hapus pengurus ini?')">Hapus</a>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1" role="dialog">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('admin/edit_pengurus/' . $p['id']) ?>" method="post">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Nama Pengurus</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Nama</label>
                                                    <input type="text" name="nama"
                                                        value="<?= htmlspecialchars($p['nama']) ?>" class="form-control"
                                                        required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Jabatan</label>
                                                    <input type="text" name="jabatan"
                                                        value="<?= htmlspecialchars($p['jabatan']) ?>" class="form-control"
                                                        required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Divisi</label>
                                                    <input type="text" name="divisi"
                                                        value="<?= htmlspecialchars($p['divisi']) ?>" class="form-control">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-success">Simpan</button>
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Batal</button>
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
    </div>
</div>