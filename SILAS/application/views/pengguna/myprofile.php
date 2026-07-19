<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">My Profile</h1>

    <div class="row">
        <div class="col-lg-6">
            <?= $this->session->flashdata('message'); ?>
        </div>
    </div>

    <div class="card mb-3" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="<?= base_url('uploads/foto_diri/' . $pendaftar['foto_diri']); ?>"
                    class="img-fluid rounded-start" alt="Foto Profil">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title">Nama : <?= $pendaftar['nama'] ?></h5>
                    <p class="card-text">Email : <?= $pendaftar['email'] ?></p>
                    <p class="card-text">Nomer HP : <?= $pendaftar['telepon'] ?></p>
                    <p class="card-text">Status : <?= $pendaftar['status'] ?></p>
                    <p class="card-text">Minat : <?= $pendaftar['minat'] ?></p>
                    <p class="card-text">Tempat Lahir : <?= $pendaftar['tempat_lahir'] ?></p>
                    <p class="card-text">Tanggal Lahir : <?= $pendaftar['tanggal_lahir'] ?></p>
                    <p class="card-text">Member since :
                        <?= date('d F Y', strtotime($pendaftar['date_created'])) ?>
                    </p>
                    <p class="card-text">
                        Masa Berlaku KTA:
                        <?php if ($pendaftar['kta_berlaku_hingga']): ?>
                            <?= date('d M Y', strtotime($pendaftar['kta_berlaku_hingga'])) ?>
                            <?php if (strtotime($pendaftar['kta_berlaku_hingga']) < time()): ?>
                                <span class="badge badge-danger">Expired</span>
                            <?php else: ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">Belum ditentukan</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Aksi Tambahan -->
    <div class="card mb-3" style="max-width: 540px;">
        <div class="card-body">
            <a href="<?= base_url('pengguna/edit'); ?>" class="btn btn-warning mb-2">Update Data Pribadi</a>
        </div>
    </div>
</div>
<!-- /.container-fluid -->