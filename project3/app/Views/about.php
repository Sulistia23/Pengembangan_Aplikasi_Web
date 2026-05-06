<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Rumah Adat Indonesia - About</title>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
</head>

<body>

	<?= $this->include('layouts/navbar'); ?>

	<div class="p-5 mb-4 rounded-3 promo-hero">
		<div class="container py-5">
			<h1 class="display-5 fw-bold promo-hero-title">About</h1>
			<p class="lead" style="max-width: 820px; opacity: .95; color: rgba(255,255,255,.95);">
				Portal edukasi ragam rumah adat Nusantara—membantu Anda mengenali ciri khas, filosofi, serta nilai budaya yang diwariskan lintas generasi.
			</p>
			<div class="mt-3">
				<a class="adat-btn" href="<?= base_url('post') ?>">Mulai Baca Blog</a>
				<a class="adat-btn" href="<?= base_url('contact') ?>" style="margin-left:12px;">Kolaborasi</a>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row g-3">
			<div class="col-md-12">
				<div class="card adat-card h-100">
					<div class="card-body">
						<h5 class="h5">Siapa Kami</h5>
						<p class="mb-0">
							Rumah Adat Indonesia dibangun sebagai ruang belajar: menyederhanakan pengetahuan arsitektur tradisional menjadi cerita yang mudah dipahami.
							Di setiap artikel, Anda akan menemukan hubungan antara bentuk bangunan, konteks budaya, dan kehidupan masyarakatnya.
						</p>
					</div>
				</div>
			</div>

			<div class="col-md-6">
				<div class="card adat-card h-100">
					<div class="card-body">
						<h5 class="h5">Nilai yang Anda Bawa Pulang</h5>
						<ul class="mt-2 mb-0">
							<li class="mb-2">Cara membaca simbol & tata ruang—tanpa harus “jadi ahli”.</li>
							<li class="mb-2">Pemahaman kenapa rumah adat berbeda-beda (iklim, bahan, dan kebutuhan sosial).</li>
							<li class="mb-0">Kesadaran bahwa rumah adat adalah identitas budaya yang hidup.</li>
						</ul>
					</div>
				</div>
			</div>

			<div class="col-md-6">
				<div class="card adat-card h-100">
					<div class="card-body">
						<h5 class="h5">Peta Konsep Rumah Adat (Quick Map)</h5>
						<p class="text-muted mb-3">Baca seperti alur cerita:</p>
						<ol class="mb-0">
							<li class="mb-2"><strong>Bentuk</strong> bangunan dan elemen khas</li>
							<li class="mb-2"><strong>Bahan</strong> serta teknik yang digunakan</li>
							<li class="mb-2"><strong>Filosofi</strong> di balik simbol & tata ruang</li>
							<li class="mb-0"><strong>Budaya</strong> yang membuatnya tetap relevan</li>
						</ol>
					</div>
				</div>
			</div>

			<div class="col-md-12">
				<div class="card adat-card h-100">
					<div class="card-body">
						<h5 class="h5">Sudut Budaya</h5>
						<p class="text-muted mb-3">Tiga “kunci” untuk membuka artikel secara lebih dalam:</p>
						<div class="row g-3">
							<div class="col-md-4">
								<div class="p-3" style="background: rgba(46,125,50,0.06); border-radius: 14px; height: 100%;">
									<strong>Simbol</strong>
									<p class="mb-0 text-muted">Makna, pola, dan “aturan tak tertulis” pada detail tertentu.</p>
								</div>
							</div>
							<div class="col-md-4">
								<div class="p-3" style="background: rgba(46,125,50,0.06); border-radius: 14px; height: 100%;">
									<strong>Material</strong>
									<p class="mb-0 text-muted">Hubungan ketersediaan alam dengan teknologi dan estetika.</p>
								</div>
							</div>
							<div class="col-md-4">
								<div class="p-3" style="background: rgba(46,125,50,0.06); border-radius: 14px; height: 100%;">
									<strong>Tata Ruang</strong>
									<p class="mb-0 text-muted">Cara ruang membentuk kebersamaan, ritme, dan aktivitas.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="container py-4">
		<footer class="pt-3 mt-4 text-muted border-top">
			<div class="container">&copy; <?= Date('Y') ?> Rumah Adat Indonesia</div>
		</footer>
	</div>

	<script src="<?= base_url('js/jquery.min.js') ?>"></script>
	<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>

</body>

</html>
