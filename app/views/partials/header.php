<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Mi Blog') ?></title>
<meta name="description" content="<?= e($metaDesc ?? 'Un blog moderno con Flight PHP') ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  :root{--primary:#2563eb;--dark:#1e293b;}
  body{font-family:'Segoe UI',system-ui,sans-serif;background:#f8fafc;color:#334155;}
  .navbar-brand{font-weight:800;font-size:1.4rem;color:var(--primary)!important;}
  .hero{background:linear-gradient(135deg,var(--primary) 0%,#7c3aed 100%);color:#fff;padding:4rem 0 3rem;}
  .hero h1{font-size:2.5rem;font-weight:800;}
  .card{border:none;border-radius:1rem;box-shadow:0 1px 8px rgba(0,0,0,.06);transition:.2s;}
  .card:hover{box-shadow:0 4px 20px rgba(37,99,235,.15);transform:translateY(-2px);}
  .card-img-top{height:200px;object-fit:cover;border-radius:1rem 1rem 0 0;}
  .badge-cat{background:var(--primary);font-size:.7rem;border-radius:2rem;}
  .tag-cloud .badge{background:#e2e8f0;color:#475569;margin:2px;font-size:.78rem;}
  .sidebar-card{background:#fff;border-radius:1rem;padding:1.5rem;box-shadow:0 1px 8px rgba(0,0,0,.05);margin-bottom:1.5rem;}
  .sidebar-card h6{font-weight:700;color:var(--dark);border-bottom:2px solid var(--primary);padding-bottom:.5rem;margin-bottom:1rem;}
  footer{background:var(--dark);color:#94a3b8;padding:2rem 0;}
  .cat-grid-card{border-radius:1rem;overflow:hidden;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;padding:2rem 1.5rem;text-decoration:none;display:block;transition:.2s;}
  .cat-grid-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(37,99,235,.3);color:#fff;}
  .cat-grid-card .count{font-size:.85rem;opacity:.8;}
  .post-content img{max-width:100%;border-radius:.5rem;}
  .post-content h2,.post-content h3{color:var(--dark);margin-top:1.5rem;}
  .avatar-sm{width:36px;height:36px;border-radius:50%;object-fit:cover;background:#e2e8f0;display:inline-flex;align-items:center;justify-content:center;font-weight:700;color:var(--primary);}
  .pagination .page-link{border-radius:.5rem!important;margin:0 2px;color:var(--primary);}
  .pagination .page-item.active .page-link{background:var(--primary);border-color:var(--primary);}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url() ?>"><i class="bi bi-journal-richtext me-2"></i>Mi Blog</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>">Inicio</a></li>
        <?php foreach (($categories ?? []) as $nc): ?>
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('categoria/' . $nc->slug) ?>"><?= e($nc->name) ?></a>
        </li>
        <?php endforeach; ?>
        <li class="nav-item">
          <a class="btn btn-primary btn-sm ms-2" href="<?= base_url('admin') ?>">
            <i class="bi bi-grid me-1"></i>Admin
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
