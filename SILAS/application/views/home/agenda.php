<!DOCTYPE html>
<html lang="en" id="home">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Agenda SILAS</title>

	<!-- Google Font & Bootstrap -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
	<link href="<?= base_url('assets_home/') ?>css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets_home/css/style.css') ?>">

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

		.section-title {
			text-align: center;
			margin-top: 60px;
			margin-bottom: 30px;
		}

		.content-box {
			background: #fff;
			border-radius: 12px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
			padding: 30px;
			margin-bottom: 30px;
		}

		.agenda .panel {
			border-radius: 10px;
			box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
			margin-bottom: 25px;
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
				<a class="navbar-brand" href="<?= base_url('Home') ?>">SILAS</a>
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
					<?php if ($user_role == 0): ?>
						<li><a href="<?= base_url('auth/registrasi') ?>">Daftar</a></li>
						<li><a href="<?= base_url('Auth') ?>">Login</a></li>
					<?php elseif ($user_role == 1): ?>
						<li><a href="<?= base_url('admin') ?>">Admin Dashboard</a></li>
						<li><a href="<?= base_url('Auth/logout') ?>">Logout</a></li>
					<?php else: ?>
						<li><a href="<?= base_url('pengguna') ?>">User Dashboard</a></li>
						<li><a href="<?= base_url('Auth/logout') ?>">Logout</a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</nav>

	<!-- Agenda Section -->
	<section class="agenda py-5">
		<div class="container">
			<div class="section-title">
				<h2 class="text-3xl font-bold">Agenda & Kegiatan SILAS</h2>
				<hr style="width: 80px; border-top: 2px solid #000; margin-top: 10px;">
			</div>

			<!-- Informasi Umum Kegiatan -->
			<div class="row mb-4">
				<div class="col-md-10 col-md-offset-1">
					<div class="content-box">
						<h4 class="text-center"><strong>Informasi Umum Kegiatan</strong></h4>
						<hr style="width: 60px; border-top: 1px solid #000;">
						<?php
						$ada_deskripsi_khusus = false;
						foreach ($agenda as $item) {
							if (
								empty($item->nama_kegiatan) &&
								empty($item->tanggal) &&
								empty($item->lokasi) &&
								!empty($item->deskripsi)
							) {
								echo '<p>' . nl2br(htmlspecialchars($item->deskripsi)) . '</p>';
								$ada_deskripsi_khusus = true;
							}
						}
						if (!$ada_deskripsi_khusus) {
							echo '<p class="text-center">Belum ada informasi umum kegiatan.</p>';
						}
						?>
					</div>
				</div>
			</div>

			<!-- Daftar Agenda -->
			<div class="row">
				<?php foreach ($agenda as $item): ?>
					<?php if (!empty($item->nama_kegiatan) || !empty($item->tanggal) || !empty($item->lokasi)): ?>
						<div class="col-md-6">
							<div class="panel panel-default">
								<div class="panel-body p-4">
									<h4 class="font-weight-bold mb-3"><strong>Nama Kegiatan:</strong>
										<?= htmlspecialchars($item->nama_kegiatan ?? '-'); ?></h4>
									<ul>
										<li><strong>Tanggal:</strong>
											<?= $item->tanggal ? date('d-m-Y', strtotime($item->tanggal)) : '-'; ?></li>
										<li><strong>Lokasi:</strong>
											<?= htmlspecialchars($item->lokasi ?? '-'); ?></li>
										<li><strong>Deskripsi:</strong>
											<?= nl2br(htmlspecialchars($item->deskripsi ?? '-')); ?></li>
									</ul>
								</div>
							</div>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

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