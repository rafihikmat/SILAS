<!DOCTYPE html>
<html>

<head>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            color: #000;
        }

        .kta {
            border: 4px solid #000;
            padding: 24px;
            width: 520px;
            background-color: #f9c900;
            border-radius: 16px;
            position: relative;
            margin: 20px auto;
        }

        h2 {
            text-align: center;
            text-transform: uppercase;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .info {
            line-height: 1.9;
            padding-right: 120px;
        }

        .info b {
            display: inline-block;
            width: 100px;
            font-weight: 600;
        }

        .photo {
            position: absolute;
            top: 130px;
            right: 50px;
            width: 125px;
            height: 175px;
            border: 3px solid #000;
            object-fit: cover;
            border-radius: 10px;
        }

        .footer {
            position: absolute;
            right: 30px;
            top: 340px;
            font-size: 16px;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="kta">

        <h2>Kartu Tanda Anggota<br>SILAS Universitas Indonesia</h2>
        <div class="info">
            <p><b>Nama</b>: <?= htmlspecialchars($pendaftar['nama']) ?></p>
            <p><b>Nomor</b>: <?= htmlspecialchars($pendaftar['nomor_anggota'] ?? '-') ?></p>
            <p><b>Status</b>: <?= htmlspecialchars($pendaftar['status']) ?></p>
            <p><b>Minat</b>: <?= htmlspecialchars($pendaftar['minat']) ?></p>
            <p><b>Berlaku</b>:
                <?= $pendaftar['kta_berlaku_hingga'] ? date('d M Y', strtotime($pendaftar['kta_berlaku_hingga'])) : '-' ?>
            </p>
        </div>
        <img class="photo" src="<?= base_url('uploads/foto_diri/' . $pendaftar['foto_diri']) ?>" alt="Foto">
        <div class="footer">
            Bergabung sejak <?= date('d F Y', strtotime($pendaftar['date_created'])) ?>
        </div>
    </div>
</body>

</html>