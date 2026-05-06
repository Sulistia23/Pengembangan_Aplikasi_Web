<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Rumah Adat Indonesia - Blog</title>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
	<link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />
</head>

<body>

	<?= $this->include('layouts/navbar'); ?>

	<div class="p-5 mb-4 rounded-3 promo-hero">
		<div class="container py-5">
			<h1 class="display-5 fw-bold promo-hero-title">Blog</h1>
			<p class="lead" style="max-width: 820px; opacity: .95; color: rgba(255,255,255,.95);">
				Ruang baca untuk mengenali <strong>ciri khas</strong>, <strong>filosofi</strong>, dan <strong>konteks budaya</strong> rumah adat dari berbagai daerah.
			</p>
			<div class="mt-3 d-flex flex-wrap gap-2">
				<a class="adat-btn" href="<?= base_url('faqs') ?>">Lihat FAQ</a>
				<a class="adat-btn" href="#daftar-artikel" style="margin-left:0;">Lompat ke Artikel</a>
			</div>
		</div>
	</div>

	<div class="container" id="daftar-artikel">
		<div class="row g-3 align-items-start">
			<div class="col-lg-8">
				<div class="d-flex flex-wrap gap-2 mb-3">
					<span class="badge text-bg-success" style="border-radius:999px; padding:10px 14px;">Total Artikel: <?= count($posts ?? []) ?></span>
					<span class="badge text-bg-light" style="border-radius:999px; padding:10px 14px; color:#1f2937; border:1px solid rgba(0,0,0,0.06);">
						Tips: klik judul untuk membaca detail.
					</span>
				</div>

				<?php foreach (($posts ?? []) as $post) : 
					$title = $post['title'] ?? 'Untitled';
					$slug = $post['slug'] ?? '';
					$content = $post['content'] ?? '';
					$category = $post['category'] ?? null;
					$author = $post['author'] ?? null;
					$createdAt = $post['created_at'] ?? null;
					$wordCount = str_word_count(strip_tags($content));
					$readTime = max(1, (int) round($wordCount / 180));
					$excerpt = mb_substr(strip_tags($content), 0, 180);
					?>
					<div class="col-md-12 my-2 card" style="border:0;">
						<div class="card adat-card">
							<div class="card-body">
								<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
									<div class="d-flex align-items-center gap-2 flex-wrap">
										<?php if ($category) : ?>
											<span class="badge text-bg-success" style="border-radius:999px;">#<?= htmlspecialchars($category) ?></span>
										<?php endif; ?>
										<span class="text-muted">⏱ <?= $readTime ?> menit baca</span>
									</div>

									<?php if ($createdAt) : ?>
										<span class="text-muted"><?= htmlspecialchars($createdAt) ?></span>
									<?php endif; ?>
								</div>

								<h5 class="h5 mb-2">
									<a href="/post/<?= htmlspecialchars($slug) ?>"><?= htmlspecialchars($title) ?></a>
								</h5>
								<p class="mb-3 text-muted" style="line-height:1.6;">
									<?= htmlspecialchars($excerpt) ?><?= mb_strlen(strip_tags($content)) > 180 ? '…' : '' ?>
								</p>

								<div class="d-flex flex-wrap gap-2">
									<a class="adat-btn" href="/post/<?= htmlspecialchars($slug) ?>">Baca</a>
									<a class="adat-btn" href="<?= base_url('contact') ?>" style="background: rgba(46,125,50,0.15); border-color: rgba(46,125,50,0.25); color: var(--brand-green); box-shadow:none;" onmouseover="this.style.background='rgba(46,125,50,0.25)'" onmouseout="this.style.background='rgba(46,125,50,0.15)'">Koreksi / Tanya</a>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach ?>
			</div>

			<div class="col-lg-4">
				<div class="card adat-card position-sticky" style="top:80px;">
					<div class="card-body">
						<h5 class="h5 mb-3">Rute Cepat</h5>
						<p class="text-muted mb-3">Pilih rute belajar sesuai mood Anda:</p>

						<div class="d-grid gap-2">
							<a class="adat-btn" href="<?= base_url('about') ?>">Kenali Portal</a>
							<a class="adat-btn" href="<?= base_url('faqs') ?>">FAQ: Dasar Rumah Adat</a>
							<a class="adat-btn" href="<?= base_url('contact') ?>">Kirim Pertanyaan</a>
						</div>

						<hr />
						<h6 class="h5">Cara membaca artikel</h6>
						<ol class="text-muted mb-0">
							<li class="mb-2">Lihat badge kategori (jika tersedia).</li>
							<li class="mb-2">Perhatikan alur: bentuk → material → filosofi → konteks.</li>
							<li class="mb-0">Simpan ide yang ingin Anda diskusikan lewat Contact.</li>
						</ol>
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
