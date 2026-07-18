-- =============================================
-- TABEL BARU: suppliers
-- Master data pemasok/supplier barang
-- =============================================

CREATE TABLE IF NOT EXISTS suppliers (
    id          INT             AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150)    NOT NULL,
    contact_person VARCHAR(100),
    phone       VARCHAR(20),
    email       VARCHAR(100),
    address     TEXT,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB COMMENT='Data pemasok/supplier';

-- =============================================
-- ALTER TABLE: products
-- Tambahkan foreign key ke suppliers
-- =============================================
ALTER TABLE products
    ADD COLUMN supplier_id INT NULL AFTER category_id,
    ADD CONSTRAINT fk_product_supplier
        FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
        ON DELETE SET NULL;

-- =============================================
-- SEED DATA: suppliers
-- =============================================
INSERT INTO suppliers (name, contact_person, phone, email, address) VALUES
('PT Sumber Teknologi',   'Budi Santoso',   '021-5551234', 'budi@sumbertech.co.id',   'Jl. Sudirman No. 45, Jakarta'),
('CV Mebel Jaya',         'Siti Aminah',    '022-7778901', 'siti@mebeljaya.com',      'Jl. Asia Afrika No. 12, Bandung'),
('Toko ATK Makmur',       'Andi Wijaya',    '031-8234567', 'andi@atkmakmur.id',       'Jl. Pemuda No. 78, Surabaya'),
('PT Jaringan Nusantara', 'Dewi Lestari',   '021-9993344', 'dewi@jaringnusantara.id', 'Jl. Gatot Subroto No. 30, Jakarta');

-- Update produk existing: set supplier_id
UPDATE products SET supplier_id = 1 WHERE id IN (1, 2, 3, 4);
UPDATE products SET supplier_id = 2 WHERE id IN (5, 6);
UPDATE products SET supplier_id = 3 WHERE id IN (7, 8);
UPDATE products SET supplier_id = 4 WHERE id IN (9, 10);