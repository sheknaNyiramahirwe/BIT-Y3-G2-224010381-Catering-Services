<section class="hero">
    <div><p class="eyebrow">DELICIOUS FOOD, BEAUTIFULLY GATHERED</p><h1>Prepared for you<br>gives  great moment.</h1>
        <p>Browse our menus, plan your event, and keep every order in one place.</p>
        <a class="button" href="index.php?page=menus">Explore menus</a>
    </div>
</section>
<?php if (is_staff()): ?>
    <section class="stats">
        <?php foreach (['orders' => 'Orders', 'menus' => 'Menus', 'clients' => 'Clients'] as $key => $label): ?>
            <article class="stat"><span><?= e($label) ?></span><strong><?= e($data['counts'][$key]) ?></strong></article>
        <?php endforeach; ?>
        <?php if (is_admin()): ?><article class="stat"><span>Users</span><strong><?= e($data['counts']['users']) ?></strong></article><?php endif; ?>
    </section>
    <p class="muted">Staff tools: <a href="index.php?page=clients">manage clients</a> · <a href="index.php?page=orders">manage deliveries and orders</a></p>
<?php else: ?>
    <section class="card intro"><h2>Ready to make a plan?</h2><p>Choose your menu, set the date, and place a catering request. You can update or cancel it while it is pending.</p><a href="index.php?page=orders" class="button">View your orders</a></section>
<?php endif; ?>
