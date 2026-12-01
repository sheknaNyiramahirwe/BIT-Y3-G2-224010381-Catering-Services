CREATE DATABASE IF NOT EXISTS catering_service
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catering_service;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS menus;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'client') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE clients (
    client_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL DEFAULT '',
    email VARCHAR(190) NOT NULL,
    CONSTRAINT fk_clients_user FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_clients_name (full_name),
    INDEX idx_clients_email (email)
) ENGINE=InnoDB;

CREATE TABLE menus (
    menu_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(2000) NOT NULL DEFAULT '',
    price_per_plate DECIMAL(10,2) UNSIGNED NOT NULL,
    INDEX idx_menus_name (name)
) ENGINE=InnoDB;

CREATE TABLE `orders` (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT UNSIGNED NOT NULL,
    menu_id INT UNSIGNED NOT NULL,
    event_date DATE NOT NULL,
    plates SMALLINT UNSIGNED NOT NULL,
    total DECIMAL(12,2) UNSIGNED NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_client FOREIGN KEY (client_id) REFERENCES clients(client_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_orders_menu FOREIGN KEY (menu_id) REFERENCES menus(menu_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_orders_event_date (event_date),
    INDEX idx_orders_status (status)
) ENGINE=InnoDB;
