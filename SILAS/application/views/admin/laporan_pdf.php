<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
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

        .badge {
            padding: 2px 6px;
            border-radius: 4px;
            color: #fff;
            font-weight: bold;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }

        .badge-danger {
            background-color: #dc3545;
        }

        .badge-primary {
            background-color: #007bff;
        }

        .badge-secondary {
            background-color: #6c757d;
        }

        .badge-dark {
            background-color: #343a40;
        }

        .badge-info {
            background-color: #17a2b8;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <h2><?= $title . ' - ' . $tahun; ?></h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Email</th>
                <th>Nama</th>
                <th>Nomor Anggota</th>
                <th>Status Pembayaran</th>
                <th>Status Keaktifan</th>
                <th>Tipe Akun</th>
                <th>Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($laporan as $l): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $l['email']; ?></td>
                    <td><?= $l['nama']; ?></td>
                    <td><?= $l['nomor_anggota'] ?? '-'; ?></td>
                    <td>
                        <?php if ($l['status_pembayaran'] == 'Diterima'): ?>
                            <span class="badge badge-success"><?= $l['status_pembayaran']; ?></span>
                        <?php elseif ($l['status_pembayaran'] == 'Ditolak'): ?>
                            <span class="badge badge-danger"><?= $l['status_pembayaran']; ?></span>
                        <?php else: ?>
                            <span class="badge badge-warning"><?= $l['status_pembayaran']; ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($l['is_active'] == 1): ?>
                            <span class="badge badge-primary">Aktif</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Tidak Aktif</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($l['role_id'] == 1): ?>
                            <span class="badge badge-dark">Admin</span>
                        <?php else: ?>
                            <span class="badge badge-info">Anggota</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d M Y', strtotime($l['date_created'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <strong>Keterangan:</strong>
        <ul>
            <li>Anggota yang belum melakukan pembayaran akan ditandai sebagai <strong>Pending</strong>.</li>
            <li>Data ini mencakup anggota umum dan admin (diberi label khusus).</li>
            <li>Tanggal cetak: <?= date('d-m-Y'); ?></li>
        </ul>
    </div>
</body>

</html>