<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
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
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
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
                <th>Total Keuangan (Rp)</th>
                <th>Anggota Baru</th>
                <th>Anggota Aktif</th>
                <th>Anggota Tidak Aktif</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total_keuangan = 0;
            $total_baru = 0;
            $total_aktif = 0;
            $total_tidak_aktif = 0;

            foreach ($rekap_bulanan as $r):
                $total_keuangan += $r['keuangan'];
                $total_baru += $r['anggota_baru'];
                $total_aktif += $r['aktif'];
                $total_tidak_aktif += $r['tidak_aktif'];
                ?>
                <tr>
                    <td><?= date('F', mktime(0, 0, 0, $r['bulan'], 10)); ?></td>
                    <td><?= number_format($r['keuangan'], 0, ',', '.'); ?></td>
                    <td><?= $r['anggota_baru']; ?></td>
                    <td><?= $r['aktif']; ?></td>
                    <td><?= $r['tidak_aktif']; ?></td>
                </tr>
            <?php endforeach; ?>

            <tr class="total-row">
                <td>Total</td>
                <td><?= number_format($total_keuangan, 0, ',', '.'); ?></td>
                <td><?= $total_baru; ?></td>
                <td><?= $total_aktif; ?></td>
                <td><?= $total_tidak_aktif; ?></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <strong>Tanggal cetak:</strong> <?= date('d-m-Y'); ?><br><br>
        <strong>Catatan:</strong>
        <ul>
            <li>Data ini merupakan rekap bulanan status keanggotaan dan keuangan SILAS.</li>
            <li>Total keuangan hanya dari pendaftaran baru (Rp 100.000 per anggota).</li>
            <li>Anggota aktif adalah yang telah membayar dan KTA-nya masih berlaku.</li>
            <li>Anggota tidak aktif adalah yang <u>masa KTA-nya sudah lebih dari 2 tahun</u>.</li>
            <li>Data ini digunakan untuk kebutuhan laporan internal dan administrasi organisasi.</li>
        </ul>
    </div>
</body>

</html>