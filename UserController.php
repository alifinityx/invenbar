<?php
/**
 * controllers/UserController.php
 */

require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    // ── Tampilkan daftar user ──
    public function index(): void
    {
        $data['title'] = 'Manajemen User';
        $data['users'] = $this->model->getAll();
        $this->render('users/index', $data);
    }

    // ── Form tambah user ──
    public function create(): void
    {
        $data['title'] = 'Tambah User';
        $data['user']  = null;
        $this->render('users/form', $data);
    }

    // ── Simpan user baru ──
    public function store(): void
    {
        if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password'])) {
            $_SESSION['error'] = 'Semua field wajib diisi!';
            header('Location: create.php'); exit;
        }
        if ($this->model->findByEmail(trim($_POST['email']))) {
            $_SESSION['error'] = 'Email sudah terdaftar!';
            header('Location: create.php'); exit;
        }
        $ok = $this->model->create([
            'name'     => trim($_POST['name']),
            'email'    => trim($_POST['email']),
            'password' => $_POST['password'],
            'role'     => $_POST['role'] ?? 'cashier',
        ]);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? 'User berhasil ditambahkan!' : 'Gagal menambahkan user!';
        header('Location: index.php'); exit;
    }

    // ── Form edit user ──
    public function edit(int $id): void
    {
        $user = $this->model->getById($id);
        if (!$user) { $_SESSION['error'] = 'User tidak ditemukan!'; header('Location: index.php'); exit; }
        $data['title'] = 'Edit User';
        $data['user']  = $user;
        $this->render('users/form', $data);
    }

    // ── Update user ──
    public function update(int $id): void
    {
        $ok = $this->model->update($id, [
            'name'  => trim($_POST['name']),
            'email' => trim($_POST['email']),
            'role'  => $_POST['role'] ?? 'cashier',
        ]);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? 'User berhasil diperbarui!' : 'Gagal memperbarui user!';
        header('Location: index.php'); exit;
    }

    // ── Hapus user ──
    public function destroy(int $id): void
    {
        $ok = $this->model->delete($id);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? 'User berhasil dihapus!' : 'Gagal menghapus user!';
        header('Location: index.php'); exit;
    }

    // ── Proses login ──
    public function login(): void
    {
        $user = $this->model->verifyLogin(
            trim($_POST['email']),
            $_POST['password']
        );

        if ($user) {
            $_SESSION['user']    = $user;        // simpan data user
            $_SESSION['user_id'] = $user['id'];  // simpan ID user
            $_SESSION['role']    = $user['role']; // simpan role
            header('Location: ../dashboard.php');
        } else {
            $_SESSION['error'] = 'Email atau password salah!';
            header('Location: ../login.php');
        }
        exit;
    }

    // ── Form ganti password ──
    public function changePasswordForm(): void
    {
        $data['title'] = 'Ganti Password';
        $this->render('users/change_password', $data);
    }

    // ── Proses ganti password ──
    public function changePassword(): void
    {
        $userId      = (int) ($_SESSION['user_id'] ?? 0);
        $oldPass     = $_POST['old_password']     ?? '';
        $newPass     = $_POST['new_password']     ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (empty($oldPass) || empty($newPass) || empty($confirmPass)) {
            $_SESSION['error'] = 'Semua field wajib diisi!';
            header('Location: change_password.php'); exit;
        }
        if ($newPass !== $confirmPass) {
            $_SESSION['error'] = 'Konfirmasi password baru tidak cocok!';
            header('Location: change_password.php'); exit;
        }
        $user = $this->model->getById($userId);
        if (!$user || $user['password'] !== md5($oldPass)) {
            $_SESSION['error'] = 'Password lama salah!';
            header('Location: change_password.php'); exit;
        }
        $ok = $this->model->updatePassword($userId, $newPass);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? 'Password berhasil diperbarui!' : 'Gagal memperbarui password!';
        header('Location: change_password.php'); exit;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require_once __DIR__ . "/../views/{$view}.php";
    }
}