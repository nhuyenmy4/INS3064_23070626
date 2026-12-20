<h2>Add New Contact</h2>

<?php if (!empty($errors)): ?>
    <div class="flash error">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/store" class="form-card">
    <div class="form-group">
        <label>Name *</label>
        <input type="text" name="name" value="<?= htmlspecialchars($old['name']) ?>">
    </div>
    <div class="form-group">
        <label>Email *</label>
        <input type="text" name="email" value="<?= htmlspecialchars($old['email']) ?>">
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($old['phone']) ?>">
    </div>
    <div class="form-group">
        <label>Group</label>
        <select name="group_name">
            <?php foreach ($groups as $g): ?>
                <option value="<?= htmlspecialchars($g) ?>" <?= $old['group_name'] === $g ? 'selected' : '' ?>>
                    <?= htmlspecialchars($g) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Notes</label>
        <textarea name="notes" rows="4"><?= htmlspecialchars($old['notes']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-success">Save Contact</button>
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/" class="btn btn-secondary">Cancel</a>
</form>