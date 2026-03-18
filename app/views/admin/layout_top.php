<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? 'Admin') ?> — Panel</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
:root {
  --sidebar-w: 250px;
  --sidebar-bg: #1e293b;
  --topbar-h: 58px;
  --primary: #2563eb;
}
body { background:#f1f5f9; font-family:'Segoe UI',system-ui,sans-serif; margin:0; }

/* SIDEBAR */
#sidebar {
  position:fixed; top:0; left:0; bottom:0;
  width:var(--sidebar-w);
  background:var(--sidebar-bg);
  z-index:1040;
  display:flex; flex-direction:column;
  transition:transform .25s ease;
  overflow-y:auto; overflow-x:hidden;
}
.sidebar-brand {
  display:flex; align-items:center; gap:.6rem;
  padding:0 1.25rem;
  background:#172031;
  font-size:1.15rem; font-weight:800;
  color:#60a5fa;
  text-decoration:none;
  border-bottom:1px solid rgba(255,255,255,.07);
  white-space:nowrap;
  min-height:var(--topbar-h);
  flex-shrink:0;
}
.sidebar-brand:hover { color:#93c5fd; }
.sidebar-nav { list-style:none; padding:.5rem 0; margin:0; flex:1; }
.sidebar-nav .nav-section {
  font-size:.68rem; font-weight:700; letter-spacing:.1em;
  color:#475569; text-transform:uppercase;
  padding:1rem 1.25rem .35rem;
}
.sidebar-nav a {
  display:flex; align-items:center; gap:.75rem;
  padding:.6rem 1.25rem;
  color:#94a3b8;
  text-decoration:none;
  font-size:.875rem;
  border-left:3px solid transparent;
  transition:all .15s;
  white-space:nowrap;
}
.sidebar-nav a:hover { background:rgba(255,255,255,.07); color:#e2e8f0; }
.sidebar-nav a.active {
  background:rgba(59,130,246,.18);
  color:#60a5fa;
  border-left-color:#3b82f6;
  font-weight:600;
}
.sidebar-nav a i { font-size:1rem; width:1.2rem; text-align:center; flex-shrink:0; }
.sidebar-footer {
  padding:.75rem 1.25rem;
  border-top:1px solid rgba(255,255,255,.07);
  font-size:.75rem; color:#475569; flex-shrink:0;
}

/* OVERLAY */
#sidebarOverlay {
  display:none; position:fixed; inset:0;
  background:rgba(0,0,0,.5); z-index:1039;
}
#sidebarOverlay.show { display:block; }

/* MAIN */
#mainWrapper {
  margin-left:var(--sidebar-w);
  min-height:100vh;
  display:flex; flex-direction:column;
  transition:margin-left .25s ease;
}

/* TOPBAR */
#topbar {
  position:sticky; top:0; z-index:1030;
  height:var(--topbar-h);
  background:#fff;
  border-bottom:1px solid #e2e8f0;
  display:flex; align-items:center;
  padding:0 1.25rem; gap:.75rem;
  flex-shrink:0;
}
.topbar-sep { width:1px; height:20px; background:#e2e8f0; }

/* PAGE HEADER */
.page-header {
  background:#fff;
  border-bottom:1px solid #e2e8f0;
  padding:.85rem 1.5rem;
  display:flex; align-items:center; justify-content:space-between; gap:1rem;
}
.page-header h1 { font-size:1.05rem; font-weight:700; margin:0; color:#1e293b; }

/* CONTENT */
.main-content { padding:1.5rem; flex:1; }

/* STAT CARDS */
.stat-card { border:none; border-radius:.875rem; box-shadow:0 2px 10px rgba(0,0,0,.09); overflow:hidden; }
.stat-card .card-body {
  padding:1.15rem 1.25rem;
  display:flex; align-items:center; justify-content:space-between;
}
.stat-value { font-size:1.9rem; font-weight:800; line-height:1; }
.stat-label { font-size:.78rem; opacity:.85; margin-top:.25rem; }
.stat-icon { font-size:2.2rem; opacity:.22; }

/* TABLES */
.table th { font-size:.74rem; text-transform:uppercase; letter-spacing:.06em; color:#64748b; font-weight:600; }
.table td { vertical-align:middle; font-size:.875rem; }
.badge-status-draft { background:#fef3c7; color:#92400e; font-weight:600; }
.badge-status-published { background:#dcfce7; color:#166534; font-weight:600; }

/* CARDS */
.admin-card { border:none; border-radius:.875rem; box-shadow:0 1px 6px rgba(0,0,0,.07); }
.admin-card .card-header { background:#fff; border-bottom:1px solid #f1f5f9; border-radius:.875rem .875rem 0 0 !important; padding:.9rem 1.25rem; }
.btn-xs { padding:.2rem .45rem; font-size:.75rem; line-height:1.4; }

/* MOBILE */
@media (max-width:991.98px) {
  #sidebar { transform:translateX(calc(-1 * var(--sidebar-w))); }
  #sidebar.mobile-open { transform:translateX(0); }
  #mainWrapper { margin-left:0; }
}
</style>
</head>
<body>

<div id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<nav id="sidebar">
  <a href="<?= base_url('admin') ?>" class="sidebar-brand">
    <i class="bi bi-journal-richtext"></i>
    <span>Mi Blog</span>
  </a>
  <ul class="sidebar-nav">
    <li class="nav-section">Principal</li>
    <li><a href="<?= base_url('admin') ?>" class="<?= ($activeMenu??'')==='dashboard'?'active':'' ?>">
      <i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?= base_url('admin/posts') ?>" class="<?= ($activeMenu??'')==='posts'?'active':'' ?>">
      <i class="bi bi-file-earmark-text"></i> Posts</a></li>
    <li><a href="<?= base_url('admin/categories') ?>" class="<?= ($activeMenu??'')==='categories'?'active':'' ?>">
      <i class="bi bi-folder2-open"></i> Categorías</a></li>
    <li class="nav-section">Gestión</li>
    <li><a href="<?= base_url('admin/comments') ?>" class="<?= ($activeMenu??'')==='comments'?'active':'' ?>">
      <i class="bi bi-chat-dots"></i> Comentarios</a></li>
    <li><a href="<?= base_url('admin/media') ?>" class="<?= ($activeMenu??'')==='media'?'active':'' ?>">
      <i class="bi bi-images"></i> Media</a></li>
    <li><a href="<?= base_url('admin/users') ?>" class="<?= ($activeMenu??'')==='users'?'active':'' ?>">
      <i class="bi bi-people"></i> Usuarios</a></li>
    <li class="nav-section">Sitio</li>
    <li><a href="<?= base_url() ?>" target="_blank">
      <i class="bi bi-globe2"></i> Ver Blog
      <i class="bi bi-box-arrow-up-right ms-auto" style="font-size:.65rem;opacity:.5"></i></a></li>
  </ul>
  <div class="sidebar-footer">
    <i class="bi bi-person-circle me-1"></i>
    <strong style="color:#94a3b8"><?= e(auth()->name) ?></strong>
  </div>
</nav>

<!-- MAIN WRAPPER -->
<div id="mainWrapper">

  <!-- Topbar -->
  <header id="topbar">
    <button onclick="toggleSidebar()"
            style="background:none;border:none;color:#64748b;font-size:1.3rem;cursor:pointer;padding:.2rem .35rem;border-radius:.4rem;line-height:1"
            title="Menú">
      <i class="bi bi-list"></i>
    </button>
    <div class="topbar-sep d-none d-lg-block"></div>
    <span class="fw-semibold text-secondary small d-none d-lg-block"><?= e($pageTitle??'Admin') ?></span>
    <div class="ms-auto d-flex align-items-center gap-2">
      <a href="<?= base_url() ?>" target="_blank"
         class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-1">
        <i class="bi bi-eye"></i> Ver Blog
      </a>
      <div class="dropdown">
        <button class="btn d-flex align-items-center gap-2 py-1 px-2 border-0"
                style="background:transparent" data-bs-toggle="dropdown">
          <div style="width:33px;height:33px;border-radius:50%;background:var(--primary);color:#fff;
                      display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem">
            <?= mb_strtoupper(mb_substr(auth()->name,0,1)) ?>
          </div>
          <span class="d-none d-md-block fw-semibold small"><?= e(auth()->name) ?></span>
          <i class="bi bi-chevron-down text-muted d-none d-md-block" style="font-size:.65rem"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width:190px">
          <li><div class="px-3 py-2 small text-muted text-truncate"><?= e(auth()->email) ?></div></li>
          <li><hr class="dropdown-divider my-1"></li>
          <li><a class="dropdown-item text-danger small" href="<?= base_url('admin/logout') ?>">
            <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión</a></li>
        </ul>
      </div>
    </div>
  </header>

  <!-- Page header -->
  <div class="page-header">
    <h1><?= e($pageTitle??'Admin') ?></h1>
    <?php if(isset($headerAction)) echo $headerAction; ?>
  </div>

  <!-- Content -->
  <div class="main-content">
    <div class="container-fluid px-0">