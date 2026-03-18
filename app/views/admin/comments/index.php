<?php $pageTitle = 'Comentarios'; $activeMenu = 'comments'; ?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr><th>Autor</th><th>Comentario</th><th>Post</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr>
        </thead>
        <tbody>
          <?php foreach ($comments as $c): ?>
          <tr>
            <td>
              <div class="fw-semibold small"><?= e($c->name ?? 'Anónimo') ?></div>
              <div class="text-muted" style="font-size:.75rem"><?= e($c->email ?? '') ?></div>
            </td>
            <td class="small"><?= e(mb_substr($c->content, 0, 80)) ?><?= strlen($c->content) > 80 ? '...' : '' ?></td>
            <td class="small"><a href="<?= base_url('post/'.$c->post_slug) ?>" target="_blank"><?= e(mb_substr($c->post_title, 0, 30)) ?></a></td>
            <td>
              <?php $colors = ['pending'=>'warning','approved'=>'success','spam'=>'danger']; ?>
              <span class="badge bg-<?= $colors[$c->status] ?>"><?= $c->status ?></span>
            </td>
            <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($c->created_at)) ?></td>
            <td>
              <div class="d-flex gap-1">
                <?php if ($c->status !== 'approved'): ?>
                <form action="<?= base_url('admin/comments/'.$c->id.'/approve') ?>" method="POST">
                  <button class="btn btn-xs btn-success" title="Aprobar"><i class="bi bi-check-lg"></i></button>
                </form>
                <?php endif; ?>
                <form action="<?= base_url('admin/comments/'.$c->id.'/delete') ?>" method="POST" onsubmit="return confirm('¿Eliminar?')">
                  <button class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>
