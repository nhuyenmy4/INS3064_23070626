<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Contact Manager') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/css/style.css">
</head>
<body>
<div class="container">
    <header class="top-bar">
        <h1><a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/">Contact Manager</a></h1>
        <span class="badge">OOP + MVC</span>
    </header>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="flash <?= htmlspecialchars($_SESSION['flash_type'] ?? 'success') ?>">
            <?= htmlspecialchars($_SESSION['flash']) ?>
        </div>
        <?php unset($_SESSION['flash'], $_SESSION['flash_type']); ?>
    <?php endif; ?>

    <main>
        <?php require $contentView; ?>
    </main>
</div>
</body>
</html>