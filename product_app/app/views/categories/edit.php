<h2 class="mb-3">Edit Category</h2>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/categories/update" class="card p-4 shadow-sm" style="max-width: 600px;">
    <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
    <div class="mb-3">
        <label class="form-label fw-semibold">Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/categories" class="btn btn-secondary">Cancel</a>
    </div>
</form>