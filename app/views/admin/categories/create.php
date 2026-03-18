<?php $pageTitle = 'Nueva Categoría'; $activeMenu = 'categories';
$headerAction = '<a href="'.base_url('admin/categories').'" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Volver</a>';
?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<div class="row justify-content-center">
<div class="col-lg-7">
<form action="<?= base_url('admin/categories/store') ?>" method="POST">
  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <div class="mb-3">
        <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="name" id="catName" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Slug</label>
        <input type="text" class="form-control" name="slug" id="catSlug" placeholder="se-genera-automatico">
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Descripción</label>
        <textarea class="form-control" name="description" rows="3"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Categoría Padre</label>
        <select class="form-select" name="parent_id">
          <option value="">Ninguna (categoría raíz)</option>
          <?php foreach ($parents as $p): ?>
          <option value="<?= $p->id ?>"><?= e($p->name) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-check me-2"></i>Guardar</button>
    </div>
  </div>
</form>
</div>
</div>

<?php $extraScripts = '<script>
document.getElementById("catName").addEventListener("input", function(){
  const s = document.getElementById("catSlug");
  if(!s.dataset.manual) s.value = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g,"").replace(/[\s-]+/g,"-");
});
document.getElementById("catSlug").addEventListener("input", function(){ this.dataset.manual="1"; });
</script>'; ?>
<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>
