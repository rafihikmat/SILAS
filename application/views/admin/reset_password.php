<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Reset Password Pendaftar</h1>

        <?= $this->session->flashdata('message'); ?>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Pendaftar</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendaftar as $p): ?>
                                <tr>
                                    <td><?= $p['id']; ?></td>
                                    <td>
                                        <?= $p['nama']; ?>
                                        <?php if ($p['role_id'] == 1): ?>
                                            <span class="badge badge-warning ml-2">Admin</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $p['email']; ?></td>
                                    <td><?= $p['telepon']; ?></td>
                                    <td>
                                        <!-- Tombol Reset Password -->
                                        <a href="<?= base_url('admin/reset_password_action/' . $p['id']); ?>"
                                            class="btn btn-danger btn-sm mb-1"
                                            onclick="return confirm('Yakin reset password user ini ke SILAS123?')">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>