<?php
/**
 * models/CategoryModel.php
 * CLASS: CategoryModel extends Model
 */

require_once __DIR__ . '/../core/Model.php';

class CategoryModel extends Model
{
    protected string $table      = 'categories';
    protected string $primaryKey = 'id';

    /** Tambah kategori baru */
    public function create(array $data): bool
    {
        return $this->execute(
            "INSERT INTO categories (name, description) VALUES (?, ?)",
            'ss',
            $data['name'],
            $data['description'] ?? ''
        );
    }

    /** Perbarui kategori */
    public function update(int $id, array $data): bool
    {
        return $this->execute(
            "UPDATE categories SET name = ?, description = ? WHERE id = ?",
            'ssi',
            $data['name'],
            $data['description'] ?? '',
            $id
        );
    }

    /** Cari kategori berdasarkan nama (untuk validasi duplikat) */
    public function findByName(string $name): ?array
    {
        $rows = $this->query(
            "SELECT * FROM categories WHERE name = ? LIMIT 1",
            's', $name
        );
        return $rows[0] ?? null;
    }

    /** Ambil semua kategori beserta jumlah produk */
    public function getAllWithProductCount(): array
    {
        return $this->query(
            "SELECT c.*, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id
             GROUP BY c.id
             ORDER BY c.name ASC"
        );
    }

    /** Hitung total kategori */
    public function count(): int
    {
        $rows = $this->query("SELECT COUNT(*) AS total FROM categories");
        return (int) ($rows[0]['total'] ?? 0);
    }
}