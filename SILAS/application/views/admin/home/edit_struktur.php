<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Edit Struktur Kepengurusan SILAS</h1>

        <!-- Tombol Tambah -->
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#tambahStrukturModal">+ Tambah
            Pengurus</button>

        <!-- Tabel Struktur -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Struktur</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 75%;">Informasi Pengurus</th>
                                <th style="width: 20%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($struktur as $s): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="mr-3">
                                                <img src="<?= !empty($s['foto']) ? base_url('uploads/foto_pengurus/' . $s['foto']) : base_url('assets/img/default.jpg') ?>"
                                                    alt="Foto Pengurus" class="img-thumbnail shadow"
                                                    style="width: 90px; height: 90px; object-fit: cover; border-radius: 10px;">
                                            </div>
                                            <div>
                                                <p class="mb-1"><strong>📌 Nama:</strong>
                                                    <?= htmlspecialchars($s['nama']) ?></p>
                                                <p class="mb-1"><strong>📌 Jabatan:</strong>
                                                    <?= htmlspecialchars($s['jabatan']) ?></p>
                                                <p class="mb-0"><strong>📌 Divisi:</strong>
                                                    <?= htmlspecialchars($s['divisi']) ?: '-' ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning mb-1" data-toggle="modal"
                                            data-target="#editStrukturModal<?= $s['id'] ?>">Edit</button>
                                        <a href="<?= base_url('admin/hapus_struktur/' . $s['id']) ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus pengurus ini?')">Hapus</a>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="editStrukturModal<?= $s['id'] ?>" tabindex="-1" role="dialog"
                                    aria-labelledby="editStrukturModalLabel<?= $s['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <form action="<?= base_url('admin/update_struktur/' . $s['id']) ?>" method="post"
                                            enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Pengurus</h5>
                                                    <button type="button" class="close"
                                                        data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Nama</label>
                                                        <input type="text" name="nama" class="form-control"
                                                            value="<?= htmlspecialchars($s['nama']) ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Jabatan</label>
                                                        <input type="text" name="jabatan" class="form-control"
                                                            value="<?= htmlspecialchars($s['jabatan']) ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Divisi</label>
                                                        <input type="text" name="divisi" class="form-control"
                                                            value="<?= htmlspecialchars($s['divisi']) ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Ganti Foto</label>
                                                        <input type="file" name="foto" class="form-control-file">
                                                        <small class="text-muted">Kosongkan jika tidak ingin mengganti
                                                            foto.</small>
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
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Informasi Pengurus</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                    </table>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahStrukturModal" tabindex="-1" role="dialog" aria-labelledby="tambahStrukturModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('admin/tambah_struktur') ?>" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pengurus Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Divisi</label>
                        <input type="text" name="divisi" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control-file">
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