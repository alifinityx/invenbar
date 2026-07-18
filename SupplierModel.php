<?php
/**
 * models/SupplierModel.php
 * CLASS: SupplierModel extends Model
 * Table: suppliers
 */

require_once __DIR__ . '/../core/Model.php';

class SupplierModel extends Model
{
    protected string $table = 'suppliers';
    protected string $primaryKey = 'id';

    /**
     * Ambil semua supplier
     */
    public function getAll(): array
    {
        return parent::getAll();
    }

    /**
     * Ambil supplier berdasarkan ID
     */
    public function getById(int $id): ?array
    {
        return parent::getById($id);
    }

    /**
     * Tambah supplier
     */
    public function create(array $data): bool
    {
        return $this->execute(
            "INSERT INTO suppliers (name, phone, email, address)
             VALUES (?, ?, ?, ?)",
            "ssss",
            trim($data['name']),
            trim($data['phone']),
            trim($data['email']),
            trim($data['address'])
        );
    }

    /**
     * Update supplier
     */
    public function update(int $id, array $data): bool
    {
        return $this->execute(
            "UPDATE suppliers
             SET name = ?, phone = ?, email = ?, address = ?
             WHERE id = ?",
            "ssssi",
            trim($data['name']),
            trim($data['phone']),
            trim($data['email']),
            trim($data['address']),
            $id
        );
    }

    /**
     * Hapus supplier
     */
    public function delete(int $id): bool
    {
        return parent::delete($id);
    }

    /**
     * Hitung total supplier
     */
    public function count(): int
    {
        $rows = $this->query(
            "SELECT COUNT(*) AS total FROM suppliers"
        );

        return (int) ($rows[0]['total'] ?? 0);
    }

    /**
     * Ambil semua supplier beserta jumlah produk
     */
    public function getWithProductCount(): array
    {
        return $this->query(
            "SELECT
                s.id,
                s.name,
                s.phone,
                s.email,
                s.address,
                COUNT(p.id) AS total_products
            FROM suppliers s
            LEFT JOIN products p
                ON p.supplier_id = s.id
            GROUP BY
                s.id,
                s.name,
                s.phone,
                s.email,
                s.address
            ORDER BY s.name ASC"
        );
    }
}