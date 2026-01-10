CREATE DATABASE shop_db;
USE shop_db;

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, price, stock, category)
VALUES ('Phone', 499.99, 10, 'Electronics');
INSERT INTO products (name, price, stock, category)
VALUES ('laptop', 99.99, 100, 'Electronics');
