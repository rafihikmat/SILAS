<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Data Pribadi</h1>

    <?= $this->session->flashdata('message'); ?>

    <form action="<?= base_url('pengguna/update_data'); ?>" method="post" enctype="multipart/form-data">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= $pendaftar['nama']; ?>" required>
        </div>

        <div class="form-group">
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" class="form-control" value="<?= $pendaftar['tempat_lahir']; ?>"
                required>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $pendaftar['tanggal_lahir']; ?>"
                required>
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?= $pendaftar['telepon']; ?>" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="dosen" <?= $pendaftar['status'] == 'dosen' ? 'selected' : ''; ?>>Dosen</option>
                <option value="mahasiswa s2" <?= $pendaftar['status'] == 'mahasiswa s2' ? 'selected' : ''; ?>>Mahasiswa S2
                </option>
                <option value="mahasiswa s3" <?= $pendaftar['status'] == 'mahasiswa s3' ? 'selected' : ''; ?>>Mahasiswa S3
                </option>
                <option value="tendik" <?= $pendaftar['status'] == 'tendik' ? 'selected' : ''; ?>>Tendik</option>
                <option value="alumni" <?= $pendaftar['status'] == 'alumni' ? 'selected' : ''; ?>>Alumni</option>
            </select>
        </div>


        <div class="form-group">
            <label>Minat</label>
            <select name="minat" class="form-control" required>
                <option value="memanah" <?= $pendaftar['minat'] == 'memanah' ? 'selected' : ''; ?>>Memanah</option>
                <option value="menembak" <?= $pendaftar['minat'] == 'menembak' ? 'selected' : ''; ?>>Menembak</option>
                <option value="Memanah dan menembak" <?= $pendaftar['minat'] == 'Memanah dan menembak' ? 'selected' : ''; ?>>Memanah dan Menembak</option>
            </select>
        </div>

        <div class="form-group">
            <label>Upload Foto Profil Baru</label>
            <input type="file" name="foto_diri" class="form-control">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti. Max 2MB, format
                jpg/png.</small>
        </div>

        <hr>
        <h5>Ganti Password</h5>

        <div class="form-group">
            <label>Password Lama</label>
            <input type="password" name="password_lama" class="form-control">
        </div>

        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password_baru" class="form-control">
        </div>

        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="<?= base_url('pengguna/myprofile'); ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>