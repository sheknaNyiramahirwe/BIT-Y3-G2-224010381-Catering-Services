<?php
function current_user()
{
    return $_SESSION['user'] ?? null;
}

function is_staff()
{
    return current_user() && in_array(current_user()['role'], ['admin', 'staff'], true);
}

function is_admin()
{
    return current_user() && current_user()['role'] === 'admin';
}

function require_login()
{
    if (!current_user()) {
        flash('error', 'Please sign in to continue.');
        redirect('login');
    }
}

function require_staff()
{
    require_roles(['admin', 'staff']);
}

function dashboard_page_for_role($role)
{
    $dashboards = [
        'admin' => 'admin-dashboard',
        'staff' => 'staff-dashboard',
        'client' => 'client-dashboard',
    ];
    return $dashboards[$role] ?? 'dashboard';
}
