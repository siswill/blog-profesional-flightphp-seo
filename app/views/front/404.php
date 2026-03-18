<?php $pageTitle = '404 — No encontrado'; ?>
<?php require ROOT . '/app/views/partials/header.php'; ?>
<div class="container py-5 text-center">
  <div style="font-size:6rem;opacity:.15"><i class="bi bi-emoji-frown"></i></div>
  <h1 class="display-4 fw-bold">404</h1>
  <p class="text-muted">La página que buscas no existe.</p>
  <a href="<?= base_url() ?>" class="btn btn-primary mt-2"><i class="bi bi-house me-2"></i>Volver al inicio</a>
</div>
<?php require ROOT . '/app/views/partials/footer.php'; ?>
