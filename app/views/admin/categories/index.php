<?php $pageTitle = 'Categorías'; $activeMenu = 'categories';
$headerAction = '<a href="'.base_url('admin/categories/create').'" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Nueva Categoría</a>';
?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr><th>#</th><th>Nombre</th><th>Slug</th><th>Padre</th><th>Posts</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
        <tr>
          <td class="small text-muted"><?= $cat->id ?></td>
          <td class="fw-semibold"><?= e($cat->name) ?></td>
          <td class="small text-muted"><?= e($cat->slug) ?></td>
          <td class="small"><?= e($cat->parent_name ?? '—') ?></td>
          <td><span class="badge bg-primary rounded-pill"><?= $cat->post_count ?></span></td>
          <td>
            <div class="d-flex gap-1">
              <a href="<?= base_url('categoria/'.$cat->slug) ?>" target="_blank" class="btn btn-xs btn-outline-secondary" title="Ver"><i class="bi bi-eye"></i></a>
              <a href="<?= base_url('admin/categories/'.$cat->id.'/edit') ?>" class="btn btn-xs btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
              <form action="<?= base_url('admin/categories/'.$cat->id.'/delete') ?>" method="POST" onsubmit="return confirm('¿Eliminar categoría?')">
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

<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>
