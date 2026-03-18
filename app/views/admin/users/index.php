<?php $pageTitle = 'Usuarios'; $activeMenu = 'users';
$headerAction = '<a href="'.base_url('admin/users/create').'" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Nuevo Usuario</a>';
?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr><th>#</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Activo</th><th>Último Login</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td class="small text-muted"><?= $u->id ?></td>
          <td class="fw-semibold"><?= e($u->name) ?></td>
          <td class="small text-muted"><?= e($u->email) ?></td>
          <td><span class="badge bg-info"><?= e($u->role_name) ?></span></td>
          <td>
            <?php if ($u->is_active): ?>
            <span class="badge bg-success">Activo</span>
            <?php else: ?>
            <span class="badge bg-danger">Inactivo</span>
            <?php endif; ?>
          </td>
          <td class="small text-muted"><?= $u->last_login_at ? date('d/m/Y H:i', strtotime($u->last_login_at)) : '—' ?></td>
          <td>
            <div class="d-flex gap-1">
              <a href="<?= base_url('admin/users/'.$u->id.'/edit') ?>" class="btn btn-xs btn-outline-primary"><i class="bi bi-pencil"></i></a>
              <?php if ($u->id != auth()->id): ?>
              <form action="<?= base_url('admin/users/'.$u->id.'/delete') ?>" method="POST" onsubmit="return confirm('¿Eliminar usuario?')">
                <button class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>
