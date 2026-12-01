# Shekna Catering

A responsive online catering order-management app built with vanilla HTML, CSS, JavaScript, PHP, and MySQL. It uses PDO prepared statements, session authentication, password hashing, CSRF protection, output escaping, and a JSON menu-search endpoint. The `public/` directory is the web root; request coordination lives in `app/controllers/ApplicationController.php`, entity controllers and models live in their respective folders, and page templates live under `app/views/`.

## Requirements

- XAMPP with PHP 8.0+ and MySQL/MariaDB
- `pdo_mysql` enabled in PHP
- A modern browser with JavaScript enabled for live menu search

## Setup

1. Copy the project folder into `C:\xampp\htdocs\` (it can be renamed; update the URL accordingly).
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open phpMyAdmin, select **Import**, and import `database/schema.sql`, followed by `database/seed.sql`.
4. The default DB configuration is `127.0.0.1`, database `catering_service`, user `root`, blank password. Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables or edit `app/config/settings.php` for other local credentials.
5. If the database has no administrator, create its first administrator from a local terminal with `C:\xampp\php\php.exe scripts\create_admin.php`. The command prompts for account details and refuses to create another administrator if one already exists. If an existing administrator cannot sign in because its password is unknown or its stored password value is invalid, reset that account from a local terminal with `C:\xampp\php\php.exe scripts\reset_admin_password.php`; it prompts for the existing administrator email and a new password. Never run these commands through the web server.
6. Browse to `http://localhost/SHEKNA's%20project/` (redirects to `public/index.php`). The web document root can also be set directly to the `public` directory.
7. Registration creates a client account and its client profile automatically; public registration cannot assign staff or administrator roles. Sign-in verifies stored hashes with `password_verify()` for every role.

## Routes

| Route | Access | Purpose |
|---|---|---|
| `public/index.php?page=register` | Public | Register client account |
| `public/index.php?page=login` | Public | Sign in |
| `public/index.php?page=dashboard` | Signed in | Overview |
| `public/index.php?page=admin-dashboard` | Admin | Administrator overview |
| `public/index.php?page=staff-dashboard` | Staff | Staff overview |
| `public/index.php?page=client-dashboard` | Client | Client overview |
| `public/index.php?page=menus` | Signed in | Browse and search menus; admins create menus and staff/admin edit or delete them |
| `public/index.php?page=orders` | Signed in | Clients manage their pending orders; staff/admin manage all orders and delivery status |
| `public/index.php?page=clients` | Staff/admin | Full client CRUD |
| `public/index.php?page=users` | Admin | Full user CRUD |
| `public/api/search_menus.php?q=brunch` | Signed in | JSON live menu search |

### Roles

- **Client:** browse menus; create, update, and delete their own pending orders.
- **Staff:** manage clients, edit/delete menus, and manage all orders, including status and delivery progress.
- **Admin:** staff permissions plus user account/role management and menu creation.

## Database design

The schema has four core entities. A client's `user_id` is an optional unique FK so a registered client profile can be linked without duplicating account data; guest clients remain supported. Orders reference client and menu rows with restrictive deletes to preserve order history. Menu plate prices and order totals are displayed in Rwandan francs (RWF); `total` is stored as the order's price snapshot and recalculated server-side when an order is saved.

## Test evidence and checklist

See [tests/test-plan.md](tests/test-plan.md) for manual test cases. Local XAMPP checks passed for PHP syntax across all PHP files, admin sign-in, menu rendering, authenticated JSON search, client registration, order creation with server-calculated total, same-value order update, client-owned pending-order deletion, admin menu create/delete, safe handling of FK-restricted deletion, unauthenticated API rejection (401), and invalid CSRF rejection (403). Temporary smoke-test records were removed. The full manual test plan still needs to be run before submission. No demo video is included; use the live-demo outline in the test plan.

## Submission

Create/push the repository as `BIT-Y3-G1-<REGNO>-Catering`, add GitHub collaborator `bemmy2005`, then submit its URL and a short summary on the LMS. This local project workspace is not configured as a Git repository, so no remote push has been performed.
