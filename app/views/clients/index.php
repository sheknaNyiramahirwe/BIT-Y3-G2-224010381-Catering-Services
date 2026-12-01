<?php $edit = $data['edit'] ?? null; ?>
<div class="page-heading"><div><p class="eyebrow">PEOPLE FIRST</p><h1>Clients</h1></div></div>
<section class="card"><h2><?= $edit ? 'Edit client' : 'Add a client' ?></h2>
    <form method="post" action="index.php?page=clients" class="form-grid" data-validate>
        <?= csrf_field() ?><input type="hidden" name="action" value="save_client"><input type="hidden" name="client_id" value="<?= e($edit['client_id'] ?? '') ?>">
        <label>Full name<input name="full_name" maxlength="150" required value="<?= e($edit['full_name'] ?? '') ?>"></label>
        <label>Phone<input name="phone" maxlength="30" type="tel" value="<?= e($edit['phone'] ?? '') ?>"></label>
        <label>Email<input name="email" type="email" maxlength="190" required value="<?= e($edit['email'] ?? '') ?>"></label>
        <div class="wide actions"><button class="button" type="submit"><?= $edit ? 'Save changes' : 'Add client' ?></button><?php if ($edit): ?><a class="button secondary" href="index.php?page=clients">Cancel</a><?php endif; ?></div>
    </form>
</section>
<div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Account</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($data['rows'] as $row): ?><tr><td><?= e($row['full_name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['phone']) ?></td><td><?= $row['user_id'] ? 'Registered' : 'Guest' ?></td><td class="actions"><a href="index.php?page=clients&amp;edit=<?= e($row['client_id']) ?>">Edit</a><form method="post" action="index.php?page=clients" data-confirm="Delete this client? Orders attached to this client must be removed first."><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="entity" value="client"><input type="hidden" name="id" value="<?= e($row['client_id']) ?>"><button class="link-button danger">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
