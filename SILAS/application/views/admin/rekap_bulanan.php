<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <!-- Tombol Cetak PDF dan Filter Tahun -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="get" action="<?= base_url('admin/rekap_bulanan'); ?>" class="form-inline">
            <label class="mr-2 font-weight-bold">Tahun:</label>
            <select name="tahun" class="form-control mr-2" onchange="this.form.submit()">
                <?php
                $tahun_terpilih = $this->input->get('tahun') ?? date('Y');
                for ($i = date('Y'); $i >= 2020; $i--): ?>
                    <option value="<?= $i; ?>" <?= ($i == $tahun_terpilih ? 'selected' : ''); ?>><?= $i; ?></option>
                <?php endfor; ?>
            </select>
        </form>

        <a href="<?= site_url('admin/rekap_bulanan_pdf?tahun=' . $tahun_terpilih); ?>" target="_blank"
            class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Cetak PDF
        </a>
    </div>

    <!-- Tabel Rekap -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead class="thead-light">
                        <tr>
                            <th>Bulan</th>
                            <th>Total Keuangan (Rp)</th>
                            <th>Anggota Baru</th>
                            <th>Anggota Aktif</th>
                            <th>Anggota Tidak Aktif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_keuangan = $total_baru = $total_aktif = $total_tidak_aktif = 0;
                        foreach ($rekap_bulanan as $r):
                            $total_keuangan += $r['keuangan'];
                            $total_baru += $r['anggota_baru'];
                            $total_aktif += $r['aktif'];
                            $total_tidak_aktif += $r['tidak_aktif'];
                            ?>
                            <tr>
                                <td><?= date('F', mktime(0, 0, 0, $r['bulan'], 10)); ?></td>
                                <td>Rp <?= number_format($r['keuangan'], 0, ',', '.'); ?></td>
                                <td><?= $r['anggota_baru']; ?></td>
                                <td><?= $r['aktif']; ?></td>
                                <td><?= $r['tidak_aktif']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr style="background-color: #f2f2f2; font-weight: bold;">
                            <td>Total</td>
                            <td>Rp <?= number_format($total_keuangan, 0, ',', '.'); ?></td>
                            <td><?= $total_baru; ?></td>
                            <td><?= $total_aktif; ?></td>
                            <td><?= $total_tidak_aktif; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-muted small">
                <strong>Keterangan:</strong>
                <ul>
                    <li>Total keuangan berasal dari <strong>Pendaftaran Baru</strong> sebesar <strong>Rp
                            100.000</strong> per anggota.</li>
                    <li>Perpanjangan dicatat terpisah di halaman <strong>Rekap Perpanjangan</strong>.</li>
                    <li>Anggota <strong>aktif</strong> adalah yang sudah membayar dan masa KTA masih berlaku.</li>
                    <li>Anggota <strong>tidak aktif</strong> adalah yang <u>masa KTA sudah expired lebih dari 2
                            tahun</u>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>