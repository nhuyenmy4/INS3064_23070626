<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm p-4">
            <h2 class="mb-3 text-center">Login</h2>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/login">
                <?= \App\Core\Csrf::field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username or Email</label>
                    <input type="text" name="identifier" class="form-control" value="<?= htmlspecialchars($old['identifier'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember_me" id="remember_me" class="form-check-input" value="1">
                    <label for="remember_me" class="form-check-label">Remember me (30 days)</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Log In</button>
            </form>
            <p class="text-center mt-3 mb-0">
                Don't have an account? <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=/register">Register</a>
            </p>
        </div>
    </div>
</div>