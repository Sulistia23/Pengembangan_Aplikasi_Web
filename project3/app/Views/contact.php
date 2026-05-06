
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Rumah Adat Indonesia - Contact</title>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
</head>

<body>

	<?= $this->include('layouts/navbar'); ?>

	<div class="p-5 mb-4 rounded-3 promo-hero">
		<div class="container py-5">
			<h1 class="display-5 fw-bold promo-hero-title">Contact</h1>
			<p class="lead" style="max-width: 820px; opacity: .95; color: rgba(255,255,255,.95);">
				Sampaikan pertanyaan, masukan, atau ide kolaborasi Anda untuk memperkaya informasi rumah adat Indonesia.
			</p>
			<div class="mt-3 d-flex flex-wrap gap-2">
				<a class="adat-btn" href="<?= base_url('post') ?>">Baca Blog</a>
				<a class="adat-btn" href="mailto:info@rumahadatindonesia.id" style="margin-left:0;">Email Kami</a>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row g-3">
			<div class="col-lg-5">
				<div class="card adat-card h-100">
					<div class="card-body">
						<h5 class="h5">Tiga Jalur Penghubung</h5>
						<p class="text-muted">Pilih sesuai kebutuhan Anda:</p>

						<div class="d-flex gap-3 mb-3">
							<div class="flex-shrink-0" style="width:38px;height:38px;border-radius:12px;background:rgba(46,125,50,0.10);display:flex;align-items:center;justify-content:center;font-weight:800;">1</div>
							<div>
								<strong>Kolaborasi</strong>
								<p class="text-muted mb-0">Pengembangan materi, kunjungan budaya, atau program edukasi.</p>
							</div>
						</div>

						<div class="d-flex gap-3 mb-3">
							<div class="flex-shrink-0" style="width:38px;height:38px;border-radius:12px;background:rgba(46,125,50,0.10);display:flex;align-items:center;justify-content:center;font-weight:800;">2</div>
							<div>
								<strong>Pengajuan Materi</strong>
								<p class="text-muted mb-0">Ide artikel, narasi sejarah, atau informasi detail rumah adat.</p>
							</div>
						</div>

						<div class="d-flex gap-3">
							<div class="flex-shrink-0" style="width:38px;height:38px;border-radius:12px;background:rgba(46,125,50,0.10);display:flex;align-items:center;justify-content:center;font-weight:800;">3</div>
							<div>
								<strong>Pertanyaan Umum</strong>
								<p class="text-muted mb-0">Cara menjelajah blog, definisi istilah, atau topik tertentu.</p>
							</div>
						</div>

						<hr />

						<div class="mb-3">
							<h6 class="h5">Alamat</h6>
							<p class="mb-0">Komunitas Pecinta Rumah Adat Indonesia, Sekretariat: Jalan Budaya No. 7RT 02/RW 05, Kelurahan Cipakuan. Kecamatan Batujajar, Kabupaten Bandung Barat 40781</p>
						</div>
						<div class="mb-3">
							<h6 class="h5">Email</h6>
							<p class="mb-0">Kirim ke <strong>info@rumahadatindonesia.id</strong></p>
						</div>
						<div>
							<h6 class="h5">No. HP</h6>
							<p class="mb-0">Hubungi <strong>+62 812-3456-7890</strong></p>
						</div>
					</div>
				</div>
			</div>

			<div class="col-lg-7">
				<div class="card adat-card h-100">
					<div class="card-body">
						<h5 class="h5">Kirim Pesan</h5>
						<p class="text-muted">Form ini adalah UI contoh. Jika backend belum terhubung, tetap bisa Anda gunakan sebagai placeholder tampilan.</p>

						<form>
							<div class="row g-3">
								<div class="col-md-6">
									<label class="form-label">Nama</label>
									<input type="text" class="form-control" placeholder="Nama Anda" required />
								</div>
								<div class="col-md-6">
									<label class="form-label">Email</label>
									<input type="email" class="form-control" placeholder="nama@email.com" required />
								</div>

								<div class="col-md-12">
									<label class="form-label">Topik</label>
									<select class="form-select" aria-label="Pilih topik">
										<option value="kolaborasi">Kolaborasi</option>
										<option value="materi">Pengajuan Materi</option>
										<option value="pertanyaan">Pertanyaan Umum</option>
									</select>
								</div>

								<div class="col-md-12">
									<label class="form-label">Pesan</label>
									<textarea class="form-control" rows="5" placeholder="Tulis pesan Anda..." required></textarea>
								</div>
							</div>

							<div class="mt-3 d-flex flex-wrap gap-2">
								<button class="adat-btn" type="submit">Kirim</button>
								<a class="adat-btn" href="<?= base_url('faqs') ?>" style="margin-left:0;">Cek FAQ</a>
							</div>
						</form>

						<hr />
						<h6 class="h5">Etika Mengirim Pesan</h6>
						<ul class="text-muted mb-0">
							<li>Gunakan bahasa yang sopan dan jelas.</li>
							<li>Jika mengajukan materi, sertakan sumber/rujukan bila ada.</li>
							<li>Hindari informasi sensitif yang tidak diperlukan.</li>
						</ul>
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

