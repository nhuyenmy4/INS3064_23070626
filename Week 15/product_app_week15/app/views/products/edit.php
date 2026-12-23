<h2 class="mb-3">Edit Product</h2>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products/update" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width: 650px;">
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= htmlspecialchars((string) ((int) $product['id']), ENT_QUOTES, 'UTF-8') ?>">
    <div class="mb-3">
        <label class="form-label fw-semibold">Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Price ($) *</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Category</label>
        <select name="category_id" class="form-select">
            <option value="">-- Uncategorized --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= htmlspecialchars((string) ((int) $c['id']), ENT_QUOTES, 'UTF-8') ?>" <?= ((string) ($product['category_id'] ?? '') === (string) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Replace Image (Optional, JPEG/PNG/GIF, max 2MB)</label>
        <?php if (!empty($product['image'])): ?>
            <div class="mb-2">
                <img src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/uploads/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" class="product-thumb">
            </div>
        <?php endif; ?>
        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif">
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning">Update Product</button>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products" class="btn btn-secondary">Cancel</a>
    </div>
</form>