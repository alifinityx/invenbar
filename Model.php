<?php
/**
 * core/Model.php
 * Base Model untuk semua Model pada aplikasi.
 */

require_once __DIR__ . '/Database.php';

abstract class Model
{
    protected mysqli $db;

    protected string $table = '';

    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Ambil semua data
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} DESC";

        $result = $this->db->query($sql);

        if (!$result) {
            throw new Exception("Query Error : " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Ambil data berdasarkan ID
     */
    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            throw new Exception($this->db->error);
        }

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $result ?: null;
    }

    /**
     * Hapus data
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            throw new Exception($this->db->error);
        }

        $stmt->bind_param("i", $id);

        $ok = $stmt->execute();

        $stmt->close();

        return $ok;
    }

    /**
     * SELECT dengan parameter
     */
    protected function query(string $sql, string $types = '', ...$params): array
    {
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            throw new Exception($this->db->error);
        }

        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $result;
    }

    /**
     * INSERT / UPDATE / DELETE
     */
    protected function execute(string $sql, string $types = '', ...$params): bool
    {
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            throw new Exception($this->db->error);
        }

        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }

        $ok = $stmt->execute();

        if (!$ok) {
            throw new Exception($stmt->error);
        }

        $stmt->close();

        return $ok;
    }

    /**
     * ID terakhir
     */
    protected function lastInsertId(): int
    {
        return $this->db->insert_id;
    }
}