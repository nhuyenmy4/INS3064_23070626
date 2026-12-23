<h2 class="mb-3">Change Password</h2>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/change-password" class="card shadow-sm p-4" style="max-width: 550px;">
    <?= \App\Core\Csrf::field() ?>
    <div class="mb-3">
        <label class="form-label fw-semibold">Current Password *</label>
        <input type="password" name="current_password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">New Password * (min 8 chars)</label>
        <input type="password" name="new_password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Confirm New Password *</label>
        <input type="password" name="confirm_password" class="form-control" required>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning">Update Password</button>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/profile" class="btn btn-secondary">Cancel</a>
    </div>
</form>