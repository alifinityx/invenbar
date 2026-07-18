<?php
/**
 * core/Database.php
 *
 * CLASS: Database (Singleton Pattern)
 * Bertanggung jawab HANYA untuk koneksi ke database.
 */

require_once __DIR__ . '/../config/database.php'; // ← muat konstanta DB_HOST dll.

class Database
{
    // 1. Satu-satunya instance disimpan di sini (statis = milik class, bukan object)
    private static ?Database $instance = null;

    // 2. Koneksi mysqli aktif
    private mysqli $connection;

    // 3. Constructor PRIVATE → mencegah: new Database() dari luar class
    private function __construct()
    {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->connection->connect_error) {
            die('Koneksi gagal: ' . $this->connection->connect_error);
        }

        $this->connection->set_charset(DB_CHARSET);
    }

    // 4. Satu-satunya cara yang SAH untuk mendapatkan koneksi
    public static function getInstance(): Database
    {
        if (self::$instance === null) {        // Belum pernah dibuat?
            self::$instance = new Database();  // Buat satu kali
        }
        return self::$instance;                // Selalu kembalikan yang sama
    }

    // 5. Getter untuk objek koneksi mysqli
    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}