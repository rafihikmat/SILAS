<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Lokasi</h1>

    <?= $this->session->flashdata('error'); ?>
    <?= $this->session->flashdata('message'); ?>

    <form action="<?= base_url('admin/tambah_lokasi'); ?>" method="post">
        <div class="form-group">
            <label for="nama_lokasi">Nama Lokasi</label>
            <input type="text" name="nama_lokasi" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url('admin/lokasi'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>