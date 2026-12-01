<?php $edit = $data['edit'] ?? null; ?>
<div class="page-heading"><div><p class="eyebrow">ACCESS CONTROL</p><h1>User accounts</h1></div></div>
<section class="card"><h2><?= $edit ? 'Edit user' : 'Add a user' ?></h2>
    <form method="post" action="index.php?page=users" class="form-grid" data-validate>
        <?= csrf_field() ?><input type="hidden" name="action" value="save_user"><input type="hidden" name="user_id" value="<?= e($edit['user_id'] ?? '') ?>">
        <label>Username<input name="username" minlength="3" maxlength="60" required value="<?= e($edit['username'] ?? '') ?>"></label>
        <label>Email<input name="email" type="email" maxlength="190" required value="<?= e($edit['email'] ?? '') ?>"></label>
        <label>Password<input name="password" type="password" minlength="8" <?= $edit ? '' : 'required' ?> autocomplete="new-password"><small><?= $edit ? 'Leave blank to keep current password.' : 'At least 8 characters.' ?></small></label>
        <label>Role<select name="role"><?php foreach (['client', 'staff', 'admin'] as $role): ?><option value="<?= e($role) ?>" <?= ($edit['role'] ?? 'client') === $role ? 'selected' : '' ?>><?= e(ucfirst($role)) ?></option><?php endforeach; ?></select></label>
        <div class="wide actions"><button class="button" type="submit"><?= $edit ? 'Save changes' : 'Add user' ?></button><?php if ($edit): ?><a class="button secondary" href="index.php?page=users">Cancel</a><?php endif; ?></div>
    </form>
</section>
<div class="table-wrap"><table><thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($data['rows'] as $row): ?><tr><td><?= e($row['username']) ?></td><td><?= e($row['email']) ?></td><td><?= e(ucfirst($row['role'])) ?></td><td><?= e($row['created_at']) ?></td><td class="actions"><a href="index.php?page=users&amp;edit=<?= e($row['user_id']) ?>">Edit</a><?php if ((int) $row['user_id'] !== (int) current_user()['user_id']): ?><form method="post" action="index.php?page=users" data-confirm="Delete this account?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="entity" value="user"><input type="hidden" name="id" value="<?= e($row['user_id']) ?>"><button class="link-button danger">Delete</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div>
