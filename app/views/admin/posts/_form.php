<?php $isEdit = isset($post); ?>
<div class="row g-4">
  <!-- Main column -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
          <input type="text" class="form-control form-control-lg" name="title" id="postTitle"
                 value="<?= e($post->title ?? '') ?>" required autofocus
                 placeholder="Título del post...">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Slug (URL amigable)</label>
          <div class="input-group">
            <span class="input-group-text text-muted small"><?= base_url('post/') ?></span>
            <input type="text" class="form-control" name="slug" id="postSlug"
                   value="<?= e($post->slug ?? '') ?>" placeholder="mi-post-url">
          </div>
          <div class="form-text">Se genera automáticamente del título si lo dejas vacío.</div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Extracto</label>
          <textarea class="form-control" name="excerpt" rows="3" placeholder="Breve descripción del post..."><?= e($post->excerpt ?? '') ?></textarea>
        </div>
        <div class="mb-0">
          <label class="form-label fw-semibold">Contenido <span class="text-danger">*</span></label>
          <textarea id="summernoteEditor" name="content"><?= $post->content ?? '' ?></textarea>
        </div>
      </div>
    </div>

    <!-- SEO -->
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-0">
        <h6 class="mb-0 fw-bold"><i class="bi bi-search me-2 text-primary"></i>SEO</h6>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label small fw-semibold">Meta Título</label>
          <input type="text" class="form-control" name="meta_title" value="<?= e($post->meta_title ?? '') ?>" placeholder="Título para motores de búsqueda">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Meta Descripción</label>
          <textarea class="form-control" name="meta_description" rows="2" maxlength="255" placeholder="Descripción para motores de búsqueda..."><?= e($post->meta_description ?? '') ?></textarea>
        </div>
        <div class="mb-0">
          <label class="form-label small fw-semibold">URL Canónica</label>
          <input type="url" class="form-control" name="canonical_url" value="<?= e($post->canonical_url ?? '') ?>" placeholder="https://...">
        </div>
      </div>
    </div>
  </div>

  <!-- Sidebar column -->
  <div class="col-lg-4">
    <!-- Publish -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white border-0">
        <h6 class="mb-0 fw-bold"><i class="bi bi-send me-2 text-success"></i>Publicar</h6>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label small fw-semibold">Estado</label>
          <select class="form-select" name="status">
            <option value="draft" <?= ($post->status ?? 'draft') === 'draft' ? 'selected' : '' ?>>Borrador</option>
            <option value="published" <?= ($post->status ?? '') === 'published' ? 'selected' : '' ?>>Publicado</option>
          </select>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-2"></i><?= $isEdit ? 'Actualizar Post' : 'Guardar Post' ?>
          </button>
        </div>
        <?php if ($isEdit): ?>
        <div class="d-grid mt-2">
          <a href="<?= base_url('post/'.$post->slug) ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-eye me-2"></i>Ver en el Blog
          </a>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Category -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white border-0">
        <h6 class="mb-0 fw-bold"><i class="bi bi-folder2 me-2 text-warning"></i>Categoría</h6>
      </div>
      <div class="card-body">
        <select class="form-select" name="category_id" required>
          <option value="">Selecciona una categoría...</option>
          <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat->id ?>" <?= ($post->category_id ?? '') == $cat->id ? 'selected' : '' ?>><?= e($cat->name) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Tags -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white border-0">
        <h6 class="mb-0 fw-bold"><i class="bi bi-tags me-2 text-info"></i>Tags</h6>
      </div>
      <div class="card-body">
        <input type="text" class="form-control" id="tagsInput" name="tags_input" placeholder="php, web, tutorial...">
        <div id="tagsContainer"></div>
        <div class="form-text">Escribe y presiona Enter o coma para agregar.</div>
        <?php
          $selectedTagNames = [];
          foreach ($tags as $t) {
            if ($isEdit && in_array($t->id, $postTags ?? [])) $selectedTagNames[] = $t->name;
          }
        ?>
        <div class="mt-2 d-flex flex-wrap gap-1" id="existingTagsCloud">
          <?php foreach ($tags as $t): ?>
          <button type="button" class="btn btn-sm" id="etag-<?= $t->id ?>"
                  style="background:#e2e8f0;color:#475569;border:none;border-radius:2rem;font-size:.75rem"
                  onclick="toggleExistingTag(<?= $t->id ?>, '<?= e($t->name) ?>')"
                  data-selected="<?= (in_array($t->id, $postTags ?? [])) ? '1' : '0' ?>"
                  data-selected-class="btn-primary text-white">
            <?= e($t->name) ?>
          </button>
          <?php endforeach; ?>
        </div>
        <!-- Hidden tags array -->
        <div id="hiddenTags">
          <?php foreach ($selectedTagNames as $tn): ?>
          <input type="hidden" name="tags[]" value="<?= e($tn) ?>">
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Featured Image -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white border-0">
        <h6 class="mb-0 fw-bold"><i class="bi bi-image me-2 text-danger"></i>Imagen Destacada</h6>
      </div>
      <div class="card-body">
        <?php if (!empty($post->featured_image)): ?>
        <img src="<?= base_url($post->featured_image) ?>" class="img-fluid rounded mb-2 w-100" style="max-height:150px;object-fit:cover;">
        <?php endif; ?>
        <input type="file" class="form-control" name="featured_image" accept="image/*">
        <div class="form-text">JPG, PNG, GIF, WebP. Reemplaza la imagen actual.</div>
      </div>
    </div>

    <!-- Media Library Quick Pick -->
    <?php if (!empty($media)): ?>
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-0">
        <h6 class="mb-0 fw-bold"><i class="bi bi-images me-2"></i>Biblioteca de Media</h6>
      </div>
      <div class="card-body">
        <div class="row g-1" style="max-height:200px;overflow-y:auto">
          <?php foreach ($media as $m): ?>
          <?php $ext = strtolower(pathinfo($m->path, PATHINFO_EXTENSION)); ?>
          <?php if (in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
          <div class="col-4">
            <img src="<?= base_url($m->path) ?>" class="img-fluid rounded cursor-pointer media-thumb"
                 style="height:60px;width:100%;object-fit:cover;cursor:pointer"
                 title="Click para insertar en el editor"
                 data-url="<?= base_url($m->path) ?>">
          </div>
          <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <div class="form-text">Click en imagen para insertar en el contenido.</div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
