# Test Plan

Run against the imported XAMPP database in a browser. On a fresh database, create the first administrator using the CLI command in the README; this project does not ship a public default administrator password.

| # | Test case | Steps | Expected result |
|---|---|---|---|
| 1 | Register valid client | Register with valid name, username, email, phone, and 8+ character password | User and linked client profile are created; session starts |
| 2 | Reject duplicate account | Register using an existing username or email | Error is shown; duplicate rows are not created |
| 3 | Reject weak registration | Submit registration with a short password or invalid email | Browser/server validation rejects submission |
| 4 | Login success/failure | Sign in with a valid account password, then try a wrong password | Valid login opens the role-specific dashboard; invalid login shows generic error |
| 5 | Role redirects/access control | Sign in as admin, staff, and client; as client open `?page=admin-dashboard`, `?page=staff-dashboard`, `?page=clients`, or `?page=users` | Each role reaches its own dashboard; unauthorized pages return 403 |
| 6 | Password recovery | Reset an existing admin password using the local CLI script, then sign in with the new password | Stored password is hashed and the admin account remains unchanged |
| 7 | Menu CRUD | As staff/admin, create a menu, edit its price, then delete an unused menu | Changes persist; deleting a referenced menu is refused |
| 8 | JSON menu search | As signed-in user, search `api.php?resource=menus&q=brunch` | JSON response contains matching menu; unknown resource returns 404 |
| 9 | Safe live search rendering | Search for menu text containing markup (add as staff first) | Results render as text; no markup executes |
| 10 | Client CRUD | As staff/admin, add, edit, and delete a client without orders | Each change persists and row disappears on delete |
| 11 | Place order and total | As a registered client, create a future-date order for 10 plates | Order is pending and total is the selected menu price × 10 |
| 12 | Order ownership/status | As one client, attempt to edit/delete another account's order; attempt to set a non-pending status | Other client's order cannot be altered; clients cannot set statuses |
| 13 | Order validation/CSRF | Submit past event date, 0 plates, or a request with missing/modified CSRF token | Invalid order/token is rejected; no database change occurs |
| 14 | User CRUD | As admin, add a staff user, change role, and delete it; attempt self-delete | User CRUD works; current administrator cannot delete their own account |
| 15 | Responsive layout | Open dashboard, menus, and order table at desktop and mobile widths | Content reflows, navigation remains usable, tables scroll horizontally |

## Live-demo outline (2–3 minutes)

1. Sign in as admin and show role-aware dashboard.
2. Add or edit a menu, then demonstrate async menu search.
3. Register a client in a second browser/private window and place an order.
4. Return as admin, update the order status, then show that the client view is scoped to the client's own order.
5. Show a validation/CSRF failure and close with the responsive mobile layout.
