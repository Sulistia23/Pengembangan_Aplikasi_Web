
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Rumah Adat Indonesia - FAQ</title>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
</head>

<body>

	<?= $this->include('layouts/navbar'); ?>

	<div class="p-5 mb-4 rounded-3 promo-hero">
		<div class="container py-5">
			<h1 class="display-5 fw-bold promo-hero-title">FAQ</h1>
			<p class="lead" style="max-width: 820px; opacity: .95; color: rgba(255,255,255,.95);">
				Jawaban ringkas untuk pertanyaan umum seputar rumah adat dan cara menjelajahi artikel di portal ini.
			</p>
		</div>
	</div>

	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="card adat-card">
					<div class="card-body">
						<h5 class="h5 mb-3">Pertanyaan yang paling sering muncul</h5>

						<div class="accordion" id="faqAccordion">
							<div class="accordion-item">
								<h2 class="accordion-header" id="headingOne">
									<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
										Apa itu rumah adat?
									</button>
								</h2>
								<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
									<div class="accordion-body">
										Rumah adat adalah bentuk hunian tradisional yang lahir dari kebiasaan, pengetahuan lokal, serta kondisi alam di suatu wilayah. Umumnya, rumah adat memiliki ciri arsitektur dan filosofi yang khas.
									</div>
								</div>
							</div>

							<div class="accordion-item">
								<h2 class="accordion-header" id="headingTwo">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
										Kenapa rumah adat bisa berbeda-beda?</
									</button>
								</h2>
								<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
									<div class="accordion-body">
										Perbedaan rumah adat dipengaruhi iklim, bahan bangunan yang tersedia, kondisi tanah/lingkungan, dan cara hidup masyarakat setempat. Jadi, desainnya ikut beradaptasi agar selaras dengan kebutuhan dan alam.
									</div>
								</div>
							</div>

							<div class="accordion-item">
								<h2 class="accordion-header" id="headingThree">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
										Apakah semua rumah adat masih dihuni?
									</button>
								</h2>
								<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
									<div class="accordion-body">
										Tidak selalu. Sebagian rumah adat masih digunakan sesuai fungsi tradisionalnya, sedangkan sebagian lain beralih peran menjadi rumah budaya, situs edukasi, atau rumah adaptasi.
									</div>
								</div>
							</div>

							<div class="accordion-item">
								<h2 class="accordion-header" id="headingFour">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
										Bagaimana cara menjelajah blog?
									</button>
								</h2>
								<div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
									<div class="accordion-body">
										Buka menu <strong>Blog</strong> untuk melihat daftar artikel, lalu klik judul untuk membaca detail. Jika tersedia kategori di halaman blog/home, Anda bisa memfilter untuk fokus pada topik tertentu.
									</div>
								</div>
							</div>

							<div class="accordion-item">
								<h2 class="accordion-header" id="headingFive">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
										Seberapa akurat sumber informasinya?
									</button>
								</h2>
								<div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
									<div class="accordion-body">
										Kami berupaya menyajikan ringkasan berdasarkan pengetahuan umum tentang rumah adat. Untuk kolaborasi materi atau koreksi, gunakan menu <strong>Contact</strong> agar informasi bisa terus diperbaiki dan diperkaya.
									</div>
								</div>
							</div>
						</div>

						<div class="mt-4">
							<a class="adat-btn" href="<?= base_url('post') ?>">Baca Artikel Terbaru</a>
							<a class="adat-btn" href="<?= base_url('contact') ?>" style="margin-left:12px;">Ajukan Koreksi</a>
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



