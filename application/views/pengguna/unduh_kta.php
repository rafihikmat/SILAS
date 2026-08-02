<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    .kta-container {
        max-width: 520px;
        background: #f9c900;
        border-radius: 16px;
        border: 4px solid #000;
        margin: 20px auto;
        padding: 24px;
        position: relative;
        color: #000;
        font-family: 'Inter', sans-serif;
    }

    .kta-header {
        font-size: 20px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .kta-body {
        font-size: 15px;
        line-height: 1.9;
        padding-right: 120px;
    }

    .kta-body b {
        display: inline-block;
        width: 100px;
        font-weight: 600;
    }

    .kta-photo {
        position: absolute;
        top: 90px;
        right: 24px;
        width: 110px;
        height: 130px;
        object-fit: cover;
        border-radius: 5px;
        border: 3px solid #000;
    }

    .kta-footer {
        margin-top: 10px;
        font-size: 11px;
        font-style: italic;
        text-align: left;
    }

    .btn-download {
        margin-top: 20px;
        padding: 10px 18px;
        background-color: #000;
        color: #f9c900;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-download:hover {
        background-color: #333;
    }

    .icon {
        margin-right: 6px;
    }
</style>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    <?= $this->session->flashdata('message'); ?>


    <div class="kta-container">
        <div class="kta-header">
            KARTU TANDA ANGGOTA<br>SILAS UNIVERSITAS INDONESIA
        </div>
        <div class="kta-body">
            <p><b>Nama</b>: <?= htmlspecialchars($pendaftar['nama']) ?></p>
            <p><b>Nomor</b>: <?= htmlspecialchars($pendaftar['nomor_anggota'] ?? '-') ?></p>
            <p><b>Status</b>: <?= htmlspecialchars($pendaftar['status']) ?></p>
            <p><b>Minat</b>: <?= htmlspecialchars($pendaftar['minat']) ?></p>
            <p><b>Berlaku s/d</b>:
                <?= $pendaftar['kta_berlaku_hingga'] ? date('d M Y', strtotime($pendaftar['kta_berlaku_hingga'])) : '-' ?>
            </p>
        </div>
        <img class="kta-photo" src="<?= base_url('uploads/foto_diri/' . $pendaftar['foto_diri']) ?>" alt="Foto">
        <div class="kta-footer">
            Bergabung sejak <?= date('d F Y', strtotime($pendaftar['date_created'])) ?>
        </div>
    </div>

    <div class="text-center">
        <a href="<?= base_url('pengguna/cetak_kta'); ?>" class="btn-download">
            <i class="fas fa-file-pdf icon"></i> Cetak KTA (PDF)
        </a>
    </div>
</div>