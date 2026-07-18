<?php
/**
 * models/ProductModel.php
 * CLASS: ProductModel extends Model
 * Table: products
 */

require_once __DIR__ . '/../core/Model.php';

class ProductModel extends Model
{
    protected string $table = 'products';
    protected string $primaryKey = 'id';

    /**
     * Ambil semua produk beserta kategori dan supplier
     */
    public function getAllWithCategory(): array
    {
        return $this->query(
            "SELECT
                p.*,
                c.name AS category_name,
                s.name AS supplier_name
            FROM products p
            JOIN categories c
                ON p.category_id = c.id
            LEFT JOIN suppliers s
                ON p.supplier_id = s.id
            ORDER BY p.id DESC"
        );
    }

    /**
     * Ambil satu produk beserta kategori dan supplier
     */
    public function getByIdWithCategory(int $id): ?array
    {
        $rows = $this->query(
            "SELECT
                p.*,
                c.name AS category_name,
                s.name AS supplier_name
            FROM products p
            JOIN categories c
                ON p.category_id = c.id
            LEFT JOIN suppliers s
                ON p.supplier_id = s.id
            WHERE p.id = ?
            LIMIT 1",
            'i',
            $id
        );

        return $rows[0] ?? null;
    }

    /**
     * Cari produk berdasarkan kode
     */
    public function findByCode(string $code): ?array
    {
        $rows = $this->query(
            "SELECT * FROM products
            WHERE code = ?
            LIMIT 1",
            's',
            $code
        );

        return $rows[0] ?? null;
    }

    /**
     * Search produk
     */
    public function search(string $keyword): array
    {
        $like = "%{$keyword}%";

        return $this->query(
            "SELECT
                p.*,
                c.name AS category_name,
                s.name AS supplier_name
            FROM products p
            JOIN categories c
                ON p.category_id = c.id
            LEFT JOIN suppliers s
                ON p.supplier_id = s.id
            WHERE p.name LIKE ?
               OR p.code LIKE ?
            ORDER BY p.name ASC",
            'ss',
            $like,
            $like
        );
    }

    /**
     * Filter berdasarkan kategori
     */
    public function findByCategoryId(int $categoryId): array
    {
        return $this->query(
            "SELECT
                p.*,
                c.name AS category_name,
                s.name AS supplier_name
            FROM products p
            JOIN categories c
                ON p.category_id = c.id
            LEFT JOIN suppliers s
                ON p.supplier_id = s.id
            WHERE p.category_id = ?
            ORDER BY p.name ASC",
            'i',
            $categoryId
        );
    }

    /**
     * Tambah produk
     */
    public function create(array $data): bool
    {
        return $this->execute(
            "INSERT INTO products
            (
                code,
                name,
                category_id,
                supplier_id,
                price,
                stock,
                unit
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)",
            'ssiidis',
            $data['code'],
            $data['name'],
            $data['category_id'],
            $data['supplier_id'],
            $data['price'],
            $data['stock'],
            $data['unit']
        );
    }

    /**
     * Update produk
     */
    public function update(int $id, array $data): bool
    {
        return $this->execute(
            "UPDATE products
            SET
                code = ?,
                name = ?,
                category_id = ?,
                supplier_id = ?,
                price = ?,
                stock = ?,
                unit = ?
            WHERE id = ?",
            'ssiidisi',
            $data['code'],
            $data['name'],
            $data['category_id'],
            $data['supplier_id'],
            $data['price'],
            $data['stock'],
            $data['unit'],
            $id
        );
    }

    /**
     * Kurangi stok
     */
    public function decreaseStock(int $id, int $quantity): bool
    {
        return $this->execute(
            "UPDATE products
            SET stock = stock - ?
            WHERE id = ?
            AND stock >= ?",
            'iii',
            $quantity,
            $id,
            $quantity
        );
    }

    /**
     * Total nilai stok
     */
    public function totalStockValue(): float
    {
        $rows = $this->query(
            "SELECT COALESCE(SUM(stock * price),0) AS total
            FROM products"
        );

        return (float)($rows[0]['total'] ?? 0);
    }

    /**
     * Hitung total produk
     */
    public function count(): int
    {
        $rows = $this->query(
            "SELECT COUNT(*) AS total
            FROM products"
        );

        return (int)($rows[0]['total'] ?? 0);
    }
}