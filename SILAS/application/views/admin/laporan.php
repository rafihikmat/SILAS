<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <!-- Tombol Cetak PDF dan Dropdown Tahun -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="get" action="<?= base_url('admin/laporan'); ?>" class="form-inline">
            <label class="mr-2 font-weight-bold">Tahun:</label>
            <select name="tahun" class="form-control mr-2" onchange="this.form.submit()">
                <?php for ($i = date('Y'); $i >= 2020; $i--): ?>
                    <option value="<?= $i; ?>" <?= ($i == $tahun) ? 'selected' : ''; ?>><?= $i; ?></option>
                <?php endfor; ?>
            </select>
        </form>

        <a href="<?= site_url('admin/laporan_pdf?tahun=' . $tahun); ?>" target="_blank" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Cetak PDF Laporan Umum
        </a>
    </div>

    <!-- Tabel -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Laporan Keanggotaan Tahun <?= $tahun; ?></h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Email</th>
                            <th>Nama</th>
                            <th>Nomor Anggota</th>
                            <th>Status Pembayaran</th>
                            <th>Status Keaktifan</th>
                            <th>Tipe Akun</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($laporan as $l): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $l['email']; ?></td>
                                <td><?= $l['nama']; ?></td>
                                <td><?= $l['nomor_anggota'] ?? '-'; ?></td>
                                <td>
                                    <?php if ($l['status_pembayaran'] == 'Diterima'): ?>
                                        <span class="badge badge-success"><?= $l['status_pembayaran']; ?></span>
                                    <?php elseif ($l['status_pembayaran'] == 'Ditolak'): ?>
                                        <span class="badge badge-danger"><?= $l['status_pembayaran']; ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-warning"><?= $l['status_pembayaran']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($l['is_active'] == 1): ?>
                                        <span class="badge badge-primary">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Tidak Aktif</span>

                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($l['role_id'] == 1): ?>
                                        <span class="badge badge-dark">Admin</span>
                                    <?php else: ?>
                                        <span class="badge badge-info">Anggota</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d M Y', strtotime($l['date_created'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($laporan)): ?>
                            <tr><td colspan="8" class="text-center">Tidak ada data.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
