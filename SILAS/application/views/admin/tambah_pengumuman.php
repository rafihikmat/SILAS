<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Pengumuman</h1>

    <?= $this->session->flashdata('message'); ?>
    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

    <form action="<?= base_url('admin/tambah_pengumuman'); ?>" method="post">
        <div class="form-group">
            <label for="pesan">Isi Pengumuman</label>
            <textarea name="pesan" id="pesan" class="form-control" rows="4"
                required><?= set_value('pesan'); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url('admin/daftar_pengumuman'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>