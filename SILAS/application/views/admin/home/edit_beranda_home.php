<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <?= $this->session->flashdata('message') ?>

    <form method="post">
        <?php if (!empty($konten)): ?>
            <?php foreach ($konten as $item): ?>
                <div class="form-group">
                    <label for="konten_<?= $item['id'] ?>">
                        <?= ucwords(str_replace('_', ' ', $item['bagian'])) ?>
                    </label>
                    <textarea name="isi[<?= $item['id'] ?>]" id="konten_<?= $item['id'] ?>" class="form-control"
                        rows="4"><?= htmlspecialchars($item['isi']) ?></textarea>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning">Tidak ada konten ditemukan.</div>
        <?php endif; ?>
        <button value="1" type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>