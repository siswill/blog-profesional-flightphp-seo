</div><!-- /.container-fluid -->
  </div><!-- /.main-content -->

  <footer style="background:#fff;border-top:1px solid #e2e8f0;padding:.75rem 1.5rem;
                 font-size:.78rem;color:#94a3b8;display:flex;justify-content:space-between;align-items:center">
    <span><strong>Mi Blog Admin</strong> — Flight PHP</span>
    <span>v1.0.0</span>
  </footer>
</div><!-- /#mainWrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── Sidebar toggle ────────────────────────────────────
const sidebar  = document.getElementById('sidebar');
const wrapper  = document.getElementById('mainWrapper');
const overlay  = document.getElementById('sidebarOverlay');
const DESKTOP  = () => window.innerWidth >= 992;
const KEY      = 'sidebarCollapsed';

function toggleSidebar() {
  if (DESKTOP()) {
    const collapsed = sidebar.classList.toggle('collapsed-desktop');
    wrapper.style.marginLeft = collapsed ? '0' : 'var(--sidebar-w)';
    localStorage.setItem(KEY, collapsed ? '1' : '0');
    // inject collapsed CSS once
    if (!document.getElementById('collapsedStyle')) {
      const s = document.createElement('style');
      s.id = 'collapsedStyle';
      s.textContent = '#sidebar.collapsed-desktop{transform:translateX(calc(-1 * var(--sidebar-w)))}';
      document.head.appendChild(s);
    }
  } else {
    sidebar.classList.toggle('mobile-open');
    overlay.classList.toggle('show', sidebar.classList.contains('mobile-open'));
  }
}

function closeSidebar() {
  sidebar.classList.remove('mobile-open');
  overlay.classList.remove('show');
}

// Restore desktop state
if (DESKTOP() && localStorage.getItem(KEY) === '1') {
  const s = document.createElement('style');
  s.id = 'collapsedStyle';
  s.textContent = '#sidebar.collapsed-desktop{transform:translateX(calc(-1 * var(--sidebar-w)))}';
  document.head.appendChild(s);
  sidebar.classList.add('collapsed-desktop');
  wrapper.style.marginLeft = '0';
}

// Close overlay on resize to desktop
window.addEventListener('resize', () => {
  if (DESKTOP()) closeSidebar();
});
</script>
<?php if(isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>