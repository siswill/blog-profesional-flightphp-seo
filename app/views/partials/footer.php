<footer class="mt-5">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-3">
        <h5 class="text-white fw-bold"><i class="bi bi-journal-richtext me-2"></i>Mi Blog</h5>
        <p class="small">Un blog moderno construido con Flight PHP y Bootstrap 5.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h6 class="text-white">Categorías</h6>
        <ul class="list-unstyled small">
          <?php foreach (($categories ?? []) as $fc): ?>
          <li><a href="<?= base_url('categoria/'.$fc->slug) ?>" class="text-secondary text-decoration-none"><?= e($fc->name) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="col-md-4 mb-3">
        <h6 class="text-white">Links</h6>
        <ul class="list-unstyled small">
          <li><a href="<?= base_url() ?>" class="text-secondary text-decoration-none">Inicio</a></li>
          <li><a href="<?= base_url('admin') ?>" class="text-secondary text-decoration-none">Panel Admin</a></li>
        </ul>
      </div>
    </div>
    <hr class="border-secondary">
    <p class="text-center small mb-0">&copy; <?= date('Y') ?> Mi Blog. Construido con Flight PHP.</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
