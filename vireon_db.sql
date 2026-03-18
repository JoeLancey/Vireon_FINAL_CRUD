CREATE DATABASE IF NOT EXISTS vireon_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE vireon_db;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    price       DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    description TEXT,
    category    VARCHAR(100) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    total      DECIMAL(10,2) NOT NULL,
    status     ENUM('pending','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    order_id     INT NOT NULL,
    product_id   INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price        DECIMAL(10,2) NOT NULL,
    quantity     INT NOT NULL DEFAULT 1,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO users (username, password, role) VALUES
('admin', '$2y$10$K6oTbnxHqeAM7FXXyeUuhu/eh02v24dIo.03VoaRteqOKz6i7Lztq', 'admin');

INSERT INTO products (name, price, description, category) VALUES
('Vireon Classic Tee',        29.99, 'Lightweight cotton t-shirt with minimalist Vireon logo.', 'shirt'),
('Vireon Performance Hoodie', 79.99, 'Fleece-lined hoodie built for active days.',              'hoodie'),
('Vireon Track Pants',        59.99, 'Slim-fit track pants with side stripe detail.',            'pants'),
('Vireon Oversized Tee',      34.99, 'Relaxed drop-shoulder tee in premium cotton.',             'shirt'),
('Vireon Zip-Up Jacket',      99.99, 'Lightweight zip-up perfect for layering.',                 'jacket');
