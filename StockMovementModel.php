<?php

require_once __DIR__ . '/../core/Model.php';

class StockMovementModel extends Model
{
    protected string $table = 'stock_movements';
    protected string $primaryKey = 'id';

    /**
     * Menampilkan seluruh riwayat pergerakan stok
     */
    public function getAllWithProduct(): array
    {
        return $this->query(
            "SELECT
                sm.*,
                p.code,
                p.name AS product_name,
                p.unit,
                u.name AS user_name
            FROM stock_movements sm
            INNER JOIN products p
                ON sm.product_id = p.id
            INNER JOIN users u
                ON sm.user_id = u.id
            ORDER BY sm.created_at DESC"
        );
    }

    /**
     * Menambahkan riwayat stok
     */
    public function create(
        int $productId,
        string $type,
        int $quantity,
        string $reference,
        int $userId
    ): bool {

        return $this->execute(
            "INSERT INTO stock_movements
            (
                product_id,
                type,
                quantity,
                reference,
                user_id
            )
            VALUES
            (?, ?, ?, ?, ?)",
            "isisi",
            $productId,
            $type,
            $quantity,
            $reference,
            $userId
        );
    }

    /**
     * Riwayat berdasarkan produk
     */
    public function getByProduct(int $productId): array
    {
        return $this->query(
            "SELECT
                sm.*,
                u.name AS user_name
            FROM stock_movements sm
            INNER JOIN users u
                ON sm.user_id = u.id
            WHERE sm.product_id = ?
            ORDER BY sm.created_at DESC",
            "i",
            $productId
        );
    }

    /**
     * Total Stock In
     */
    public function totalIn(): int
    {
        $rows = $this->query(
            "SELECT COALESCE(SUM(quantity),0) AS total
            FROM stock_movements
            WHERE type='in'"
        );

        return (int)$rows[0]['total'];
    }

    /**
     * Total Stock Out
     */
    public function totalOut(): int
    {
        $rows = $this->query(
            "SELECT COALESCE(SUM(quantity),0) AS total
            FROM stock_movements
            WHERE type='out'"
        );

        return (int)$rows[0]['total'];
    }

    /**
     * Jumlah seluruh movement
     */
    public function count(): int
    {
        $rows = $this->query(
            "SELECT COUNT(*) AS total
            FROM stock_movements"
        );

        return (int)$rows[0]['total'];
    }
}