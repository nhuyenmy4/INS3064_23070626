<h2>Edit Contact</h2>

<?php if (!empty($errors)): ?>
    <div class="flash error">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/update" class="form-card">
    <input type="hidden" name="id" value="<?= (int)$contact['id'] ?>">

    <div class="form-group">
        <label>Name *</label>
        <input type="text" name="name" value="<?= htmlspecialchars($contact['name']) ?>">
    </div>
    <div class="form-group">
        <label>Email *</label>
        <input type="text" name="email" value="<?= htmlspecialchars($contact['email']) ?>">
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label>Group</label>
        <select name="group_name">
            <?php foreach ($groups as $g): ?>
                <option value="<?= htmlspecialchars($g) ?>" <?= $contact['group_name'] === $g ? 'selected' : '' ?>>
                    <?= htmlspecialchars($g) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Notes</label>
        <textarea name="notes" rows="4"><?= htmlspecialchars($contact['notes'] ?? '') ?></textarea>
    </div>
    <button type="submit" class="btn btn-warning">Update Contact</button>
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/" class="btn btn-secondary">Cancel</a>
</form>