CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','owner','student') NOT NULL DEFAULT 'student',
  email_verified_at TIMESTAMP NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS meals (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT meals_category_id_foreign FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
);

INSERT IGNORE INTO users (name, email, password, role, email_verified_at, created_at, updated_at) VALUES
('Portal Admin', 'admin@restaurant.test', '$2y$12$0YBns.ztmCFoA.BFIRLt5.oE2c.Czn5oFasL8EjIqGvy46/qPKJpe', 'admin', NOW(), NOW(), NOW()),
('Restaurant Owner', 'owner@restaurant.test', '$2y$12$1HGG0Px/TCotRKtA5jAcfurrKlMF5ROarnxFNm4xb2gvo1/i6N4du', 'owner', NOW(), NOW(), NOW()),
('Demo Student', 'student@restaurant.test', '$2y$12$QU1DFgUPlVQpEhfvpAUOa.gThUh8IoCBLgFwNlh9tFo2TWt/xQJl2', 'student', NOW(), NOW(), NOW());

INSERT IGNORE INTO categories (name, created_at, updated_at) VALUES
('Starters', NOW(), NOW()),
('Main Courses', NOW(), NOW()),
('Desserts', NOW(), NOW()),
('Drinks', NOW(), NOW());

INSERT IGNORE INTO meals (category_id, name, price, created_at, updated_at) VALUES
(1, 'Hummus with Olive Oil', 4.50, NOW(), NOW()),
(1, 'Grilled Halloumi', 6.00, NOW(), NOW()),
(2, 'Chicken Shawarma Plate', 12.75, NOW(), NOW()),
(2, 'Beef Kofta with Rice', 14.50, NOW(), NOW()),
(2, 'Vegetable Tagine', 11.00, NOW(), NOW()),
(3, 'Basbousa', 3.75, NOW(), NOW()),
(3, 'Chocolate Mousse', 4.25, NOW(), NOW()),
(4, 'Fresh Lemon Mint Juice', 2.50, NOW(), NOW()),
(4, 'Arabic Coffee', 1.75, NOW(), NOW());
