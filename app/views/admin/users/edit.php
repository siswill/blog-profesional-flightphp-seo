<?php $pageTitle = 'Editar Usuario'; $activeMenu = 'users';
$headerAction = '<a href="'.base_url('admin/users').'" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Volver</a>';
?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<div class="row justify-content-center">
<div class="col-lg-6">
<form action="<?= base_url('admin/users/'.$user->id.'/update') ?>" method="POST">
  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <div class="mb-3">
        <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="name" value="<?= e($user->name) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control" name="email" value="<?= e($user->email) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Nueva Contraseña</label>
        <input type="password" class="form-control" name="password" minlength="6" placeholder="Dejar vacío para no cambiar">
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Rol <span class="text-danger">*</span></label>
        <select class="form-select" name="role_id" required>
          <?php foreach ($roles as $r): ?>
          <option value="<?= $r->id ?>" <?= $user->role_id == $r->id ? 'selected' : '' ?>><?= e($r->name) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-check me-2"></i>Actualizar Usuario</button>
    </div>
  </div>
</form>
</div>
</div>

<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>
