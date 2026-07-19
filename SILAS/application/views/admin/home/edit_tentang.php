<div class="col-12 mb-4">
    <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-info text-uppercase mb-3">
                Tentang SILAS
            </div>

            <?= $this->session->flashdata('message'); ?>

            <form method="post">
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-bordered table-striped table-hover table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>Bagian</th>
                                <th>Isi Konten</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($konten as $row): ?>
                                <tr>
                                    <td><?= ucwords(str_replace('_', ' ', $row['bagian'])); ?></td>
                                    <td>
                                        <textarea name="isi[<?= $row['id']; ?>]" class="form-control"
                                            rows="4"><?= htmlspecialchars($row['isi']); ?></textarea>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-info mt-3">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>