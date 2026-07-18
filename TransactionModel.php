<?php
/**
 * models/TransactionModel.php
 * CLASS: TransactionModel extends Model
 * Tables: transactions + transaction_items + stock_movements
 */

require_once __DIR__ . '/../core/Model.php';

class TransactionModel extends Model
{
    protected string $table = 'transactions';
    protected string $primaryKey = 'id';

    /**
     * Ambil semua transaksi beserta nama kasir
     */
    public function getAllWithUser(): array
    {
        return $this->query(
            "SELECT
                t.*,
                u.name AS cashier_name
            FROM transactions t
            JOIN users u
                ON t.user_id = u.id
            ORDER BY t.created_at DESC"
        );
    }

    /**
     * Ambil satu transaksi
     */
    public function getByIdWithUser(int $id): ?array
    {
        $rows = $this->query(
            "SELECT
                t.*,
                u.name AS cashier_name
            FROM transactions t
            JOIN users u
                ON t.user_id = u.id
            WHERE t.id = ?
            LIMIT 1",
            'i',
            $id
        );

        return $rows[0] ?? null;
    }

    /**
     * Detail item transaksi
     */
    public function getItemsByTransactionId(int $transactionId): array
    {
        return $this->query(
            "SELECT
                ti.*,
                p.name AS product_name,
                p.code AS product_code,
                p.unit,
                c.name AS category_name
            FROM transaction_items ti
            JOIN products p
                ON ti.product_id = p.id
            JOIN categories c
                ON p.category_id = c.id
            WHERE ti.transaction_id = ?",
            'i',
            $transactionId
        );
    }

    /**
     * Membuat transaksi baru
     */
    public function createTransaction(
        int $userId,
        array $items,
        string $notes = ''
    ): int {

        $totalAmount = 0;

        foreach ($items as $item) {

            $totalAmount +=
                $item['quantity'] *
                $item['unit_price'];

        }

        $code =
            'TRX-' .
            date('Ymd') .
            '-' .
            str_pad(rand(1,9999),4,'0',STR_PAD_LEFT);

        $this->db->begin_transaction();

        try {

            /*
             * HEADER TRANSAKSI
             */
            $this->execute(
                "INSERT INTO transactions
                (
                    code,
                    user_id,
                    total_amount,
                    notes
                )
                VALUES
                (?, ?, ?, ?)",
                'sids',
                $code,
                $userId,
                $totalAmount,
                $notes
            );

            $transactionId = $this->lastInsertId();

            /*
             * DETAIL TRANSAKSI
             */
            foreach ($items as $item) {

                $subtotal =
                    $item['quantity'] *
                    $item['unit_price'];

                /*
                 * Simpan detail
                 */
                $this->execute(
                    "INSERT INTO transaction_items
                    (
                        transaction_id,
                        product_id,
                        quantity,
                        unit_price,
                        subtotal
                    )
                    VALUES
                    (?, ?, ?, ?, ?)",
                    'iiidd',
                    $transactionId,
                    $item['product_id'],
                    $item['quantity'],
                    $item['unit_price'],
                    $subtotal
                );

                /*
                 * Cek stok
                 */
                $stock = $this->query(
                    "SELECT stock
                    FROM products
                    WHERE id = ?
                    LIMIT 1",
                    'i',
                    $item['product_id']
                );

                if (
                    !$stock ||
                    $stock[0]['stock'] < $item['quantity']
                ) {

                    throw new Exception(
                        "Stok produk tidak mencukupi."
                    );

                }

                /*
                 * Kurangi stok
                 */
                $this->execute(
                    "UPDATE products
                    SET stock = stock - ?
                    WHERE id = ?",
                    'ii',
                    $item['quantity'],
                    $item['product_id']
                );

                /*
                 * CATAT STOCK MOVEMENT
                 */
                $this->execute(
                    "INSERT INTO stock_movements
                    (
                        product_id,
                        type,
                        quantity,
                        reference,
                        user_id
                    )
                    VALUES
                    (?, 'out', ?, ?, ?)",
                    'iisi',
                    $item['product_id'],
                    $item['quantity'],
                    $code,
                    $userId
                );

            }

            $this->db->commit();

            return $transactionId;

        } catch (Exception $e) {

            $this->db->rollback();

            return 0;
        }
    }
        /**
     * Filter transaksi berdasarkan tanggal
     */
    public function getByDateRange(
        string $from,
        string $to
    ): array {

        return $this->query(
            "SELECT
                t.*,
                u.name AS cashier_name
            FROM transactions t
            JOIN users u
                ON t.user_id = u.id
            WHERE DATE(t.created_at)
                BETWEEN ? AND ?
            ORDER BY t.created_at DESC",
            'ss',
            $from,
            $to
        );

    }

    /**
     * Total omzet hari ini
     */
    public function totalAmountToday(): float
    {

        $rows = $this->query(
            "SELECT
                COALESCE(SUM(total_amount),0) AS total
            FROM transactions
            WHERE DATE(created_at)=CURDATE()"
        );

        return (float)($rows[0]['total'] ?? 0);

    }

    /**
     * Jumlah transaksi
     */
    public function count(): int
    {

        $rows = $this->query(
            "SELECT COUNT(*) AS total
            FROM transactions"
        );

        return (int)($rows[0]['total'] ?? 0);

    }

    /**
     * Ambil transaksi berdasarkan kode
     */
    public function findByCode(string $code): ?array
    {

        $rows = $this->query(
            "SELECT *
            FROM transactions
            WHERE code = ?
            LIMIT 1",
            's',
            $code
        );

        return $rows[0] ?? null;

    }

    /**
     * Total transaksi berdasarkan user
     */
    public function countByUser(int $userId): int
    {

        $rows = $this->query(
            "SELECT COUNT(*) AS total
            FROM transactions
            WHERE user_id = ?",
            'i',
            $userId
        );

        return (int)($rows[0]['total'] ?? 0);

    }

    /**
     * Total omzet berdasarkan user
     */
    public function totalAmountByUser(int $userId): float
    {

        $rows = $this->query(
            "SELECT
                COALESCE(SUM(total_amount),0) AS total
            FROM transactions
            WHERE user_id = ?",
            'i',
            $userId
        );

        return (float)($rows[0]['total'] ?? 0);

    }

}