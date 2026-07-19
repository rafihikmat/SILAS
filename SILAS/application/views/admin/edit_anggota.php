<!-- Begin Page Content -->
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Data Anggota</h1>

    <form method="post">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $anggota['nama']; ?>" required>
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?= $anggota['telepon']; ?>" required>
        </div>

        <div class="form-group">
            <label>Minat</label>
            <input type="text" name="minat" class="form-control" value="<?= $anggota['minat']; ?>" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="<?= base_url('admin/anggota'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>