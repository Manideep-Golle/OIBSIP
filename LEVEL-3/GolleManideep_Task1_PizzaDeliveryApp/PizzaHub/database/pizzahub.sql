CREATE DATABASE IF NOT EXISTS pizzahub;

USE pizzahub;

/* ================= USERS TABLE ================= */

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    is_verified TINYINT(1) DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* ================= ADMINS TABLE ================= */

CREATE TABLE admins (

    id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL
);

/* ================= PIZZA BASE ================= */

CREATE TABLE pizza_bases (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    stock INT DEFAULT 100
);

/* ================= SAUCES ================= */

CREATE TABLE sauces (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    stock INT DEFAULT 100
);

/* ================= CHEESE ================= */

CREATE TABLE cheese (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    stock INT DEFAULT 100
);

/* ================= VEGGIES ================= */

CREATE TABLE veggies (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    stock INT DEFAULT 100
);

/* ================= ORDERS ================= */

CREATE TABLE orders (

    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    total_price DECIMAL(10,2),

    payment_status VARCHAR(50),

    order_status VARCHAR(50)
    DEFAULT 'Order Received',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* ================= ORDER ITEMS ================= */

CREATE TABLE order_items (

    id INT AUTO_INCREMENT PRIMARY KEY,

    order_id INT NOT NULL,

    pizza_base VARCHAR(100),

    sauce VARCHAR(100),

    cheese VARCHAR(100),

    veggies TEXT
);

/* ================= PAYMENTS ================= */

CREATE TABLE payments (

    id INT AUTO_INCREMENT PRIMARY KEY,

    order_id INT NOT NULL,

    payment_id VARCHAR(255),

    amount DECIMAL(10,2),

    status VARCHAR(50),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* ================= ALERTS ================= */

CREATE TABLE alerts (

    id INT AUTO_INCREMENT PRIMARY KEY,

    ingredient_name VARCHAR(100),

    stock_left INT,

    message TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
