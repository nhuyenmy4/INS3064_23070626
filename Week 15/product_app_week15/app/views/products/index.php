<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2 class="mb-0">Products <small class="text-muted fs-6">(<span id="product-total"><?= htmlspecialchars((string) ((int) $total), ENT_QUOTES, 'UTF-8') ?></span> total)</small></h2>
    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products/create" id="add-product-btn" class="btn btn-primary">+ Add Product</a>
</div>

<form method="GET" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php" id="filter-form" class="row g-2 mb-3 bg-white p-3 rounded shadow-sm">
    <input type="hidden" name="route" value="/products">
    <div class="col-md-5">
        <input type="search" id="search-input" name="search" autocomplete="off" aria-label="Search product name" class="form-control" placeholder="Search product name..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="col-md-4">
        <select id="category-filter" name="category_id" class="form-select" aria-label="Filter by category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= htmlspecialchars((string) ((int) $c['id']), ENT_QUOTES, 'UTF-8') ?>" <?= ($categoryId === (int) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1 js-hide">Filter</button>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products" id="reset-filter" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<!-- Filled by public/js/app.js from GET /api/products -->
<div id="product-app" class="d-none">
    <div id="load-error" class="alert alert-danger d-none d-flex justify-content-between align-items-center">
        <span>Something went wrong. Please try again.</span>
        <button type="button" id="retry-btn" class="btn btn-sm btn-outline-danger">Retry</button>
    </div>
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
            <tbody id="product-rows"></tbody>
        </table>
    </div>
    <nav class="mt-3"><ul id="product-pagination" class="pagination justify-content-center flex-wrap"></ul></nav>
</div>

<template id="product-row-template">
    <?php $p = null; require __DIR__ . '/_product_row.php'; ?>
</template>

<!-- Server-rendered list for browsers without JavaScript -->
<noscript>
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
                    <?php require __DIR__ . '/_product_row.php'; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <?php
    $queryBase = '&' . http_build_query(['search' => $search, 'category_id' => $categoryId ?? '']);
    ?>
    <nav class="mt-3">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products&page=<?= htmlspecialchars((string) ($page - 1), ENT_QUOTES, 'UTF-8') ?><?= htmlspecialchars($queryBase, ENT_QUOTES, 'UTF-8') ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products&page=<?= htmlspecialchars((string) ($i), ENT_QUOTES, 'UTF-8') ?><?= htmlspecialchars($queryBase, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) ($i), ENT_QUOTES, 'UTF-8') ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products&page=<?= htmlspecialchars((string) ($page + 1), ENT_QUOTES, 'UTF-8') ?><?= htmlspecialchars($queryBase, ENT_QUOTES, 'UTF-8') ?>">Next</a>
            </li>
        </ul>
    </nav>
<?php endif; ?>
</noscript>

<div class="modal fade" id="product-modal" tabindex="-1" aria-labelledby="product-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <form id="product-form" class="modal-content" method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products/store" enctype="multipart/form-data" novalidate>
            <?= \App\Core\Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title" id="product-modal-title">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" id="form-error"></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="p-name">Name *</label>
                    <input type="text" id="p-name" name="name" class="form-control">
                    <div class="invalid-feedback" data-error="name"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="p-price">Price ($) *</label>
                    <input type="number" step="0.01" id="p-price" name="price" class="form-control">
                    <div class="invalid-feedback" data-error="price"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="p-category">Category</label>
                    <select id="p-category" name="category_id" class="form-select">
                        <option value="">-- Uncategorized --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= htmlspecialchars((string) ((int) $c['id']), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback" data-error="category_id"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="p-description">Description</label>
                    <textarea id="p-description" name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="p-image">Product Image (JPEG/PNG/GIF, max 2MB)</label>
                    <input type="file" id="p-image" name="image" class="form-control" accept="image/jpeg,image/png,image/gif">
                    <div class="invalid-feedback" data-error="image"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Save Product</button>
            </div>
        </form>
    </div>
</div>
