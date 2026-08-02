<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <!-- Tombol Cetak PDF dan Filter Tahun -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="get" action="<?= base_url('admin/rekap_perpanjangan'); ?>" class="form-inline">
            <label class="mr-2 font-weight-bold">Tahun:</label>
            <select name="tahun" class="form-control mr-2" onchange="this.form.submit()">
                <?php for ($i = date('Y'); $i >= 2020; $i--): ?>
                    <option value="<?= $i; ?>" <?= ($i == $this->input->get('tahun', true) || $i == date('Y')) ? 'selected' : ''; ?>><?= $i; ?></option>
                <?php endfor; ?>
            </select>
        </form>

        <a href="<?= site_url('admin/laporan_pdf_perpanjangan?tahun=' . ($this->input->get('tahun') ?? date('Y'))); ?>"
            target="_blank" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Cetak PDF Rekap Perpanjangan
        </a>
    </div>

    <!-- Tabel Rekap Perpanjangan -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead class="thead-light">
                        <tr>
                            <th>Bulan</th>
                            <th>Total Perpanjangan</th>
                            <th>Total Pemasukan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_perpanjangan = 0;
                        $total_pemasukan = 0;

                        if (empty($rekap)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada data.</td>
                            </tr>
                        <?php else:
                            foreach ($rekap as $r):
                                $total_perpanjangan += $r['jumlah_perpanjangan'];
                                $total_pemasukan += $r['total_uang'];
                                ?>
                                <tr>
                                    <td><?= date('F', mktime(0, 0, 0, $r['bulan'], 10)); ?></td>
                                    <td><?= $r['jumlah_perpanjangan']; ?> anggota</td>
                                    <td>Rp <?= number_format($r['total_uang'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Total -->
                            <tr style="background-color: #f9f9f9; font-weight: bold;">
                                <td>Total</td>
                                <td><?= $total_perpanjangan; ?> anggota</td>
                                <td>Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-muted small">
                <strong>Keterangan:</strong>
                <ul>
                    <li>Total pemasukan hanya dari <strong>Perpanjangan KTA</strong> (Rp 75.000 / anggota).</li>
                    <li>Untuk data Pendaftaran Baru, silakan buka halaman <strong>Rekap Bulanan</strong>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>