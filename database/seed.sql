USE catering_service;

INSERT INTO clients (full_name, phone, email) VALUES
('Amina Njeri', '+254 700 111 222', 'amina@example.com'),
('Daniel Otieno', '+254 711 222 333', 'daniel@example.com');

INSERT INTO menus (name, description, price_per_plate) VALUES
('Garden Table', 'A bright seasonal spread with garden salads, roasted vegetables, and fresh bread.', 18.50),
('Celebration Feast', 'A generous family-style feast with comforting mains and sharing sides.', 26.00),
('Brunch & Bubbles', 'A relaxed brunch of pastries, fruit, eggs, and freshly brewed coffee.', 21.75);

INSERT INTO `orders` (client_id, menu_id, event_date, plates, total, status) VALUES
(1, 1, DATE_ADD(CURRENT_DATE, INTERVAL 14 DAY), 40, 740.00, 'confirmed'),
(2, 3, DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY), 25, 543.75, 'pending');
