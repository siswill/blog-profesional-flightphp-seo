<?php $pageTitle = 'Media'; $activeMenu = 'media'; ?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<?php if ($flash): ?>
<div class="alert alert-success mb-3"><i class="bi bi-check-circle me-2"></i><?= e($flash) ?></div>
<?php endif; ?>

<!-- Upload Form -->
<div class="card border-0 shadow-sm mb-4">
  <div class="card-header bg-white border-0">
    <h6 class="mb-0 fw-bold"><i class="bi bi-cloud-upload me-2 text-primary"></i>Subir Archivo</h6>
  </div>
  <div class="card-body">
    <form action="<?= base_url('admin/media/upload') ?>" method="POST" enctype="multipart/form-data">
      <div class="row g-3 align-items-end">
        <div class="col-md-5">
          <label class="form-label small fw-semibold">Archivo</label>
          <input type="file" class="form-control" name="file" required>
          <div class="form-text">JPG, PNG, GIF, WebP, PDF, MP4, SVG</div>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Alt Text (Imágenes)</label>
          <input type="text" class="form-control" name="alt_text" placeholder="Descripción de la imagen">
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-upload me-2"></i>Subir</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Media Grid -->
<div class="row g-3">
  <?php foreach ($media as $m): ?>
  <?php $ext = strtolower(pathinfo($m->path, PATHINFO_EXTENSION)); ?>
  <div class="col-6 col-md-4 col-lg-3 col-xl-2">
    <div class="card border-0 shadow-sm h-100">
      <?php if (in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
      <img src="<?= base_url($m->path) ?>" class="card-img-top" style="height:120px;object-fit:cover;" alt="<?= e($m->alt_text ?? '') ?>">
      <?php else: ?>
      <div class="d-flex align-items-center justify-content-center bg-light" style="height:120px;font-size:2.5rem;">
        <?= $ext === 'pdf' ? '📄' : ($ext === 'mp4' ? '🎬' : '📁') ?>
      </div>
      <?php endif; ?>
      <div class="card-body p-2">
        <div class="small text-truncate fw-semibold" title="<?= e($m->file_name) ?>"><?= e($m->file_name) ?></div>
        <div class="text-muted" style="font-size:.7rem"><?= date('d/m/Y', strtotime($m->created_at)) ?></div>
        <div class="d-flex gap-1 mt-1">
          <a href="<?= base_url($m->path) ?>" target="_blank" class="btn btn-xs btn-outline-primary flex-fill" title="Abrir">
            <i class="bi bi-eye"></i>
          </a>
          <button class="btn btn-xs btn-outline-secondary flex-fill copy-url-btn" title="Copiar URL"
                  data-url="<?= base_url($m->path) ?>"><i class="bi bi-clipboard"></i></button>
          <form action="<?= base_url('admin/media/'.$m->id.'/delete') ?>" method="POST" onsubmit="return confirm('¿Eliminar?')">
            <button class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (empty($media)): ?>
  <div class="col-12 text-center text-muted py-5">No hay archivos subidos todavía.</div>
  <?php endif; ?>
</div>

<?php $extraScripts = '<script>
document.querySelectorAll(".copy-url-btn").forEach(btn => {
  btn.addEventListener("click", function() {
    navigator.clipboard.writeText(this.dataset.url).then(() => {
      this.innerHTML = "<i class=\"bi bi-check-lg\"></i>";
      setTimeout(() => { this.innerHTML = "<i class=\"bi bi-clipboard\"></i>"; }, 1500);
    });
  });
});
</script>'; ?>
<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>
