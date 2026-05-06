<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Rumah Adat Indonesia</title>
	<meta name="description" content="Portal informasi rumah adat Nusantara: ragam bentuk, filosofi, dan nilai budaya." />
	<link rel="shortcut icon" type="image/png" href="/favicon.ico">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
</head>
<body>

	<?= $this->include('layouts/navbar'); ?>

	<div class="hero">
		<div class="adat-container">
			<div class="hero-inner">
				<div class="hero-text">
					<h1>Rumah Adat Indonesia</h1>
					<p>Pelajari ragam rumah adat dari berbagai daerah—mulai dari ciri arsitektur, makna filosofi, hingga nilai budaya yang diwariskan turun-temurun.</p>
					<div class="mt-4 hero-actions">
						<a class="adat-btn" href="<?= base_url('post') ?>">Baca Artikel</a>
						<a class="adat-btn" href="<?= base_url('about') ?>">Tentang Portal</a>
					</div>
				</div>

				<div class="hero-media" aria-hidden="true">
					<img src="<?= base_url('uploads/gadang.png') ?>" alt="Contoh rumah adat" class="hero-img" />
				</div>
			</div>
		</div>
	</div>

	<section class="adat-section">
		<div class="adat-container">
			<h2 class="text-center mb-4">Kenapa Harus Belajar Rumah Adat?</h2>
			<div class="row g-3">
				<div class="col-md-4">
					<div class="card adat-card h-100">
						<div class="card-body">
							<h5 class="card-title">Ciri Khas & Material</h5>
							<p class="card-text">Kenali bahan bangunan, struktur, dan detail arsitektur yang membedakan rumah adat.</p>
						</div>
					</div>
				</div>

				<div class="col-md-4">
					<div class="card adat-card h-100">
						<div class="card-body">
							<h5 class="card-title">Filosofi & Simbol</h5>
							<p class="card-text">Pahami makna tata ruang, simbol, dan hubungan manusia dengan alam.</p>
						</div>
					</div>
				</div>

				<div class="col-md-4">
					<div class="card adat-card h-100">
						<div class="card-body">
							<h5 class="card-title">Konteks Budaya</h5>
							<p class="card-text">Pelajari konteks sosial budaya yang membuat rumah adat tetap relevan dari waktu ke waktu.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<div class="container py-4">
		<footer class="pt-3 mt-4 text-muted border-top" style="background:transparent;">
			<div class="container">&copy; <?= Date('Y') ?> Rumah Adat Indonesia</div>
		</footer>
	</div>

	<script src="<?= base_url('js/jquery.min.js') ?>"></script>
	<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
</body>
</html>

