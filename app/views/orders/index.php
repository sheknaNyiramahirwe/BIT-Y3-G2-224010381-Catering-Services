<?php $edit = $data['edit'] ?? null; ?>
<div class="page-heading"><div><p class="eyebrow">FROM PLAN TO PARTY</p><h1><?= is_staff() ? 'Orders & deliveries' : 'Your orders' ?></h1></div></div>
<?php if ($data['clients'] && $data['menus']): ?>
    <section class="card"><h2><?= $edit ? 'Edit order' : 'Place an order' ?></h2>
        <form method="post" action="index.php?page=orders" class="form-grid" data-validate>
            <?= csrf_field() ?><input type="hidden" name="action" value="save_order"><input type="hidden" name="order_id" value="<?= e($edit['order_id'] ?? '') ?>">
            <label>Client<select name="client_id" required><?php foreach ($data['clients'] as $client): ?><option value="<?= e($client['client_id']) ?>" <?= (string) ($edit['client_id'] ?? '') === (string) $client['client_id'] ? 'selected' : '' ?>><?= e($client['full_name']) ?></option><?php endforeach; ?></select></label>
            <label>Menu<select name="menu_id" required><?php foreach ($data['menus'] as $menu): ?><option value="<?= e($menu['menu_id']) ?>" <?= (string) ($edit['menu_id'] ?? '') === (string) $menu['menu_id'] ? 'selected' : '' ?>><?= e($menu['name']) ?> — RWF <?= e(number_format((float) $menu['price_per_plate'], 2)) ?>/plate</option><?php endforeach; ?></select></label>
            <label>Event date<input name="event_date" type="date" min="<?= e(date('Y-m-d')) ?>" value="<?= e($edit['event_date'] ?? '') ?>" required></label>
            <label>Number of plates<input name="plates" type="number" min="1" max="10000" required value="<?= e($edit['plates'] ?? '25') ?>"></label>
            <?php if (is_staff()): ?><label>Status<select name="status"><?php foreach (['pending', 'confirmed', 'preparing', 'delivered', 'cancelled'] as $status): ?><option value="<?= e($status) ?>" <?= ($edit['status'] ?? 'pending') === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select></label><?php else: ?><input type="hidden" name="status" value="pending"><?php endif; ?>
            <div class="wide actions"><button class="button" type="submit"><?= $edit ? 'Save changes' : 'Place order' ?></button><?php if ($edit): ?><a class="button secondary" href="index.php?page=orders">Cancel</a><?php endif; ?><span class="muted">Total is calculated using the current menu price.</span></div>
        </form>
    </section>
<?php elseif (!$data['menus']): ?><div class="empty">There are no menus yet. Please check back soon.</div>
<?php else: ?><div class="empty">Your client profile is missing. Please contact the catering team.</div><?php endif; ?>
<div class="table-wrap"><table><thead><tr><th>Event date</th><?php if (is_staff()): ?><th>Client</th><?php endif; ?><th>Menu</th><th>Plates</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($data['rows'] as $row): ?><tr><td><?= e($row['event_date']) ?></td><?php if (is_staff()): ?><td><?= e($row['client_name']) ?></td><?php endif; ?><td><?= e($row['menu_name']) ?></td><td><?= e($row['plates']) ?></td><td>RWF <?= e(number_format((float) $row['total'], 2)) ?></td><td><span class="badge <?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td><td class="actions">
        <?php if (is_staff() || $row['status'] === 'pending'): ?><a href="index.php?page=orders&amp;edit=<?= e($row['order_id']) ?>">Edit</a><form method="post" action="index.php?page=orders" data-confirm="Delete this order?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="entity" value="order"><input type="hidden" name="id" value="<?= e($row['order_id']) ?>"><button class="link-button danger">Delete</button></form><?php endif; ?>
    </td></tr><?php endforeach; ?>
</tbody></table></div>
