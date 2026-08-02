<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>
    <?= $this->session->flashdata('message'); ?>
    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

    <div class="card">
        <div class="card-header">Edit Agenda</div>
        <div class="card-body">
            <form action="<?= base_url('admin/update_agenda/' . $agenda->id_agenda); ?>" method="post">
                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control"
                        value="<?= set_value('nama_kegiatan', $agenda->nama_kegiatan); ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                        value="<?= set_value('tanggal', $agenda->tanggal); ?>">
                </div>
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control"
                        value="<?= set_value('lokasi', $agenda->lokasi); ?>">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="4"><?= set_value('deskripsi', $agenda->deskripsi); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= base_url('admin/agenda') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>