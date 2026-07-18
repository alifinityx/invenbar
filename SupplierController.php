<?php
/**
 * controllers/SupplierController.php
 */

require_once __DIR__ . '/../models/SupplierModel.php';

class SupplierController
{
    private SupplierModel $model;

    public function __construct()
    {
        $this->model = new SupplierModel();
    }

    /**
     * Tampilkan daftar supplier
     */
    public function index(): void
    {
        $data['title'] = 'Data Supplier';
        $data['suppliers'] = $this->model->getWithProductCount();

        $this->render('suppliers/index', $data);
    }

    /**
     * Tampilkan form tambah supplier
     */
    public function create(): void
    {
        $data['title'] = 'Tambah Supplier';
        $data['supplier'] = null;

        $this->render('suppliers/form', $data);
    }

    /**
     * Simpan supplier baru
     */
    public function store(): void
    {
        if (empty(trim($_POST['name']))) {
            $_SESSION['error'] = 'Nama supplier wajib diisi!';
            header('Location: create.php');
            exit;
        }

        $ok = $this->model->create([
            'name'    => trim($_POST['name']),
            'phone'   => trim($_POST['phone'] ?? ''),
            'email'   => trim($_POST['email'] ?? ''),
            'address' => trim($_POST['address'] ?? '')
        ]);

        if ($ok) {
            $_SESSION['success'] = 'Supplier berhasil ditambahkan.';
        } else {
            $_SESSION['error'] = 'Supplier gagal ditambahkan.';
        }

        header('Location: index.php');
        exit;
    }

    /**
     * Tampilkan form edit
     */
    public function edit(int $id): void
    {
        $supplier = $this->model->getById($id);

        if (!$supplier) {
            $_SESSION['error'] = 'Supplier tidak ditemukan.';
            header('Location: index.php');
            exit;
        }

        $data['title'] = 'Edit Supplier';
        $data['supplier'] = $supplier;

        $this->render('suppliers/form', $data);
    }

    /**
     * Simpan perubahan supplier
     */
    public function update(int $id): void
    {
        if (empty(trim($_POST['name']))) {
            $_SESSION['error'] = 'Nama supplier wajib diisi!';
            header("Location: edit.php?id={$id}");
            exit;
        }

        $ok = $this->model->update($id, [
            'name'    => trim($_POST['name']),
            'phone'   => trim($_POST['phone'] ?? ''),
            'email'   => trim($_POST['email'] ?? ''),
            'address' => trim($_POST['address'] ?? '')
        ]);

        if ($ok) {
            $_SESSION['success'] = 'Supplier berhasil diperbarui.';
        } else {
            $_SESSION['error'] = 'Supplier gagal diperbarui.';
        }

        header('Location: index.php');
        exit;
    }

    /**
     * Hapus supplier
     */
    public function destroy(int $id): void
    {
        $ok = $this->model->delete($id);

        if ($ok) {
            $_SESSION['success'] = 'Supplier berhasil dihapus.';
        } else {
            $_SESSION['error'] = 'Supplier gagal dihapus.';
        }

        header('Location: index.php');
        exit;
    }

    /**
     * Load View
     */
    private function render(string $view, array $data = []): void
    {
        extract($data);
        require_once __DIR__ . "/../views/{$view}.php";
    }
}