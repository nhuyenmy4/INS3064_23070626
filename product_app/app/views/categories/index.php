<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2 class="mb-0">Categories</h2>
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/categories/create" class="btn btn-primary">+ Add Category</a>
</div>

<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Products</th>
                <th>Created At</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No categories found.</td></tr>
            <?php else: ?>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= (int) $c['id'] ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($c['name']) ?></td>
                        <td><?= htmlspecialchars($c['description'] ?? '') ?></td>
                        <td><span class="badge bg-secondary"><?= (int) $c['product_count'] ?></span></td>
                        <td><?= htmlspecialchars($c['created_at']) ?></td>
                        <td class="text-end">
                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/categories/edit&id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/categories/delete" class="d-inline" onsubmit="return confirm('Delete this category? Products inside will become Uncategorized.');">
                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>