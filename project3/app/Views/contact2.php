
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Rumah Adat Indonesia</title>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
</head>

<body>

	<?= $this->include('layouts/navbar'); ?>

	<div class="container py-5">
		<h1 class="display-5 fw-bold mb-3">Contact</h1>
		<p class="text-muted">Kirim pertanyaan atau saran terkait konten rumah adat.</p>
	</div>

	<div class="container">
		<div class="row">
			<div class="col-md-12 mb-3">
				<div class="card">
					<div class="card-body">
						<h5 class="h5">Alamat</h5>
						<p>Alamat kantor/komunitas dapat Anda tambahkan di sini.</p>
					</div>
				</div>
			</div>

			<div class="col-md-12 mb-3">
				<div class="card">
					<div class="card-body">
						<h5 class="h5">Email</h5>
						<p>Kirim email ke <strong>info@rumahadatindonesia.id</strong> (silakan sesuaikan).</p>
					</div>
				</div>
			</div>

			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<h5 class="h5">No. HP</h5>
						<p>Untuk komunikasi cepat hubungi <strong>+62 812-3456-7890</strong> (silakan sesuaikan).</p>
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

