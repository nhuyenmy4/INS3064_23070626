<h2 class="mb-3">Add Product</h2>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products/store" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width: 650px;">
    <?= \App\Core\Csrf::field() ?>
    <div class="mb-3">
        <label class="form-label fw-semibold">Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Price ($) *</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($old['price'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Category</label>
        <select name="category_id" class="form-select">
            <option value="">-- Uncategorized --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= htmlspecialchars((string) ((int) $c['id']), ENT_QUOTES, 'UTF-8') ?>" <?= ((string) $old['category_id'] === (string) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($old['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Product Image (JPEG/PNG/GIF, max 2MB)</label>
        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif">
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">Save Product</button>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products" class="btn btn-secondary">Cancel</a>
    </div>
</form>