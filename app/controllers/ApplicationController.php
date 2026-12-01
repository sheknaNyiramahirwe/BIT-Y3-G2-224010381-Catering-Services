<?php
$model = new CateringModel($pdo);
$authController = new AuthController($pdo);
$clientController = new ClientController($pdo);
$menuController = new MenuController($pdo);
$orderController = new OrderController($pdo);
$page = $_GET['page'] ?? 'dashboard';
$allowedPages = ['dashboard', 'admin-dashboard', 'staff-dashboard', 'client-dashboard', 'login', 'register', 'users', 'clients', 'menus', 'orders'];
if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    $page = 'dashboard';
    flash('error', 'Page not found.');
}
if ($page === 'admin-dashboard') {
    require_roles(['admin']);
} elseif ($page === 'staff-dashboard') {
    require_roles(['staff']);
} elseif ($page === 'client-dashboard') {
    require_roles(['client']);
}
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    try {
        switch ($action) {
            case 'register':
                $username = post_value('username');
                $email = post_value('email');
                $password = (string) ($_POST['password'] ?? '');
                $fullName = post_value('full_name');
                $phone = post_value('phone');
                if (strlen($username) < 3 || strlen($username) > 60 || !preg_match('/^[\p{L}\p{N}_.-]+$/u', $username)) {
                    throw new InvalidArgumentException('Username must be 3–60 letters, numbers, dots, dashes, or underscores.');
                }
                if (!valid_email($email) || strlen($email) > 190) {
                    throw new InvalidArgumentException('Enter a valid email address (maximum 190 characters).');
                }
                if (strlen($password) < 8) {
                    throw new InvalidArgumentException('Password must contain at least 8 characters.');
                }
                if ($fullName === '' || strlen($fullName) > 150 || strlen($phone) > 30) {
                    throw new InvalidArgumentException('Enter your name; phone number must be 30 characters or fewer.');
                }
                $pdo->beginTransaction();
                $statement = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, "client")');
                $statement->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $userId = (int) $pdo->lastInsertId();
                $statement = $pdo->prepare('INSERT INTO clients (user_id, full_name, phone, email) VALUES (?, ?, ?, ?)');
                $statement->execute([$userId, $fullName, $phone, $email]);
                $pdo->commit();
                session_regenerate_id(true);
                $_SESSION['user'] = ['user_id' => $userId, 'username' => $username, 'email' => $email, 'role' => 'client'];
                flash('success', 'Your account is ready. Welcome!');
                redirect('client-dashboard');

            case 'login':
                $email = post_value('email');
                $password = (string) ($_POST['password'] ?? '');
                $user = $authController->authenticate($email, $password);
                if (!$user) {
                    throw new InvalidArgumentException('Email or password is incorrect.');
                }
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                flash('success', 'You are signed in.');
                redirect(dashboard_page_for_role($user['role']));

            case 'logout':
                $_SESSION = [];
                if (ini_get('session.use_cookies')) {
                    $params = session_get_cookie_params();
                    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
                }
                session_destroy();
                redirect('login');

            case 'save_user':
                require_staff();
                if (!is_admin()) {
                    throw new RuntimeException('Only administrators can manage user accounts.');
                }
                $id = post_value('user_id');
                $username = post_value('username');
                $email = post_value('email');
                $role = post_value('role');
                $password = (string) ($_POST['password'] ?? '');
                if (strlen($username) < 3 || strlen($username) > 60 || !preg_match('/^[\p{L}\p{N}_.-]+$/u', $username) || !valid_email($email) || strlen($email) > 190 || !in_array($role, ['admin', 'staff', 'client'], true)) {
                    throw new InvalidArgumentException('Check the username, email, and role fields.');
                }
                if ($id === '' && strlen($password) < 8) {
                    throw new InvalidArgumentException('A new user password must contain at least 8 characters.');
                }
                if ($id !== '' && !valid_id($id)) {
                    throw new InvalidArgumentException('Invalid user identifier.');
                }
                if ($id === '') {
                    $statement = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
                    $statement->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
                } elseif ($password !== '') {
                    if (strlen($password) < 8) {
                        throw new InvalidArgumentException('Password must contain at least 8 characters.');
                    }
                    $statement = $pdo->prepare('UPDATE users SET username = ?, email = ?, password_hash = ?, role = ? WHERE user_id = ?');
                    $statement->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role, $id]);
                } else {
                    $statement = $pdo->prepare('UPDATE users SET username = ?, email = ?, role = ? WHERE user_id = ?');
                    $statement->execute([$username, $email, $role, $id]);
                }
                flash('success', 'User saved.');
                redirect('users');

            case 'save_client':
                require_staff();
                $id = post_value('client_id');
                $name = post_value('full_name');
                $phone = post_value('phone');
                $email = post_value('email');
                if ($name === '' || strlen($name) > 150 || strlen($phone) > 30 || !valid_email($email) || strlen($email) > 190 || ($id !== '' && !valid_id($id))) {
                    throw new InvalidArgumentException('Enter a name, valid email, and phone number no longer than 30 characters.');
                }
                if ($id === '') {
                    $statement = $pdo->prepare('INSERT INTO clients (full_name, phone, email) VALUES (?, ?, ?)');
                    $statement->execute([$name, $phone, $email]);
                } else {
                    $statement = $pdo->prepare('UPDATE clients SET full_name = ?, phone = ?, email = ? WHERE client_id = ?');
                    $statement->execute([$name, $phone, $email, $id]);
                }
                flash('success', 'Client saved.');
                redirect('clients');

            case 'save_menu':
                $id = post_value('menu_id');
                if ($id === '') {
                    require_roles(['admin']);
                    $menuController->create(
                        $_POST['name'] ?? '',
                        $_POST['description'] ?? '',
                        $_POST['price_per_plate'] ?? ''
                    );
                    flash('success', 'Menu saved successfully.');
                    redirect('menus');
                }
                require_roles(['admin']);
                $menuController->update(
                    $id,
                    $_POST['name'] ?? '',
                    $_POST['description'] ?? '',
                    $_POST['price_per_plate'] ?? ''
                );
                flash('success', 'Menu updated successfully.');
                redirect('menus');

            case 'save_order':
                require_login();
                $id = post_value('order_id');
                $clientId = post_value('client_id');
                $menuId = post_value('menu_id');
                $eventDate = post_value('event_date');
                $plates = post_value('plates');
                $status = post_value('status');
                if (!valid_id($clientId) || !valid_id($menuId) || !valid_id($plates) || (int) $plates > 10000 || !in_array($status, ['pending', 'confirmed', 'preparing', 'delivered', 'cancelled'], true)) {
                    throw new InvalidArgumentException('Choose a valid client, menu, plate quantity (1–10,000), and status.');
                }
                $date = DateTime::createFromFormat('Y-m-d', $eventDate);
                if (!$date || $date->format('Y-m-d') !== $eventDate || $eventDate < date('Y-m-d')) {
                    throw new InvalidArgumentException('Event date must be today or a future date.');
                }
                if (!is_staff() && $status !== 'pending') {
                    throw new RuntimeException('Clients can only place or edit pending orders.');
                }
                if (!is_staff()) {
                    if (!$clientController->belongsToUser($clientId, current_user()['user_id'])) {
                        throw new RuntimeException('You can only create orders for your own client profile.');
                    }
                }
                $menu = $menuController->price($menuId);
                if (!$menu) {
                    throw new InvalidArgumentException('Selected menu does not exist.');
                }
                $total = number_format((float) $menu['price_per_plate'] * (int) $plates, 2, '.', '');
                if ($id === '') {
                    $statement = $pdo->prepare('INSERT INTO orders (client_id, menu_id, event_date, plates, total, status) VALUES (?, ?, ?, ?, ?, ?)');
                    $statement->execute([$clientId, $menuId, $eventDate, $plates, $total, is_staff() ? $status : 'pending']);
                } else {
                    if (!valid_id($id)) {
                        throw new InvalidArgumentException('Invalid order identifier.');
                    }
                    if (!is_staff()) {
                        $updated = $orderController->updatePending($id, $clientId, $menuId, $eventDate, $plates, $total, current_user()['user_id']);
                        if (!$updated) {
                            throw new RuntimeException('Order could not be updated; it may not belong to you or may no longer be pending.');
                        }
                    } else {
                        $statement = $pdo->prepare('UPDATE orders SET client_id = ?, menu_id = ?, event_date = ?, plates = ?, total = ?, status = ? WHERE order_id = ?');
                        $statement->execute([$clientId, $menuId, $eventDate, $plates, $total, $status, $id]);
                    }
                }
                flash('success', 'Order saved. Total recalculated from the current menu price.');
                redirect('orders');

            case 'delete':
                $entity = post_value('entity');
                $id = post_value('id');
                if (!valid_id($id)) {
                    throw new InvalidArgumentException('Invalid record identifier.');
                }
                if ($entity === 'order') {
                    require_login();
                    if (is_staff()) {
                        $statement = $pdo->prepare('DELETE FROM orders WHERE order_id = ?');
                        $statement->execute([$id]);
                    } else {
                        $deleted = $orderController->deletePending($id, current_user()['user_id']);
                        if (!$deleted) {
                            throw new RuntimeException('Order could not be deleted; it may not belong to you or may no longer be pending.');
                        }
                    }
                    if (is_staff() && !$statement->rowCount()) {
                        throw new RuntimeException('Order could not be deleted; it may not belong to you or may no longer be pending.');
                    }
                    flash('success', 'Order deleted.');
                    redirect('orders');
                }
                if ($entity === 'user' && is_admin() && (int) $id !== (int) current_user()['user_id']) {
                    require_roles(['admin']);
                    $statement = $pdo->prepare('DELETE FROM users WHERE user_id = ?');
                } elseif ($entity === 'client') {
                    require_staff();
                    $statement = $pdo->prepare('DELETE FROM clients WHERE client_id = ?');
                } elseif ($entity === 'menu') {
                    require_roles(['admin']);
                    $menuController->delete($id);
                    flash('success', 'Menu deleted successfully.');
                    redirect('menus');
                } else {
                    throw new RuntimeException('You do not have permission to delete this record.');
                }
                $statement->execute([$id]);
                if (!$statement->rowCount()) {
                    throw new RuntimeException('Record was not found or could not be deleted.');
                }
                flash('success', 'Record deleted.');
                redirect($entity === 'user' ? 'users' : $entity . 's');

            default:
                throw new InvalidArgumentException('Unknown form action.');
        }
    } catch (InvalidArgumentException $exception) {
        flash('error', $exception->getMessage());
        if (($_POST['action'] ?? '') === 'save_menu' && post_value('menu_id') === '') {
            $_SESSION['menu_form_values'] = [
                'name' => post_value('name'),
                'description' => post_value('description'),
                'price_per_plate' => post_value('price_per_plate'),
            ];
            header('Location: index.php?page=menus&create=1#menu-form');
            exit;
        }
        redirect($page);
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($exception->getMessage());
        if (($_POST['action'] ?? '') === 'delete' && post_value('entity') === 'menu' && $exception->getCode() === '23000') {
            $message = 'This menu cannot be deleted because existing orders reference it.';
        } elseif (($_POST['action'] ?? '') === 'save_menu') {
            $message = 'The menu could not be saved. Please try again.';
        } else {
            $message = $exception->getCode() === '23000'
                ? 'That email or username is already in use, or this record is referenced by an order.'
                : 'The database could not complete the request. Please try again.';
        }
        flash('error', $message);
        if (($_POST['action'] ?? '') === 'save_menu' && post_value('menu_id') === '') {
            $_SESSION['menu_form_values'] = [
                'name' => post_value('name'),
                'description' => post_value('description'),
                'price_per_plate' => post_value('price_per_plate'),
            ];
            header('Location: index.php?page=menus&create=1#menu-form');
            exit;
        }
        redirect($page);
    } catch (RuntimeException $exception) {
        flash('error', $exception->getMessage());
        if (($_POST['action'] ?? '') === 'save_menu' && post_value('menu_id') === '') {
            $_SESSION['menu_form_values'] = [
                'name' => post_value('name'),
                'description' => post_value('description'),
                'price_per_plate' => post_value('price_per_plate'),
            ];
            header('Location: index.php?page=menus&create=1#menu-form');
            exit;
        }
        redirect($page);
    }
}

$data = [];
if (current_user()) {
    if ($page === 'users') {
        require_staff();
        if (!is_admin()) {
            http_response_code(403);
            exit('Only administrators can manage user accounts.');
        }
        $data['rows'] = $authController->users();
        $data['edit'] = !empty($_GET['edit']) && valid_id($_GET['edit'])
            ? $authController->user($_GET['edit'])
            : null;
    } elseif ($page === 'clients') {
        require_staff();
        $data['rows'] = $clientController->index();
        $data['edit'] = null;
        if (!empty($_GET['edit']) && valid_id($_GET['edit'])) {
            $data['edit'] = $clientController->show($_GET['edit']);
        }
    } elseif ($page === 'menus') {
        $data['rows'] = $menuController->index();
        $data['edit'] = null;
        $data['create'] = isset($_GET['create']);
        if ($data['create']) {
            require_roles(['admin']);
        }
        if (!empty($_GET['edit'])) {
            require_roles(['admin']);
        }
        if (is_admin() && !empty($_GET['edit']) && valid_id($_GET['edit'])) {
            $data['edit'] = $menuController->show($_GET['edit']);
        }
    } elseif ($page === 'orders') {
        if (is_staff()) {
            $data['rows'] = $orderController->index(true, current_user()['user_id']);
            $data['clients'] = $clientController->orderOptions();
        } else {
            $data['rows'] = $orderController->index(false, current_user()['user_id']);
            $data['clients'] = $clientController->orderOptions(current_user()['user_id']);
        }
        $data['menus'] = $menuController->orderOptions();
        $data['edit'] = null;
        if (!empty($_GET['edit']) && valid_id($_GET['edit'])) {
            $data['edit'] = $orderController->show($_GET['edit'], is_staff(), current_user()['user_id']);
        }
    } elseif (in_array($page, ['dashboard', 'admin-dashboard', 'staff-dashboard', 'client-dashboard'], true)) {
        if (is_staff()) {
            $data['counts'] = $model->dashboardCounts(is_admin());
        }
    }
} elseif (!in_array($page, ['login', 'register'], true)) {
    redirect('login');
}

$notice = flash();
