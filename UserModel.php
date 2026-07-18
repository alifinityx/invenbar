<?php
/**
 * models/UserModel.php
 * CLASS: UserModel extends Model
 * Table: users
 */

require_once __DIR__ . '/../core/Model.php';

class UserModel extends Model
{
    protected string $table      = 'users';
    protected string $primaryKey = 'id';

    /** Cari user berdasarkan email */
    public function findByEmail(string $email): ?array
    {
        $rows = $this->query(
            "SELECT * FROM users WHERE email = ? LIMIT 1",
            's', $email
        );
        return $rows[0] ?? null;
    }

    /** Simpan user baru */
    public function create(array $data): bool
    {
        $hashedPassword = md5($data['password']); // MD5 untuk demo
        return $this->execute(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)",
            'ssss',
            $data['name'],
            $data['email'],
            $hashedPassword,
            $data['role'] ?? 'cashier'
        );
    }

    /** Perbarui data user (tanpa password) */
    public function update(int $id, array $data): bool
    {
        return $this->execute(
            "UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?",
            'sssi',
            $data['name'],
            $data['email'],
            $data['role'],
            $id
        );
    }

    /** Perbarui password user */
    public function updatePassword(int $id, string $newPass): bool
    {
        $hashed = md5($newPass);
        return $this->execute(
            "UPDATE users SET password = ? WHERE id = ?",
            'si', $hashed, $id
        );
    }

    /** Verifikasi login: cocokkan email & password MD5 */
    public function verifyLogin(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        if ($user && $user['password'] === md5($password)) {
            return $user; // return data user jika cocok
        }
        return null; // gagal login
    }

    /** Hitung total user */
    public function count(): int
    {
        $rows = $this->query("SELECT COUNT(*) AS total FROM users");
        return (int) ($rows[0]['total'] ?? 0);
    }
}