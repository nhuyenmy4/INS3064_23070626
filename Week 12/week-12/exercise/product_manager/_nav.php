<?php
/*
 * Name:
 * Student ID:
 * Date:       2026-12-20
 * Task:       Week 12 - Exercise 12 - shared top navigation and flash message
 */
$flash = getFlash();
?>
<nav class="nav">
    <a href="index.php">📦 Product Manager</a>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="create.php">+ Add New Product</a>
</nav>
<?php if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
