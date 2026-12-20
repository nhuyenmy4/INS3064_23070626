<h2 class="mb-3">Edit Product</h2>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products/update" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width: 650px;">
    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
    <div class="mb-3">
        <label class="form-label fw-semibold">Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Price ($) *</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($product['price']) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Category</label>
        <select name="category_id" class="form-select">
            <option value="">-- Uncategorized --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= ((string) ($product['category_id'] ?? '') === (string) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Replace Image (Optional, JPEG/PNG/GIF, max 2MB)</label>
        <?php if (!empty($product['image'])): ?>
            <div class="mb-2">
                <img src="<?= htmlspecialchars($baseUrl) ?>/uploads/<?= htmlspecialchars($product['image']) ?>" alt="" class="product-thumb">
            </div>
        <?php endif; ?>
        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif">
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning">Update Product</button>
        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products" class="btn btn-secondary">Cancel</a>
    </div>
</form>