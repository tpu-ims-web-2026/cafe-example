-- Little Leaf Café: week 10 database
-- 1. In phpMyAdmin, create an empty database called cafe
--    (collation utf8mb4_unicode_ci).
-- 2. Click the cafe database, open the Import tab and choose this file.
-- There is no CREATE DATABASE or USE line on purpose: the host does not allow them.

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL,
  price INT NOT NULL,
  image VARCHAR(100) NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guest_name VARCHAR(50) NOT NULL,
  guests INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name) VALUES
('Drinks'),
('Food');

INSERT INTO menu_items (category_id, name, description, price, image) VALUES
(1, 'Turkish coffee', 'Served with a glass of water and a piece of Turkish delight.', 60, 'coffee.svg'),
(1, 'Tea', 'Fresh black tea in a tulip glass.', 20, 'tea.svg'),
(1, 'Lemonade', 'Home-made, with fresh lemons and mint.', 50, 'lemonade.svg'),
(2, 'Simit', 'Baked this morning, with sesame seeds.', 25, 'simit.svg'),
(2, 'Strawberry cake', 'Soft sponge cake with cream and fresh strawberries.', 90, 'cake.svg'),
(2, 'Cheese toast', 'Toasted bread with melted cheese and tomato.', 80, 'toast.svg');
