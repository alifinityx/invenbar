-- =============================================
-- DATABASE: invenbar
-- Sistem Inventaris Barang (InvenBar)
-- =============================================

CREATE DATABASE IF NOT EXISTS invenbar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE invenbar;

-- 1. Tabel: users
CREATE TABLE IF NOT EXISTS users (
    id          INT             AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    email       VARCHAR(100)    NOT NULL UNIQUE,
    password    VARCHAR(255)    NOT NULL,
    role        ENUM('admin','cashier') NOT NULL DEFAULT 'cashier',
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel: categories
CREATE TABLE IF NOT EXISTS categories (
    id          INT             AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL UNIQUE,
    description TEXT,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel: products
CREATE TABLE IF NOT EXISTS products (
    id          INT             AUTO_INCREMENT PRIMARY KEY,
    code        VARCHAR(20)     NOT NULL UNIQUE,
    name        VARCHAR(150)    NOT NULL,
    category_id INT             NOT NULL,
    price       DECIMAL(15,2)   NOT NULL DEFAULT 0,
    stock       INT             NOT NULL DEFAULT 0,
    unit        VARCHAR(20)     NOT NULL DEFAULT 'pcs',
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. Tabel: transactions
CREATE TABLE IF NOT EXISTS transactions (
    id           INT             AUTO_INCREMENT PRIMARY KEY,
    code         VARCHAR(30)     NOT NULL UNIQUE,
    user_id      INT             NOT NULL,
    total_amount DECIMAL(15,2)   NOT NULL DEFAULT 0,
    notes        TEXT,
    created_at   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. Tabel: transaction_items
CREATE TABLE IF NOT EXISTS transaction_items (
    id              INT             AUTO_INCREMENT PRIMARY KEY,
    transaction_id  INT             NOT NULL,
    product_id      INT             NOT NULL,
    quantity        INT             NOT NULL DEFAULT 1,
    unit_price      DECIMAL(15,2)   NOT NULL,
    subtotal        DECIMAL(15,2)   NOT NULL,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id)     REFERENCES products(id)    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================
-- DATA AWAL (Seed)
-- =============================================

-- password: 'password123' (hash MD5 untuk demo)
INSERT INTO users (name, email, password, role) VALUES
('Admin Utama',   'admin@invenbar.com', '482c811da5d5b4bc6d497ffa98491e38', 'admin'),
('Kasir Pertama', 'kasir@invenbar.com', '482c811da5d5b4bc6d497ffa98491e38', 'cashier');

INSERT INTO categories (name, description) VALUES
('Electronics', 'Perangkat elektronik dan aksesoris'),
('Furniture',   'Perabot kantor dan rumah tangga'),
('Stationery',  'Alat tulis dan perlengkapan kantor'),
('Networking',  'Perangkat jaringan dan kabel');

INSERT INTO products (code, name, category_id, price, stock, unit) VALUES
('PRD-001', 'Laptop ASUS VivoBook 14',    1, 8500000, 10, 'unit'),
('PRD-002', 'Mouse Wireless Logitech',     1,  250000, 50, 'pcs'),
('PRD-003', 'Keyboard Mechanical Keychron',1, 750000, 30, 'pcs'),
('PRD-004', 'Monitor LED 24 inch',         1, 2100000,  8, 'unit'),
('PRD-005', 'Meja Kerja L-Shape',          2,  950000,  5, 'unit'),
('PRD-006', 'Kursi Ergonomis Mesh',        2, 1350000,  6, 'unit'),
('PRD-007', 'Buku Tulis A5 (pack isi 5)',  3,   45000,100, 'pack'),
('PRD-008', 'Pulpen Ballpoint Pilot',      3,   25000,200, 'box'),
('PRD-009', 'Switch Hub 8-Port',           4,  320000, 15, 'unit'),
('PRD-010', 'Kabel UTP Cat6 (50m)',        4,  180000, 20, 'roll');

INSERT INTO transactions (code, user_id, total_amount, notes) VALUES
('TRX-20240601-0001', 1, 9000000, 'Pengadaan perangkat kantor baru'),
('TRX-20240601-0002', 2,   70000, 'Pembelian alat tulis bulanan');

INSERT INTO transaction_items (transaction_id, product_id, quantity, unit_price, subtotal) VALUES
(1, 1, 1, 8500000, 8500000),
(1, 2, 2,  250000,  500000),
(2, 7, 1,   45000,   45000),
(2, 8, 1,   25000,   25000);