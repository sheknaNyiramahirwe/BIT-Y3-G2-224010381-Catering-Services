<?php if (current_user()): ?>
    <nav aria-label="Main navigation">
        <a href="index.php?page=<?= e(dashboard_page_for_role(current_user()['role'])) ?>">Dashboard</a>
        <a href="index.php?page=menus">Menus</a>
        <a href="index.php?page=orders">Orders</a>
        <?php if (is_staff()): ?><a href="index.php?page=clients">Clients</a><?php endif; ?>
        <?php if (is_admin()): ?><a href="index.php?page=users">Users</a><?php endif; ?>
    </nav>
    <div class="user-menu">
        <span><?= e(current_user()['username']) ?> · <?= e(current_user()['role']) ?></span>
        <form method="post" action="index.php?page=dashboard">
            <?= csrf_field() ?><input type="hidden" name="action" value="logout">
            <button class="link-button" type="submit">Sign out</button>
        </form>
    </div>
<?php endif; ?>
