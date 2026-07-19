<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Hak Akses Pengguna</h1>
    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow mb-4">
        <div class="card-header">Daftar Seluruh Pengguna</div>
        <div class="card-body">
            <?php if (empty($pengguna)): ?>
                <div class="alert alert-info">Tidak ada pengguna ditemukan.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Masa Berlaku</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($pengguna as $p): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($p->nama); ?></td>
                                    <td><?= $p->email; ?></td>
                                    <td>
                                        <?php if ($p->role_id == 1): ?>
                                            <span class="badge badge-dark">Admin</span>
                                        <?php else: ?>
                                            <span class="badge badge-primary">Anggota</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $isExpired = (!empty($p->kta_berlaku_hingga) && strtotime($p->kta_berlaku_hingga) < time());
                                        if (!$p->is_active && $isExpired) {
                                            echo '<span class="badge badge-danger">Expired</span>';
                                        } elseif ($p->is_active) {
                                            echo '<span class="badge badge-success">Aktif</span>';
                                        } else {
                                            echo '<span class="badge badge-warning">Nonaktif</span>';
                                        }
                                        ?>
                                    </td>
                                    <td><?= date('d-m-Y', strtotime($p->date_created)); ?></td>
                                    <td>
                                        <?php
                                        if ($p->kta_berlaku_hingga) {
                                            $expired = strtotime($p->kta_berlaku_hingga);
                                            $today = time();
                                            $status = $expired < $today ? ' <span class="badge badge-danger">Expired</span>' : '';
                                            echo date('d-m-Y', $expired) . $status;
                                        } else {
                                            echo '<span class="text-muted">Belum ditentukan</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <!-- Ganti Role -->
                                        <?php if ($p->role_id == 1): ?>
                                            <a href="<?= base_url('admin/ubah_role/' . $p->id . '/2'); ?>"
                                                class="btn btn-sm btn-warning"
                                                onclick="return confirm('Ubah ke pengguna biasa?')">Turunkan Role</a>
                                        <?php else: ?>
                                            <a href="<?= base_url('admin/ubah_role/' . $p->id . '/1'); ?>"
                                                class="btn btn-sm btn-success"
                                                onclick="return confirm('Jadikan sebagai admin?')">Naikkan Role</a>
                                        <?php endif; ?>

                                        <!-- Aktif/Nonaktif -->
                                        <?php if ($p->is_active): ?>
                                            <a href="<?= base_url('admin/ubah_status/' . $p->id . '/0'); ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Nonaktifkan pengguna ini?')">Nonaktifkan</a>
                                        <?php else: ?>
                                            <a href="<?= base_url('admin/ubah_status/' . $p->id . '/1'); ?>"
                                                class="btn btn-sm btn-primary"
                                                onclick="return confirm('Aktifkan pengguna ini?')">Aktifkan</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Masa Berlaku</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>