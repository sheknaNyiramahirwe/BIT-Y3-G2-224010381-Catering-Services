<div class="page-heading"><div><p class="eyebrow">MADE FOR SHARING</p><h1>Our menus</h1></div>
    <div class="menu-heading-actions">
        <?php if (is_admin()): ?><a class="button add-menu-button" href="index.php?page=menus&amp;create=1#menu-form">Add New Menu <span aria-hidden="true">+</span></a><?php endif; ?>
        <label class="search">Search menus<input id="menu-search" type="search" placeholder="Try “seasonal” or “brunch”" maxlength="100"></label>
    </div>
</div>
<?php if (is_admin() && (!empty($data['edit']) || !empty($data['create']))): ?>
    <?php $edit = $data['edit'] ?? null; ?>
    <?php
    $formValues = $edit ?? ($_SESSION['menu_form_values'] ?? []);
    unset($_SESSION['menu_form_values']);
    ?>
    <section class="card menu-form-card" id="menu-form"><h2><?= $edit ? 'Edit menu' : 'Add New Menu' ?></h2>
        <form method="post" action="index.php?page=menus" class="form-grid" data-validate>
            <?= csrf_field() ?><input type="hidden" name="action" value="save_menu"><input type="hidden" name="menu_id" value="<?= e($edit['menu_id'] ?? '') ?>">
            <label>Menu name<input name="name" maxlength="120" placeholder="e.g. Garden Table" required value="<?= e($formValues['name'] ?? '') ?>"></label>
            <label>Price per plate (RWF)<input name="price_per_plate" type="number" step="0.01" min="0.01" max="99999999.99" placeholder="e.g. 12000" required value="<?= e($formValues['price_per_plate'] ?? '') ?>"><small>Enter a positive price in Rwandan francs.</small></label>
            <label class="wide">Menu description<textarea name="description" rows="3" maxlength="2000" placeholder="Describe the dishes and what is included." required><?= e($formValues['description'] ?? '') ?></textarea></label>
            <div class="wide actions"><button class="button" type="submit"><?= $edit ? 'Save Changes' : 'Save Menu' ?></button><a class="button secondary" href="index.php?page=menus">Cancel</a></div>
        </form>
    </section>
<?php endif; ?>
<section id="menu-results" class="menu-grid" aria-live="polite">
    <?php foreach ($data['rows'] as $menu): ?><article class="menu-card" data-name="<?= e(strtolower($menu['name'])) ?>" data-description="<?= e(strtolower($menu['description'])) ?>">
        <div class="menu-icon" aria-hidden="true">✦</div><h2><?= e($menu['name']) ?></h2><p><?= e($menu['description']) ?></p>
        <strong class="price">RWF <?= e(number_format((float) $menu['price_per_plate'], 2)) ?><small> / plate</small></strong>
        <div class="actions"><?php if (current_user()): ?><a class="button small" href="index.php?page=orders">Order this menu</a><?php endif; ?>
            <?php if (is_admin()): ?><a href="index.php?page=menus&amp;edit=<?= e($menu['menu_id']) ?>">Edit</a><form method="post" action="index.php?page=menus" data-confirm="Delete this menu? This cannot be undone."><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="entity" value="menu"><input type="hidden" name="id" value="<?= e($menu['menu_id']) ?>"><button class="link-button danger" type="submit">Delete</button></form><?php endif; ?>
        </div>
    </article><?php endforeach; ?>
</section>
<p id="menu-empty" class="empty" <?= count($data['rows']) ? 'hidden' : '' ?>>No menus match your search.</p>
<noscript><p class="muted">Menu search requires JavaScript; all menus remain listed above.</p></noscript>
