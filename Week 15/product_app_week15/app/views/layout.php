<?php
$baseUrl = $baseUrl ?? rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(\App\Core\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($title ?? 'Product Management System', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/css/style.css">
</head>
<body class="bg-light" data-base-url="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products">ProductApp</a>

        <div class="navbar-nav me-auto">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a class="nav-link" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/products">Products</a>
                <a class="nav-link" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/categories">Categories</a>
            <?php endif; ?>
        </div>

        <div class="navbar-nav align-items-center gap-2">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a class="nav-link text-white" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/profile">
                    <?= htmlspecialchars($_SESSION['username'] ?? 'Profile', ENT_QUOTES, 'UTF-8') ?>
                </a>
                <form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/logout" class="d-inline m-0">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            <?php else: ?>
                <a class="nav-link" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/login">Login</a>
                <a class="nav-link" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <?php if (isset($_SESSION['flash'])): ?>
        <?php
        $flashMessage = is_array($_SESSION['flash'])
            ? ($_SESSION['flash']['message'] ?? '')
            : (string) $_SESSION['flash'];
        $flashType = is_array($_SESSION['flash'])
            ? ($_SESSION['flash']['type'] ?? 'success')
            : ($_SESSION['flash_type'] ?? 'success');
        if (!in_array($flashType, ['success', 'danger', 'warning', 'info'], true)) {
            $flashType = 'info';
        }
        ?>
        <div class="alert alert-<?= htmlspecialchars($flashType, ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['flash'], $_SESSION['flash_type']); ?>
    <?php endif; ?>

    <?php require $contentView; ?>
</div>
<div id="spinner-overlay" class="spinner-overlay" role="status" aria-label="Loading">
    <div class="spinner"></div>
</div>
<div id="toast-area" class="toast-area" aria-live="polite"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/js/app.js"></script>
</body>
</html>