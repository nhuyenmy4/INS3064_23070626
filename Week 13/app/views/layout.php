<?php
$baseUrl = $baseUrl ?? rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Product Management System') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/css/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products">ProductApp</a>

        <div class="navbar-nav me-auto">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a class="nav-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/products">Products</a>
                <a class="nav-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/categories">Categories</a>
            <?php endif; ?>
        </div>

        <div class="navbar-nav align-items-center gap-2">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a class="nav-link text-white" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/profile">
                    <?= htmlspecialchars($_SESSION['username'] ?? 'Profile') ?>
                </a>
                <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/logout" class="d-inline m-0">
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            <?php else: ?>
                <a class="nav-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/login">Login</a>
                <a class="nav-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/register">Register</a>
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
        ?>
        <div class="alert alert-<?= htmlspecialchars($flashType) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flashMessage) ?>
        </div>
        <?php unset($_SESSION['flash'], $_SESSION['flash_type']); ?>
    <?php endif; ?>

    <?php require $contentView; ?>
</div>
</body>
</html>