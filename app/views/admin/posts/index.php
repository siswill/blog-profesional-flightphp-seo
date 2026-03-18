<?php $pageTitle = 'Posts'; $activeMenu = 'posts';
$headerAction = '<a href="'.base_url('admin/posts/create').'" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Nuevo Post</a>';
?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0" id="postsTable">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Título</th>
            <th>Categoría</th>
            <th>Autor</th>
            <th>Estado</th>
            <th>Vistas</th>
            <th>Fecha</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($posts as $p): ?>
          <tr>
            <td class="small text-muted"><?= $p->id ?></td>
            <td>
              <div class="fw-semibold"><?= e(mb_substr($p->title, 0, 50)) ?><?= strlen($p->title) > 50 ? '...' : '' ?></div>
              <div class="small text-muted"><?= e($p->slug) ?></div>
            </td>
            <td class="small"><?= e($p->cat_name) ?></td>
            <td class="small"><?= e($p->author_name) ?></td>
            <td>
              <span class="badge badge-status-<?= $p->status ?>"><?= $p->status === 'published' ? 'Publicado' : 'Borrador' ?></span>
            </td>
            <td class="small"><?= number_format($p->views) ?></td>
            <td class="small text-muted"><?= date('d/m/Y', strtotime($p->created_at)) ?></td>
            <td>
              <div class="d-flex gap-1">
                <a href="<?= base_url('post/'.$p->slug) ?>" target="_blank" class="btn btn-xs btn-outline-secondary" title="Ver"><i class="bi bi-eye"></i></a>
                <a href="<?= base_url('admin/posts/'.$p->id.'/edit') ?>" class="btn btn-xs btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                <form action="<?= base_url('admin/posts/'.$p->id.'/delete') ?>" method="POST" onsubmit="return confirm('¿Eliminar post?')">
                  <button class="btn btn-xs btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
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

<?php $extraScripts = <<<'HTML'
<script>
// Simple table filter
document.addEventListener('DOMContentLoaded', function() {
  const table = document.getElementById('postsTable');
  const input = document.createElement('input');
  input.className = 'form-control form-control-sm mb-3';
  input.placeholder = 'Buscar posts...';
  table.parentElement.parentElement.insertBefore(input, table.parentElement);
  input.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    table.querySelectorAll('tbody tr').forEach(r => {
      r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
});
</script>
HTML; ?>
<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>
