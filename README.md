# Shekna Catering – Online Catering Service System

A responsive online catering order-management application built with vanilla HTML, CSS, JavaScript, PHP, and MySQL.

The system allows clients to browse catering menus and place orders for events, while staff and administrators manage menus, clients, users, and orders.

## 1. Technologies Used

- HTML5
- CSS3 (Responsive Design)
- JavaScript (DOM, Events, Fetch/AJAX)
- PHP (Sessions, MVC Structure)
- MySQL
- PDO Prepared Statements
- JSON API

## 2. Requirements

- XAMPP with PHP 8.0+ and MySQL/MariaDB.
- PDO MySQL extension enabled.
- Modern web browser with JavaScript enabled.

## 3. Project Setup

1. Copy the project folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL using XAMPP Control Panel.
3. Open phpMyAdmin.
4. Import `database/schema.sql`, followed by `database/seed.sql`.
5. Configure database credentials in `app/config/settings.php`.
6. If no administrator exists, create one using:

   `C:\xampp\php\php.exe scripts/create_admin.php`

7. Open the application in your browser:

   `http://localhost/SHEKNA's%20project/`

Registration automatically creates a client account and profile. Public registration cannot assign administrator or staff roles.

## 4. Project File Structure

```text
SHEKNA's project/
│
├── app/
│   ├── config/
│   ├── controllers/
│   ├── helpers/
│   ├── middleware/
│   ├── models/
│   └── views/
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── public/
│   ├── api/
│   └── assets/
│       ├── css/
│       └── js/
│
├── scripts/
├── tests/
├── index.php
├── README.md
└── .gitignore
```

## 5. Main System Features

- User registration and login.
- Role-based access control.
- Menu browsing and searching.
- Menu creation and management.
- Client management.
- Catering order creation and management.
- Automatic order total calculation.
- Order status management.
- Live menu search using Fetch API and JSON.

## 6. User Roles

**Administrator**
- Manage user accounts and roles.
- Create and manage menus.
- Manage clients and orders.

**Staff**
- Manage clients.
- Edit and delete menus.
- View and manage orders and delivery status.

**Client**
- Browse available menus.
- Place catering orders.
- Update or cancel their own pending orders.

## 7. Database Design

The system uses four main entities:

1. `users` – stores user accounts and authentication information.
2. `clients` – stores customer information.
3. `menus` – stores catering menu details and prices.
4. `orders` – stores customer orders, event dates, number of plates, totals, and status.

Primary keys and foreign keys maintain relationships between the entities.

## 8. Security Features

- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- PDO prepared statements.
- CSRF token protection.
- Output escaping using `htmlspecialchars()`.
- Server-side input validation.
- Session-based authentication and authorization.

## 9. Testing

The project includes a test plan located at:

`tests/test-plan.md`

It covers successful operations, invalid inputs, authentication, authorization, CRUD operations, and security checks.

## 10. GitHub Submission

Repository: `BIT-Y3-G2-224010381-Catering-Services`

GitHub account: `sheknaNyiramahirwe`

Required collaborator: `bemmy2005`

Submit the repository URL and project summary through the LMS.

video explaining system:https://youtu.be/YjReCkZuVoA?si=-0w_1hAciB_0Qet_

## 11. Conclusion

The Online Catering Service System provides a simple digital platform for managing catering services. It makes it easier for clients to place event orders and allows staff and administrators to manage menus, customers, and orders efficiently.

**Developed by:** Shekna Nyiramahirwe  
**Program:** Business Information and Technology (BIT)  
**Academic Year:** 2026
