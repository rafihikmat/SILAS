<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow mb-4 col-lg-6">
        <div class="card-body">
            <form method="post">
                <div class="form-group">
                    <label for="nama">Nama Pengurus</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= $pengurus['nama']; ?>"
                        required>
                </div>
                <button type="submit" value="1" name="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= base_url('admin/pengguna'); ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>