<?= $this->include('layouts/header'); ?>

<h1 style="text-align:center;margin-top:30px;">
  Jelajahi Rumah Adat Indonesia
</h1>

<div style="padding:30px;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">

<?php foreach($posts as $post): ?>
  <div style="background:white;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);overflow:hidden;">
    
    <img src="/img/<?= $post['image']; ?>" style="width:100%;height:200px;object-fit:cover;">

    <div style="padding:15px;">
      <h3><?= $post['title']; ?></h3>
      <small><?= $post['location']; ?></small>

      <p><?= substr($post['content'],0,100); ?>...</p>

      <a href="/post/<?= $post['id']; ?>" 
         style="display:inline-block;margin-top:10px;padding:8px 12px;background:#2e7d32;color:white;text-decoration:none;border-radius:5px;">
        Baca Selengkapnya
      </a>
    </div>

  </div>
<?php endforeach; ?>

</div>

<?= $this->include('layouts/footer'); ?>