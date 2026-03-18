<?php $extraScripts = <<<'SCRIPT'
<!-- Summernote CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/lang/summernote-es-ES.min.js"></script>

<script>
// ── Summernote ────────────────────────────────────────
$(document).ready(function() {
  $('#summernoteEditor').summernote({
    lang: 'es-ES',
    height: 450,
    toolbar: [
      ['style', ['style']],
      ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
      ['fontsize', ['fontsize']],
      ['color', ['color']],
      ['para', ['ul', 'ol', 'paragraph']],
      ['table', ['table']],
      ['insert', ['link', 'picture', 'video', 'hr']],
      ['view', ['fullscreen', 'codeview', 'help']],
    ],
    callbacks: {
      onInit: function() {
        // style the editor container
        $('.note-editor').addClass('rounded border-0 shadow-sm');
      }
    }
  });

  // Media library thumbs → insert into Summernote
  document.querySelectorAll('.media-thumb').forEach(img => {
    img.addEventListener('click', function() {
      $('#summernoteEditor').summernote('insertImage', this.dataset.url, this.alt || 'imagen');
    });
  });
});

// ── Auto-slug from title ──────────────────────────────
document.getElementById('postTitle').addEventListener('input', function() {
  const slugField = document.getElementById('postSlug');
  if (slugField.dataset.manual) return;
  slugField.value = slugify(this.value);
});

document.getElementById('postSlug').addEventListener('input', function() {
  this.dataset.manual = this.value ? '1' : '';
});

function slugify(str) {
  str = str.toLowerCase();
  const map = {'á':'a','é':'e','í':'i','ó':'o','ú':'u','ñ':'n','ü':'u','à':'a','è':'e','ì':'i','ò':'o','ù':'u'};
  str = str.replace(/[áéíóúñüàèìòù]/g, c => map[c] || c);
  return str.replace(/[^a-z0-9\s-]/g,'').replace(/[\s-]+/g,'-').replace(/^-|-$/g,'');
}

// ── Tags management ───────────────────────────────────
let activeTags = new Set();

// Init with existing selected tags
document.querySelectorAll('[data-selected="1"]').forEach(btn => {
  const name = btn.textContent.trim();
  activeTags.add(name);
  btn.style.background = '#2563eb';
  btn.style.color = '#fff';
});

function toggleExistingTag(id, name) {
  const btn = document.getElementById('etag-' + id);
  if (activeTags.has(name)) {
    activeTags.delete(name);
    btn.style.background = '#e2e8f0';
    btn.style.color = '#475569';
  } else {
    activeTags.add(name);
    btn.style.background = '#2563eb';
    btn.style.color = '#fff';
  }
  renderHiddenTags();
}

document.getElementById('tagsInput').addEventListener('keydown', function(e) {
  if (e.key === 'Enter' || e.key === ',') {
    e.preventDefault();
    const val = this.value.trim().replace(/,$/,'');
    if (val) { activeTags.add(val); renderHiddenTags(); }
    this.value = '';
  }
});

function renderHiddenTags() {
  const container = document.getElementById('hiddenTags');
  container.innerHTML = '';
  activeTags.forEach(t => {
    const inp = document.createElement('input');
    inp.type = 'hidden'; inp.name = 'tags[]'; inp.value = t;
    container.appendChild(inp);
  });
  // visual pills
  const tc = document.getElementById('tagsContainer');
  tc.innerHTML = '';
  activeTags.forEach(t => {
    const span = document.createElement('span');
    span.className = 'badge me-1 mt-1';
    span.style.cssText = 'background:#2563eb;color:#fff;font-size:.8rem;border-radius:2rem;cursor:pointer';
    span.textContent = t + ' ×';
    span.onclick = () => { activeTags.delete(t); renderHiddenTags(); };
    tc.appendChild(span);
  });
}

renderHiddenTags();
</script>
SCRIPT;
?>
