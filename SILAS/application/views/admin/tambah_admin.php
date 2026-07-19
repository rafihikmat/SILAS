<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Admin Baru</h1>

    <?= $this->session->flashdata('message'); ?>
    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

    <div class="card shadow mb-4 col-lg-7">
        <div class="card-body">
            <form action="<?= base_url('admin/tambah_admin'); ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" value="<?= set_value('nama'); ?>">
                </div>
                <div class="form-group">
                    <label>Nomor Telepon *</label>
                    <input type="text" name="telepon" class="form-control" value="<?= set_value('telepon'); ?>">
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="form-group">
                    <label>Unggah Foto Diri *</label>
                    <input type="file" name="foto_diri" class="form-control-file">
                    <small class="text-muted">Format: jpg, jpeg, png. Max 2MB.</small>
                </div>

                <button type="submit" class="btn btn-primary">Tambah Admin</button>
                <a href="<?= base_url('admin/pengguna'); ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>