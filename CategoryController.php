<?php
/**
 * controllers/CategoryController.php
 */

require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index(): void
    {
        $data['title']      = 'Manajemen Kategori';
        $data['categories'] = $this->model->getAllWithProductCount();
        $this->render('categories/index', $data);
    }

    public function create(): void
    {
        $data['title']    = 'Tambah Kategori';
        $data['category'] = null;
        $this->render('categories/form', $data);
    }

    public function store(): void
    {
        if (empty($_POST['name'])) {
            $_SESSION['error'] = 'Nama kategori wajib diisi!';
            header('Location: create.php'); exit;
        }
        if ($this->model->findByName(trim($_POST['name']))) {
            $_SESSION['error'] = 'Nama kategori sudah ada!';
            header('Location: create.php'); exit;
        }
        $ok = $this->model->create([
            'name'        => trim($_POST['name']),
            'description' => trim($_POST['description'] ?? ''),
        ]);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? 'Kategori berhasil ditambahkan!' : 'Gagal menambahkan kategori!';
        header('Location: index.php'); exit;
    }

    public function edit(int $id): void
    {
        $category = $this->model->getById($id);
        if (!$category) {
            $_SESSION['error'] = 'Kategori tidak ditemukan!';
            header('Location: index.php'); exit;
        }
        $data['title']    = 'Edit Kategori';
        $data['category'] = $category;
        $this->render('categories/form', $data);
    }

    public function update(int $id): void
    {
        $ok = $this->model->update($id, [
            'name'        => trim($_POST['name']),
            'description' => trim($_POST['description'] ?? ''),
        ]);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? 'Kategori berhasil diperbarui!' : 'Gagal memperbarui kategori!';
        header('Location: index.php'); exit;
    }

    public function destroy(int $id): void
    {
        $ok = $this->model->delete($id);
        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Kategori berhasil dihapus!'
            : 'Gagal menghapus kategori! (mungkin masih memiliki produk)';
        header('Location: index.php'); exit;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require_once __DIR__ . "/../views/{$view}.php";
    }
}