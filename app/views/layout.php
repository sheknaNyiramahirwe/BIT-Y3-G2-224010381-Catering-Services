<?php require __DIR__ . '/layouts/header.php'; ?>
<main class="container">
    <?php if ($notice): ?>
        <div class="alert <?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div>
    <?php endif; ?>
    <?php
    $viewFiles = [
        'login' => __DIR__ . '/auth/login.php',
        'register' => __DIR__ . '/auth/register.php',
        'dashboard' => __DIR__ . '/dashboard/index.php',
        'admin-dashboard' => __DIR__ . '/dashboard/index.php',
        'staff-dashboard' => __DIR__ . '/dashboard/index.php',
        'client-dashboard' => __DIR__ . '/dashboard/index.php',
        'menus' => __DIR__ . '/menus/index.php',
        'clients' => __DIR__ . '/clients/index.php',
        'orders' => __DIR__ . '/orders/index.php',
        'users' => __DIR__ . '/auth/users.php',
    ];
    if (isset($viewFiles[$page])) {
        require $viewFiles[$page];
    }
    ?>
</main>
<?php require __DIR__ . '/layouts/footer.php'; ?>
