<?php $pageTitle = 'Inicio — Mi Blog'; ?>
<?php require ROOT . '/app/views/partials/header.php'; ?>

<!-- Hero -->
<section class="hero">
  <div class="container text-center">
    <h1><i class="bi bi-stars me-2"></i>Bienvenido al Blog</h1>
    <p class="lead opacity-75">Artículos, tutoriales y mucho más</p>
  </div>
</section>

<!-- Categorías en Grid -->
<?php if (!empty($categories)): ?>
<section class="py-4 bg-white border-bottom">
  <div class="container">
    <h5 class="fw-bold mb-3">Explorar Categorías</h5>
    <div class="row g-3">
      <?php foreach ($categories as $cat): ?>
      <div class="col-6 col-md-3 col-lg-2">
        <a href="<?= base_url('categoria/'.$cat->slug) ?>" class="cat-grid-card">
          <div class="fw-bold"><?= e($cat->name) ?></div>
          <div class="count"><?= $cat->post_count ?> posts</div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Posts Grid -->
<div class="container py-5">
  <div class="row g-4">
    <!-- Posts -->
    <div class="col-lg-8">
      <h5 class="fw-bold mb-4">Últimas Publicaciones</h5>
      <?php if (empty($posts)): ?>
        <p class="text-muted">No hay publicaciones aún.</p>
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
              <div class="mb-2">
                <a href="<?= base_url('categoria/'.$post->cat_slug) ?>" class="badge badge-cat text-decoration-none"><?= e($post->cat_name) ?></a>
              </div>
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

      <!-- Pagination -->
      <?php if ($pages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <?php for ($i = 1; $i <= $pages; $i++): ?>
          <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= base_url('?page='.$i) ?>"><?= $i ?></a>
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
        <h6><i class="bi bi-grid me-2"></i>Categorías</h6>
        <?php foreach ($categories as $cat): ?>
        <a href="<?= base_url('categoria/'.$cat->slug) ?>" class="d-flex justify-content-between align-items-center text-decoration-none text-dark py-2 border-bottom">
          <span><?= e($cat->name) ?></span>
          <span class="badge bg-primary rounded-pill"><?= $cat->post_count ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php require ROOT . '/app/views/partials/footer.php'; ?>
