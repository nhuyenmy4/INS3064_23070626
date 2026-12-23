<h2 class="mb-3">Edit Category</h2>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/categories/update" class="card p-4 shadow-sm" style="max-width: 600px;">
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= htmlspecialchars((string) ((int) $category['id']), ENT_QUOTES, 'UTF-8') ?>">
    <div class="mb-3">
        <label class="form-label fw-semibold">Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/categories" class="btn btn-secondary">Cancel</a>
    </div>
</form>