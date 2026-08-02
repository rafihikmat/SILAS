<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Agenda & Kegiatan</h1>
    <?= $this->session->flashdata('message'); ?>

    <!-- Tambah Agenda Form -->
    <div class="card mb-4">
        <div class="card-header">Tambah Agenda Baru</div>
        <div class="card-body">
            <form action="<?= base_url('admin/tambah_agenda'); ?>" method="post">
                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control">
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Agenda</button>
            </form>
        </div>
    </div>

    <!-- Tabel Agenda -->
    <div class="card shadow mb-4">
        <div class="card-header">Daftar Agenda & Kegiatan</div>
        <div class="card-body">
            <?php if (empty($agenda)): ?>
                <div class="alert alert-info">Belum ada agenda yang ditambahkan.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($agenda as $a): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= isset($a->nama_kegiatan) && $a->nama_kegiatan !== null ? htmlspecialchars($a->nama_kegiatan) : '-' ?>
                                    </td>
                                    <td><?= isset($a->tanggal) && $a->tanggal !== null ? date('d-m-Y', strtotime($a->tanggal)) : '-' ?>
                                    </td>
                                    <td><?= isset($a->lokasi) && $a->lokasi !== null ? htmlspecialchars($a->lokasi) : '-' ?>
                                    </td>
                                    <td><?= isset($a->deskripsi) && $a->deskripsi !== null ? nl2br(htmlspecialchars($a->deskripsi)) : '-' ?>
                                    </td>

                                    <td>
                                        <a href="<?= base_url('admin/edit_agenda/' . $a->id_agenda); ?>"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <a href="<?= base_url('admin/hapus_agenda/' . $a->id_agenda); ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin hapus agenda ini?')">
                                            Hapus
                                        </a>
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