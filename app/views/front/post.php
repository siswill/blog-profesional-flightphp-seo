<?php $pageTitle = e($post->meta_title ?: $post->title) . ' — Mi Blog'; ?>
<?php $metaDesc = e($post->meta_description ?: $post->excerpt); ?>
<?php require ROOT . '/app/views/partials/header.php'; ?>

<div class="container py-5">
  <div class="row g-4">
    <!-- Article -->
    <div class="col-lg-8">
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item"><a href="<?= base_url() ?>">Inicio</a></li>
          <li class="breadcrumb-item"><a href="<?= base_url('categoria/'.$post->cat_slug) ?>"><?= e($post->cat_name) ?></a></li>
          <li class="breadcrumb-item active"><?= e(mb_substr($post->title, 0, 40)) ?>...</li>
        </ol>
      </nav>

      <article class="bg-white rounded-4 shadow-sm p-4 p-md-5">
        <a href="<?= base_url('categoria/'.$post->cat_slug) ?>" class="badge badge-cat text-decoration-none mb-3"><?= e($post->cat_name) ?></a>
        <h1 class="fw-bold mb-3" style="font-size:2rem;color:#1e293b"><?= e($post->title) ?></h1>

        <div class="d-flex align-items-center gap-3 text-muted small mb-4">
          <span><i class="bi bi-person-circle me-1"></i><?= e($post->author_name) ?></span>
          <span><i class="bi bi-calendar3 me-1"></i><?= $post->published_at ? date('d M Y', strtotime($post->published_at)) : '' ?></span>
          <span><i class="bi bi-eye me-1"></i><?= number_format($post->views) ?> vistas</span>
          <span><i class="bi bi-chat me-1"></i><?= count($comments) ?> comentarios</span>
        </div>

        <?php if ($post->featured_image): ?>
        <img src="<?= base_url($post->featured_image) ?>" alt="<?= e($post->title) ?>" class="img-fluid rounded-3 mb-4 w-100" style="max-height:450px;object-fit:cover;">
        <?php endif; ?>

        <?php if ($post->excerpt): ?>
        <p class="lead text-muted border-start border-primary border-4 ps-3 mb-4"><?= e($post->excerpt) ?></p>
        <?php endif; ?>

        <div class="post-content">
          <?= $post->content ?>
        </div>

        <!-- Tags -->
        <?php if (!empty($tags)): ?>
        <div class="mt-4 pt-3 border-top">
          <span class="text-muted small me-2"><i class="bi bi-tags me-1"></i>Tags:</span>
          <?php foreach ($tags as $tag): ?>
          <span class="badge" style="background:#e2e8f0;color:#475569;border-radius:2rem;margin:2px"><?= e($tag->name) ?></span>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Share -->
        <div class="mt-4 pt-3 border-top d-flex gap-2">
          <span class="text-muted small me-2 align-self-center">Compartir:</span>
          <a href="https://twitter.com/intent/tweet?text=<?= urlencode($post->title) ?>&url=<?= urlencode(base_url('post/'.$post->slug)) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-twitter-x"></i></a>
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(base_url('post/'.$post->slug)) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-facebook"></i></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(base_url('post/'.$post->slug)) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-linkedin"></i></a>
        </div>
      </article>

      <!-- Related Posts -->
      <?php if (!empty($related)): ?>
      <div class="mt-4">
        <h5 class="fw-bold mb-3">Posts Relacionados</h5>
        <div class="row g-3">
          <?php foreach ($related as $r): ?>
          <div class="col-md-4">
            <div class="card h-100">
              <?php if ($r->featured_image): ?>
              <img src="<?= base_url($r->featured_image) ?>" class="card-img-top" alt="" style="height:120px;object-fit:cover;">
              <?php endif; ?>
              <div class="card-body p-3">
                <h6 class="card-title small fw-bold">
                  <a href="<?= base_url('post/'.$r->slug) ?>" class="text-decoration-none text-dark stretched-link"><?= e($r->title) ?></a>
                </h6>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- Comments -->
      <div class="mt-4 bg-white rounded-4 shadow-sm p-4">
        <h5 class="fw-bold mb-4"><i class="bi bi-chat-dots me-2"></i>Comentarios (<?= count($comments) ?>)</h5>

        <?php if ($flash): ?>
        <div class="alert alert-success"><?= e($flash) ?></div>
        <?php endif; ?>

        <?php foreach ($comments as $c): ?>
        <div class="d-flex gap-3 mb-4 pb-3 border-bottom">
          <div class="avatar-sm flex-shrink-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold">
            <?= mb_strtoupper(mb_substr($c->name ?? 'A', 0, 1)) ?>
          </div>
          <div>
            <div class="fw-bold"><?= e($c->name ?? 'Anónimo') ?> <span class="text-muted small fw-normal"><?= date('d M Y', strtotime($c->created_at)) ?></span></div>
            <p class="mb-0 text-muted"><?= e($c->content) ?></p>
          </div>
        </div>
        <?php endforeach; ?>

        <!-- Comment Form -->
        <h6 class="fw-bold mt-4 mb-3">Dejar un Comentario</h6>
        <form action="<?= base_url('post/'.$post->slug.'/comment') ?>" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" class="form-control" name="name" placeholder="Tu nombre" required>
            </div>
            <div class="col-md-6">
              <input type="email" class="form-control" name="email" placeholder="Tu email" required>
            </div>
            <div class="col-12">
              <textarea class="form-control" name="content" rows="4" placeholder="Escribe tu comentario..." required></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-primary"><i class="bi bi-send me-2"></i>Enviar Comentario</button>
            </div>
          </div>
        </form>
      </div>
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

      <?php if (!empty($tags)): ?>
      <div class="sidebar-card">
        <h6><i class="bi bi-tags me-2"></i>Tags</h6>
        <div class="tag-cloud">
          <?php foreach ($tags as $tag): ?>
          <span class="badge"><?= e($tag->name) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require ROOT . '/app/views/partials/footer.php'; ?>
