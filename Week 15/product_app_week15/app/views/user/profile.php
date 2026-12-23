<h2 class="mb-3">My Profile</h2>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/profile" class="card shadow-sm p-4" style="max-width: 550px;">
    <?= \App\Core\Csrf::field() ?>
    <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>" disabled>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Email *</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Update Email</button>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/change-password" class="btn btn-outline-secondary">Change Password</a>
    </div>
</form>
