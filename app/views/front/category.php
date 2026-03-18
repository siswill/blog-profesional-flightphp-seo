<?php $pageTitle = e($cat->name) . ' — Mi Blog'; ?>
<?php require ROOT . '/app/views/partials/header.php'; ?>

<section class="hero">
  <div class="container text-center">
    <h1><i class="bi bi-folder2-open me-2"></i><?= e($cat->name) ?></h1>
    <?php if ($cat->description): ?>
    <p class="lead opacity-75"><?= e($cat->description) ?></p>
    <?php endif; ?>
    <small class="opacity-50"><?= $total ?> publicaciones</small>
  </div>
</section>

<div class="container py-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <?php if (empty($posts)): ?>
        <p class="text-muted">No hay publicaciones en esta categoría.</p>
      <?php else: ?>
      <div class="row g-4">
        <?php foreach ($posts as $post): ?>
        <div class="col-md-6">
          <div class="card h-100">
            <?php if ($post->featured_image): ?>
            <img src="<?= base_url($post->featured_image) ?>" class="card-img-top" alt="<?= e($post->title) ?>">
            <?php else: ?>
            <div style="height:200px;background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:1rem 1rem 0 0;display:flex;align-items:center;justify-content:center;">
              <i class="bi bi-journal-text text-white" style="font-size:3rem;opacity:.5"></i>
            </div>
            <?php endif; ?>
            <div class="card-body d-flex flex-column">
              <h6 class="card-title fw-bold">
                <a href="<?= base_url('post/'.$post->slug) ?>" class="text-decoration-none text-dark stretched-link"><?= e($post->title) ?></a>
              </h6>
              <?php if ($post->excerpt): ?>
              <p class="card-text text-muted small"><?= e(mb_substr($post->excerpt, 0, 100)) ?>...</p>
              <?php endif; ?>
              <div class="mt-auto d-flex align-items-center justify-content-between text-muted small">
                <span><i class="bi bi-person me-1"></i><?= e($post->author_name) ?></span>
                <span><i class="bi bi-eye me-1"></i><?= number_format($post->views) ?></span>
              </div>
              <div class="text-muted small mt-1">
                <i class="bi bi-calendar3 me-1"></i><?= $post->published_at ? date('d M Y', strtotime($post->published_at)) : '' ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <?php if ($pages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <?php for ($i = 1; $i <= $pages; $i++): ?>
          <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= base_url('categoria/'.$cat->slug.'?page='.$i) ?>"><?= $i ?></a>
          </li>
          <?php endfor; ?>
        </ul>
      </nav>
      <?php endif; ?>
      <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
      <div class="sidebar-card">
        <h6><i class="bi bi-grid me-2"></i>Todas las Categorías</h6>
        <?php foreach ($categories as $c): ?>
        <a href="<?= base_url('categoria/'.$c->slug) ?>" class="d-flex justify-content-between align-items-center text-decoration-none py-2 border-bottom <?= $c->id == $cat->id ? 'fw-bold text-primary' : 'text-dark' ?>">
          <span><?= e($c->name) ?></span>
          <span class="badge bg-primary rounded-pill"><?= $c->post_count ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php require ROOT . '/app/views/partials/footer.php'; ?>
