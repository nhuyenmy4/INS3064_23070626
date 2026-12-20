<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2 class="mb-0">Products <small class="text-muted fs-6">(<?= (int) $total ?> total)</small></h2>
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products/create" class="btn btn-primary">+ Add Product</a>
</div>

<form method="GET" action="<?= htmlspecialchars($baseUrl) ?>/index.php" class="row g-2 mb-3 bg-white p-3 rounded shadow-sm">
    <input type="hidden" name="route" value="/products">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search product name..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-4">
        <select name="category_id" class="form-select">
            <option value="">All Categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= ($categoryId === (int) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No products found.</td></tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['image'])): ?>
                                <img src="<?= htmlspecialchars($baseUrl) ?>/uploads/<?= htmlspecialchars($p['image']) ?>" alt="" class="product-thumb">
                            <?php else: ?>
                                <span class="product-placeholder">No Img</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?></td>
                        <td>$<?= number_format((float) $p['price'], 2) ?></td>
                        <td class="text-end">
                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products/edit&id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products/delete" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <?php
    $queryBase = '&search=' . urlencode($search) . '&category_id=' . urlencode((string) ($categoryId ?? ''));
    ?>
    <nav class="mt-3">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products&page=<?= $page - 1 ?><?= $queryBase ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products&page=<?= $i ?><?= $queryBase ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products&page=<?= $page + 1 ?><?= $queryBase ?>">Next</a>
            </li>
        </ul>
    </nav>
<?php endif; ?>