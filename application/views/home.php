<!DOCTYPE html>
<html lang="id" id="home">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SILAS</title>

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

	<!-- Bootstrap -->
	<link href="<?= base_url('assets_home/') ?>css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets_home/') ?>css/style.css">

	<style>
		body {
			font-family: 'Poppins', sans-serif;
			background-color: #f8f9fa;
			color: #333;
		}

		.navbar {
			background-color: #ffdb39;
			border: none;
			border-radius: 0;
		}

		.navbar-brand {
			font-weight: 700;
			color: #000 !important;
		}

		.navbar-nav li a {
			color: #000 !important;
			font-weight: 500;
		}

		.navbar-nav li a:hover {
			color: #fff !important;
			background-color: #000;
		}

		.hero {
			background: url('<?= base_url('assets_home/img/background.jpg') ?>') center center/cover no-repeat;
			height: 100vh;
			color: white;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-direction: column;
			text-align: center;
			position: relative;
		}

		.hero::after {
			content: '';
			position: absolute;
			inset: 0;
			background-color: rgba(0, 0, 0, 0.5);
		}

		.hero h1,
		.hero p,
		.hero img {
			position: relative;
			z-index: 2;
		}

		.hero img {
			width: 220px;
			height: 220px;
			object-fit: cover;
			margin-bottom: 30px;
			border-radius: 50%;
			border: 6px solid white;
			box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
			transition: transform 0.3s ease;
		}

		.hero img:hover {
			transform: scale(1.05);
		}

		.hero h1 {
			font-size: 48px;
			font-weight: 700;
			margin-bottom: 10px;
		}

		.hero p {
			font-size: 20px;
			max-width: 600px;
			line-height: 1.6;
		}

		.section-title {
			text-align: center;
			margin-top: 80px;
			margin-bottom: 30px;
		}

		.section-title h2 {
			font-size: 32px;
			font-weight: 700;
		}

		.about p {
			font-size: 16px;
			line-height: 1.8;
			margin-bottom: 15px;
		}

		footer {
			background-color: #ffdb39;
			padding: 20px 0;
			margin-top: 60px;
		}
	</style>
</head>

<body>

	<!-- Navbar -->
	<nav class="navbar navbar-default navbar-fixed-top">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="#home">SILAS</a>
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
					data-target="#navbar-collapse">
					<span class="sr-only">Toggle</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
			</div>
			<div class="collapse navbar-collapse" id="navbar-collapse">
				<ul class="nav navbar-nav navbar-right">
					<li><a href="<?= base_url('Home/tentang') ?>">Tentang</a></li>
					<li><a href="<?= base_url('Home/struktur') ?>">Struktur</a></li>
					<li><a href="<?= base_url('Home/agenda') ?>">Agenda</a></li>
					<li><a href="<?= base_url('Home/galeri') ?>">Galeri</a></li>

					<?php if ($user_role == 0): // Tampilkan "Daftar" hanya jika belum login ?>
						<li><a href="<?= base_url('auth/registrasi') ?>">Daftar</a></li>
					<?php endif; ?>
					<?php if ($user_role == 0): // Belum login ?>
						<li><a href="<?= base_url('Auth') ?>">Login</a></li>
					<?php elseif ($user_role == 1): // Admin ?>
						<li><a href="<?= base_url('admin') ?>">Admin Dashboard</a></li>
						<li><a href="<?= base_url('Auth/logout') ?>">Logout</a></li>
					<?php else: // Pengguna biasa ?>
						<li><a href="<?= base_url('pengguna') ?>">User Dashboard</a></li>
						<li><a href="<?= base_url('Auth/logout') ?>">Logout</a></li>
					<?php endif; ?>

				</ul>
			</div>
		</div>
	</nav>

	<!-- Hero Section -->
	<div class="hero">
		<img src="<?= base_url('assets_home/img/logo.png') ?>" alt="Logo">
		<h1><?= htmlspecialchars($konten['judul'] ?? ''); ?></h1>
		<p><?= nl2br(htmlspecialchars($konten['deskripsi'] ?? '')); ?></p>
	</div>

	<!-- About Section -->
	<div class="container">
		<div class="section-title">
			<h2>Selamat Datang di <?= htmlspecialchars($konten['judul'] ?? ''); ?></h2>
			<hr style="width: 80px; border-top: 2px solid #000;">
		</div>
		<div class="row about">
			<div class="col-sm-6">
				<p><?= nl2br(htmlspecialchars($konten['tentang_1'] ?? '')); ?></p>
			</div>
			<div class="col-sm-6">
				<p><?= nl2br(htmlspecialchars($konten['tentang_2'] ?? '')); ?></p>
			</div>
		</div>
	</div>

	<!-- Footer -->
	<footer>
		<div class="container text-center">
			<span>&copy; <?= htmlspecialchars($konten['judul'] ?? ''); ?> <?= date('Y') ?> -
				<?= nl2br(htmlspecialchars($konten['footer'] ?? '')); ?></span>
		</div>
	</footer>



	<!-- Scripts -->
	<script src="<?= base_url('assets_home/') ?>js/jquery-3.7.1.min.js"></script>
	<script src="<?= base_url('assets_home/') ?>js/bootstrap.min.js"></script>
	<script src="<?= base_url('assets_home/') ?>js/script.js"></script>
</body>

</html>