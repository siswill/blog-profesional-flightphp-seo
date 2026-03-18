<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
body{background:linear-gradient(135deg,#2563eb,#7c3aed);min-height:100vh;display:flex;align-items:center;}
.login-card{border-radius:1.5rem;box-shadow:0 20px 60px rgba(0,0,0,.3);}
.login-logo{font-size:2rem;font-weight:800;color:#2563eb;}
</style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="card login-card border-0 p-4">
        <div class="text-center mb-4">
          <div class="login-logo"><i class="bi bi-journal-richtext"></i> Admin</div>
          <p class="text-muted small">Panel de Administración</p>
        </div>

        <?php if ($flash): ?>
        <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle me-2"></i><?= e($flash) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('admin/login') ?>" method="POST">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" class="form-control" name="email" required autofocus>
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label small fw-semibold">Contraseña</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" class="form-control" name="password" required>
            </div>
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
          </button>
        </form>
        <div class="text-center mt-3">
          <a href="<?= base_url() ?>" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Volver al blog</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
