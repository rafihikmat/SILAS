<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    <?= $this->session->flashdata('message') ?>

    <form method="post">
        <?php foreach ($konten as $item): ?>
            <div class="form-group">
                <label for="konten_<?= $item['id'] ?>"><?= ucfirst(str_replace('_', ' ', $item['bagian'])) ?></label>
                <textarea name="isi[<?= $item['id'] ?>]" id="konten_<?= $item['id'] ?>" class="form-control"
                    rows="3"><?= htmlspecialchars($item['isi']) ?></textarea>
            </div>
        <?php endforeach; ?>
        <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>