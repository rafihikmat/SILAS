<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $title . ' - Tahun ' . $tahun; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #e0e0e0;
        }

        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <h2><?= $title . ' - Tahun ' . $tahun; ?></h2>

    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Jumlah Perpanjangan</th>
                <th>Total Pemasukan (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total_perpanjangan = 0;
            $total_pemasukan = 0;

            if (empty($rekap)): ?>
                <tr>
                    <td colspan="4">Belum ada data.</td>
                </tr>
            <?php else:
                foreach ($rekap as $r):
                    $total_perpanjangan += $r['jumlah_perpanjangan'];
                    $total_pemasukan += $r['total_uang'];
                    ?>
                    <tr>
                        <td><?= date('F', mktime(0, 0, 0, $r['bulan'], 10)); ?></td>
                        <td><?= $r['tahun']; ?></td>
                        <td><?= $r['jumlah_perpanjangan']; ?> anggota</td>
                        <td>Rp <?= number_format($r['total_uang'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>

                <tr class="total-row">
                    <td colspan="2">Total</td>
                    <td><?= $total_perpanjangan; ?> anggota</td>
                    <td>Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <strong>Keterangan:</strong>
        <ul>
            <li>Data ini merupakan hasil rekap <strong>Perpanjangan KTA</strong> tahun <?= $tahun; ?>.</li>
            <li>Biaya perpanjangan adalah Rp 75.000 / anggota.</li>
            <li>Tanggal cetak: <?= date('d-m-Y'); ?></li>
        </ul>
    </div>
</body>

</html>