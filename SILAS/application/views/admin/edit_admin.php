<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
    <?= $this->session->flashdata('message'); ?>

    <div class="card col-lg-7">
        <div class="card-body">
            <!-- Tambahkan enctype agar bisa upload file -->
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $admin['email']; ?>">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $admin['nama']; ?>">
                </div>
                <div class="form-group">
                    <label>Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="<?= $admin['telepon']; ?>">
                </div>

                <!-- FOTO SAAT INI -->
                <div class="form-group">
                    <label>Foto Saat Ini</label><br>
                    <img src="<?= base_url('uploads/foto_diri/' . $admin['foto_diri']); ?>" width="100"
                        class="img-thumbnail mb-2">
                </div>

                <!-- UNGGAH FOTO BARU -->
                <div class="form-group">
                    <label>Ganti Foto (opsional)</label>
                    <input type="file" name="foto_diri" class="form-control-file">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti. Max 2MB, jpg/jpeg/png.</small>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= base_url('admin/daftar_admin'); ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>