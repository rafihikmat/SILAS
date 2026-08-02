<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Lokasi</h1>

    <?= $this->session->flashdata('message'); ?>

    <?php if (is_array($lokasi)): ?>
        <form action="<?= base_url('admin/edit_lokasi/' . $lokasi['id_lokasi']); ?>" method="post">
            <div class="form-group">
                <label for="nama_lokasi">Nama Lokasi</label>
                <input type="text" name="nama_lokasi" class="form-control" id="nama_lokasi"
                    value="<?= htmlspecialchars($lokasi['nama_lokasi']); ?>" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= base_url('admin/lokasi'); ?>" class="btn btn-secondary">Kembali</a>
        </form>
    <?php else: ?>
        <div class="alert alert-danger">Data lokasi tidak ditemukan.</div>
        <a href="<?= base_url('admin/lokasi'); ?>" class="btn btn-secondary">Kembali</a>
    <?php endif; ?>
</div>