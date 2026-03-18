<?php $pageTitle = 'Dashboard'; $activeMenu = 'dashboard'; ?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<!-- Stat Cards — 4 por fila en escritorio -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-primary text-white">
      <div class="card-body">
        <div><div class="stat-value"><?= $stats['posts'] ?></div><div class="stat-label">Total Posts</div></div>
        <i class="bi bi-file-earmark-text stat-icon"></i>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-success text-white">
      <div class="card-body">
        <div><div class="stat-value"><?= $stats['published'] ?></div><div class="stat-label">Publicados</div></div>
        <i class="bi bi-check-circle stat-icon"></i>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-warning text-white">
      <div class="card-body">
        <div><div class="stat-value"><?= $stats['comments'] ?></div><div class="stat-label">Comentarios</div></div>
        <i class="bi bi-chat-dots stat-icon"></i>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-info text-white">
      <div class="card-body">
        <div><div class="stat-value"><?= $stats['users'] ?></div><div class="stat-label">Usuarios</div></div>
        <i class="bi bi-people stat-icon"></i>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card stat-card text-white" style="background:#ef4444">
      <div class="card-body">
        <div><div class="stat-value"><?= number_format($stats['views']) ?></div><div class="stat-label">Vistas Totales</div></div>
        <i class="bi bi-eye stat-icon"></i>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-secondary text-white">
      <div class="card-body">
        <div><div class="stat-value"><?= $stats['media'] ?></div><div class="stat-label">Archivos Media</div></div>
        <i class="bi bi-images stat-icon"></i>
      </div>
    </div>
  </div>
  <!-- Quick action cards -->
  <div class="col-6 col-md-3">
    <a href="<?= base_url('admin/posts/create') ?>" class="card stat-card text-decoration-none" style="background:#f0f9ff;border:2px dashed #bae6fd!important">
      <div class="card-body">
        <div><div class="stat-value text-primary" style="font-size:1.4rem">+</div><div class="stat-label text-primary fw-semibold">Nuevo Post</div></div>
        <i class="bi bi-plus-circle stat-icon text-primary" style="opacity:.3"></i>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-3">
    <a href="<?= base_url('admin/media') ?>" class="card stat-card text-decoration-none" style="background:#f0fdf4;border:2px dashed #bbf7d0!important">
      <div class="card-body">
        <div><div class="stat-value text-success" style="font-size:1.4rem"><i class="bi bi-upload" style="font-size:1.2rem"></i></div><div class="stat-label text-success fw-semibold">Subir Media</div></div>
        <i class="bi bi-cloud-upload stat-icon text-success" style="opacity:.25"></i>
      </div>
    </a>
  </div>
</div>

<!-- Tables row -->
<div class="row g-4">
  <!-- Recent Posts -->
  <div class="col-lg-7">
    <div class="card admin-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Últimos Posts</h6>
        <a href="<?= base_url('admin/posts/create') ?>" class="btn btn-sm btn-primary">
          <i class="bi bi-plus me-1"></i>Nuevo
        </a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr><th>Título</th><th>Categoría</th><th>Autor</th><th>Estado</th></tr>
            </thead>
            <tbody>
              <?php foreach ($recent_posts as $p): ?>
              <tr>
                <td>
                  <a href="<?= base_url('admin/posts/'.$p->id.'/edit') ?>" class="text-decoration-none fw-semibold text-dark">
                    <?= e(mb_substr($p->title, 0, 38)) ?><?= mb_strlen($p->title)>38?'…':'' ?>
                  </a>
                </td>
                <td><span class="text-muted small"><?= e($p->cat_name) ?></span></td>
                <td><span class="text-muted small"><?= e($p->author_name) ?></span></td>
                <td><span class="badge badge-status-<?= $p->status ?>"><?= $p->status==='published'?'Publicado':'Borrador' ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Pending Comments -->
  <div class="col-lg-5">
    <div class="card admin-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-chat-dots me-2 text-warning"></i>Comentarios Pendientes</h6>
        <a href="<?= base_url('admin/comments') ?>" class="btn btn-sm btn-outline-secondary">Ver todos</a>
      </div>
      <div class="card-body p-0">
        <?php if (empty($recent_comments)): ?>
          <p class="text-muted text-center py-4 small mb-0"><i class="bi bi-check-circle text-success me-1"></i>Sin pendientes</p>
        <?php else: ?>
        <ul class="list-group list-group-flush">
          <?php foreach ($recent_comments as $c): ?>
          <li class="list-group-item px-3 py-2">
            <div class="d-flex justify-content-between align-items-start">
              <div class="me-2" style="min-width:0">
                <div class="fw-semibold small"><?= e($c->name) ?></div>
                <p class="mb-0 text-muted small text-truncate"><?= e($c->content) ?></p>
                <span class="text-muted" style="font-size:.7rem">en: <?= e(mb_substr($c->post_title,0,30)) ?></span>
              </div>
              <div class="d-flex gap-1 flex-shrink-0">
                <form action="<?= base_url('admin/comments/'.$c->id.'/approve') ?>" method="POST">
                  <button class="btn btn-xs btn-success" title="Aprobar"><i class="bi bi-check-lg"></i></button>
                </form>
                <form action="<?= base_url('admin/comments/'.$c->id.'/delete') ?>" method="POST" onsubmit="return confirm('¿Eliminar?')">
                  <button class="btn btn-xs btn-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>