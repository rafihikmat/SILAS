<!-- Hero Section -->
<div class="hero">
    <img src="<?= base_url('assets_home/img/logo.png') ?>" alt="Logo">
    <h1><?= $konten['hero_judul']; ?></h1>
    <p><?= $konten['hero_deskripsi']; ?></p>
</div>

<!-- About Section -->
<div class="container">
    <div class="section-title">
        <h2>Selamat Datang di <?= $konten['hero_judul']; ?></h2>
        <hr style="width: 80px; border-top: 2px solid #000;">
    </div>
    <div class="row about">
        <div class="col-sm-6">
            <p><?= $konten['tentang_1']; ?></p>
        </div>
        <div class="col-sm-6">
            <p><?= $konten['tentang_2']; ?></p>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container text-center">
        <span><?= $konten['footer']; ?></span>
    </div>
</footer>