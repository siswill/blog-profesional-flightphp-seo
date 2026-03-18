<?php $pageTitle = 'Editar Post'; $activeMenu = 'posts';
$headerAction = '<a href="'.base_url('admin/posts').'" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Volver</a>';
?>
<?php require ROOT . '/app/views/admin/layout_top.php'; ?>

<?php if ($flash): ?>
<div class="alert alert-danger mb-3"><?= e($flash) ?></div>
<?php endif; ?>

<form action="<?= base_url('admin/posts/'.$post->id.'/update') ?>" method="POST" enctype="multipart/form-data">
<?php require ROOT . '/app/views/admin/posts/_form.php'; ?>
</form>

<?php require ROOT . '/app/views/admin/posts/_form_scripts.php'; ?>
<?php require ROOT . '/app/views/admin/layout_bottom.php'; ?>
