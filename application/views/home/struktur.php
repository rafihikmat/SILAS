<!DOCTYPE html>
<html lang="en" id="home">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Struktur Kepengurusan | SILAS</title>

	<!-- Google Font & Bootstrap -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
	<link href="<?= base_url('assets_home/') ?>css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets_home/css/style.css') ?>">


	<style>
		.structure-img {
			margin-left: 0;
			margin-bottom: 15px;
		}

		.structure-img {
			width: 100px;
			height: 100px;
			object-fit: cover;
			border-radius: 10px;
			margin-left: 20px;
		}


		.card-structure img {
			border: 2px solid #ccc;
		}

		body {
			font-family: 'Poppins', sans-serif;
			background-color: #f8f9fa;
			color: #333;
			padding-top: 80px;
		}

		.navbar {
			background-color: #ffdb39;
			border: none;
			border-radius: 0;
			margin-bottom: 0;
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
			margin-top: 40px;
			margin-bottom: 30px;
		}

		.card-structure {
			background-color: #fff;
			border-radius: 12px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
			padding: 25px;
			margin-bottom: 30px;
			min-height: 200px;
		}

		.card-structure ul {
			padding-left: 0;
			list-style-type: none;
		}

		.card-structure ul li::before {
			content: "📌 ";
			margin-right: 5px;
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

	<!-- Struktur -->
	<div class="container">
		<div class="section-title">
			<h2>Struktur Kepengurusan SILAS 2025</h2>
			<hr style="width: 80px; border-top: 2px solid #000;">
		</div>

		<div class="row">
			<?php if (!empty($struktur)): ?>
				<?php foreach ($struktur as $pengurus): ?>
					<div class="col-md-6">

						<div class="card-structure">
							<div class="d-flex justify-content-between align-items-center flex-wrap">
								<div class="flex-grow-1 pr-3">
									<ul class="mb-0">
										<li><strong>Nama:</strong> <?= $pengurus['nama'] ?></li>
										<li><strong>Jabatan:</strong> <?= $pengurus['jabatan'] ?></li>
										<?php if (!empty($pengurus['divisi'])): ?>
											<li><strong>Divisi:</strong> <?= $pengurus['divisi'] ?></li>
										<?php endif; ?>
									</ul>
								</div>
								<div>
									<?php if (!empty($pengurus['foto'])): ?>
										<img src="<?= base_url('uploads/foto_pengurus/' . $pengurus['foto']) ?>"
											alt="Foto <?= $pengurus['nama'] ?>" class="img-thumbnail structure-img">
									<?php else: ?>
										<img src="<?= base_url('assets/img/default.jpg') ?>" alt="Default"
											class="img-thumbnail structure-img">
									<?php endif; ?>
								</div>
							</div>
						</div>



					</div>
				<?php endforeach; ?>
			<?php else: ?>
				<div class="col-12">
					<p class="text-center">Belum ada data kepengurusan yang tersedia.</p>
				</div>
			<?php endif; ?>
		</div>
	</div>


	<!-- Footer -->
	<footer>
		<div class="container text-center">
			<span>&copy; <?= date('Y') ?> SILAS</span>
		</div>
	</footer>

	<!-- Scripts -->
	<script src="<?= base_url('assets_home/') ?>js/jquery-3.7.1.min.js"></script>
	<script src="<?= base_url('assets_home/') ?>js/bootstrap.min.js"></script>
	<script src="<?= base_url('assets_home/') ?>js/script.js"></script>

</body>

</html>