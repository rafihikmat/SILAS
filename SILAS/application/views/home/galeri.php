<!DOCTYPE html>
<html lang="en" id="home">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Galeri SILAS</title>

	<!-- Google Font & Bootstrap -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
	<link href="<?= base_url('assets_home/') ?>css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets_home/css/style.css') ?>">

	<style>
		body {
			font-family: 'Poppins', sans-serif;
			background-color: #f8f9fa;
			color: #333;
			color: #000;
			padding-top: 80px;
		}

		.navbar {
			background-color: #ffdb39;
			border: none;
		}

		.section-title h2 {
			color: #000;
		}

		.navbar-brand {
			font-weight: bold;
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

		.section-title {
			text-align: center;
			margin-top: 40px;
			margin-bottom: 30px;
		}

		.gallery-item {
			margin-bottom: 30px;
		}

		.gallery-item img {
			width: 100%;
			height: 300px;
			object-fit: cover;
			border-radius: 10px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
		}

		.gallery-caption {
			margin-top: 10px;
			font-weight: 500;
		}

		footer {
			background-color: #ffdb39;
			padding: 20px 0;
		}
	</style>
</head>

<body>

	<!-- Navbar -->
	<nav class="navbar navbar-default navbar-fixed-top">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="<?= base_url('Home') ?>">SILAS</a>
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
					data-target="#navbar-collapse">
					<span class="sr-only">Toggle navigation</span>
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
	</nav>

	<!-- Galeri -->
	<div class="container">
		<div class="section-title">
			<h2>Galeri Kegiatan SILAS</h2>
			<hr style="width: 80px; border-top: 2px solid #000;">
		</div>

		<div class="row">
			<?php foreach ($galeri as $g): ?>
				<div class="col-sm-6 col-md-4 gallery-item">
					<img src="<?= base_url('assets_home/img/Galeri/' . $g['image']); ?>">
				</div>
			<?php endforeach; ?>
		</div>

	</div>

	<!-- Footer -->
	<footer>
		<div class="container text-center">
			<span>&copy; SILAS <?= date('Y') ?></span>
		</div>
	</footer>

	<!-- Scripts -->
	<script src="<?= base_url('assets_home/') ?>js/jquery-3.7.1.min.js"></script>
	<script src="<?= base_url('assets_home/') ?>js/bootstrap.min.js"></script>
	<script src="<?= base_url('assets_home/') ?>js/script.js"></script>

</body>

</html>