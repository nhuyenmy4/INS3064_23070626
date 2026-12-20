<div class="toolbar">
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/create" class="btn btn-primary">+ Add New Contact</a>

    <form method="GET" action="<?= htmlspecialchars($baseUrl) ?>/index.php" class="search-form">
        <input type="hidden" name="route" value="/">
        <input type="text" name="search" placeholder="Search by name or email..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search !== ''): ?>
            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
    </form>
</div>

<p class="count">Total Contacts: <strong><?= count($contacts) ?></strong></p>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Group</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($contacts)): ?>
            <tr><td colspan="6" class="empty">No contacts found.</td></tr>
        <?php else: ?>
            <?php foreach ($contacts as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['name']) ?></td>
                    <td><?= htmlspecialchars($c['email']) ?></td>
                    <td><?= htmlspecialchars($c['phone'] ?? '') ?></td>
                    <td><?= htmlspecialchars($c['group_name']) ?></td>
                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                    <td class="actions">
                        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/edit&id=<?= (int)$c['id'] ?>" class="btn btn-warning">Edit</a>
                        <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?route=/delete" style="display:inline;" onsubmit="return confirm('Delete this contact?');">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>