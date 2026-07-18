-- =============================================
-- TABEL BARU: stock_movements
-- Audit trail perubahan stok produk
-- =============================================

CREATE TABLE IF NOT EXISTS stock_movements (
    id          INT             AUTO_INCREMENT PRIMARY KEY,
    product_id  INT             NOT NULL,
    type        ENUM('in','out') NOT NULL,
    quantity    INT             NOT NULL,
    reference   VARCHAR(100),
    user_id     INT             NOT NULL,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Riwayat perubahan stok';

-- Index untuk performa query
CREATE INDEX idx_stock_mov_product ON stock_movements(product_id);
CREATE INDEX idx_stock_mov_type    ON stock_movements(type);