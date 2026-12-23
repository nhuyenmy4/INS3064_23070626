<?php
/**
 * One product row. With $p set it renders the no-JavaScript table.
 * With $p = null it is the empty <template> that app.js clones and fills.
 */
$p = $p ?? null;
$base = htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8');
$id = $p ? (int) $p['id'] : 0;
?>
<tr data-id="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
    <td class="js-image">
        <?php if ($p && !empty($p['image'])): ?>
            <img src="<?= $base ?>/uploads/<?= htmlspecialchars($p['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>" class="product-thumb">
        <?php else: ?>
            <span class="product-placeholder">No Img</span>
        <?php endif; ?>
    </td>
    <td class="fw-semibold js-name"><?= htmlspecialchars($p['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
    <td class="js-category"><?= htmlspecialchars($p ? ($p['category_name'] ?? 'Uncategorized') : '', ENT_QUOTES, 'UTF-8') ?></td>
    <td class="js-price"><?= htmlspecialchars($p ? '$' . number_format((float) $p['price'], 2) : '', ENT_QUOTES, 'UTF-8') ?></td>
    <td class="text-end text-nowrap">
        <a href="<?= $base ?>/index.php?route=/products/edit&id=<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-warning js-edit">Edit</a>
        <form method="POST" action="<?= $base ?>/index.php?route=/products/delete" class="d-inline js-delete-form" data-confirm="Delete this product?">
            <?= \App\Core\Csrf::field() ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
        </form>
    </td>
</tr>
